# TUGAS KONVERSI ORM KE QUERY SQL MENTAH
Proyek: RedMate — Platform Edukasi Kepalangmerahan & Quiz PMR Wira SMK Wikrama Bogor (Arsitektur 13 Tabel ERD Terbaru)  
Nama: Raka Pratama | NIS: 12500001 | Rombel: PPLG XI-1

---

## Proses 1: ORM tanpa relasi
Menampilkan seluruh 7 materi utama kepalangmerahan (`parent_id IS NULL`) yang diurutkan berdasarkan `sort_order` (`Material`).

**Kode ORM (`MateriController.php`, method `index`)**

```php
$materis = Material::roots()->orderBy('sort_order', 'asc')->get();
```

**Query SQL mentah**

```sql
SELECT id, parent_id, material_code, title, content, sort_order, created_by, created_at, updated_at
FROM ms_materials
WHERE parent_id IS NULL
  AND deleted_at IS NULL
ORDER BY sort_order ASC;
```

**Implementasi di Laravel**

```php
$materis = DB::select(
    'SELECT id, parent_id, material_code, title, content, sort_order, created_by, created_at, updated_at
     FROM ms_materials
     WHERE parent_id IS NULL
       AND deleted_at IS NULL
     ORDER BY sort_order ASC'
);
```

**Penjelasan:** Scope `roots()` memfilter `parent_id IS NULL` untuk membedakan materi utama dari sub-materi pada tabel self-referencing `ms_materials`, digabung dengan filter SoftDeletes `deleted_at IS NULL` dan pengurutan `ORDER BY sort_order ASC`.

---

## Proses 2: ORM relasi tunggal
Menampilkan daftar paket & sesi quiz aktif beserta kode dan judul materi kepalangmerahannya (`Quiz` belongsTo `Material`).

**Kode ORM (`QuizController.php`, method `muridIndex`)**

```php
$quizzes = Quiz::with('material')
    ->where('session_status', 'ongoing')
    ->where('is_active', true)
    ->orderBy('id', 'desc')
    ->get();
```

**Query SQL mentah**

```sql
SELECT q.id, q.title, q.duration_minutes, q.passing_score, q.token_code, q.session_status, q.is_active,
       m.material_code, m.title AS material_title
FROM ms_quizzes q
INNER JOIN ms_materials m ON m.id = q.material_id AND m.deleted_at IS NULL
WHERE q.session_status = ?
  AND q.is_active = ?
ORDER BY q.id DESC;
```

**Implementasi di Laravel**

```php
$quizzes = DB::select(
    'SELECT q.id, q.title, q.duration_minutes, q.passing_score, q.token_code, q.session_status, q.is_active,
            m.material_code, m.title AS material_title
     FROM ms_quizzes q
     INNER JOIN ms_materials m ON m.id = q.material_id AND m.deleted_at IS NULL
     WHERE q.session_status = ?
       AND q.is_active = ?
     ORDER BY q.id DESC',
    ['ongoing', 1]
);
```

**Penjelasan:** `with('material')` menjalankan query relasi via Eloquent; versi SQL mentahnya menggabungkan `ms_quizzes` dan `ms_materials` menggunakan `INNER JOIN` pada `material_id` untuk mengambil informasi sesi token sekaligus materi induknya.

---

## Proses 3: ORM relasi multi-tabel
Menampilkan rekap nilai praktik seorang murid beserta nama kompetensi, materi terkait, dan username pelatih penilainya (`Assessment` -> `Competency` -> `Material`, dan `Assessment` -> `User` sebagai `assessor`).

**Kode ORM (`PenilaianController.php`, method `muridIndex`)**

```php
$penilaianList = Assessment::with(['competency.material', 'assessor'])
    ->where('user_id', $userId)
    ->latest('date')
    ->get();
```

**Query SQL mentah**

```sql
SELECT a.id, a.score, a.grade_predicate, a.feedback, a.date,
       c.competency_name, c.standard_score,
       m.material_code, m.title AS material_title,
       u.username AS assessor_name
FROM tb_assessments a
INNER JOIN ms_competencies c ON c.id = a.competency_id
INNER JOIN ms_materials m ON m.id = c.material_id AND m.deleted_at IS NULL
LEFT JOIN ms_users u ON u.id = a.assessed_by AND u.deleted_at IS NULL
WHERE a.user_id = ?
  AND a.deleted_at IS NULL
ORDER BY a.date DESC;
```

**Implementasi di Laravel**

```php
$penilaianList = DB::select(
    'SELECT a.id, a.score, a.grade_predicate, a.feedback, a.date,
            c.competency_name, c.standard_score,
            m.material_code, m.title AS material_title,
            u.username AS assessor_name
     FROM tb_assessments a
     INNER JOIN ms_competencies c ON c.id = a.competency_id
     INNER JOIN ms_materials m ON m.id = c.material_id AND m.deleted_at IS NULL
     LEFT JOIN ms_users u ON u.id = a.assessed_by AND u.deleted_at IS NULL
     WHERE a.user_id = ?
       AND a.deleted_at IS NULL
     ORDER BY a.date DESC',
    [$userId]
);
```

**Penjelasan:** Eager loading bertingkat (`competency.material` dan `assessor`) dikonversi menjadi `INNER JOIN` ke `ms_competencies` dan `ms_materials`, serta `LEFT JOIN` ke `ms_users` agar nilai tetap tampil meskipun kolom `assessed_by` bernilai `NULL`.

---

## Proses 4: ORM dalam database transaction
Menyimpan atau memperbarui jawaban soal Quiz (pilihan huruf `A`–`E`) ke `tb_quiz_answers` secara idempoten dan memperbarui progres `answered_count` & `total_score` pada `tb_quiz_attempts` secara serentak.

**Kode ORM (`QuizController.php`, method `saveAnswer`)**

```php
DB::transaction(function () use ($attempt, $question, $selectedOption, $isCorrect) {
    QuizAnswer::updateOrCreate(
        ['attempt_id' => $attempt->id, 'question_id' => $question->id],
        ['selected_option' => $selectedOption, 'is_correct' => $isCorrect, 'answered_at' => now()]
    );

    $answeredCount = QuizAnswer::where('attempt_id', $attempt->id)->count();
    $totalScore = (int) QuizAnswer::query()
        ->join('ms_questions', 'tb_quiz_answers.question_id', '=', 'ms_questions.id')
        ->where('tb_quiz_answers.attempt_id', $attempt->id)
        ->where('tb_quiz_answers.is_correct', true)
        ->sum('ms_questions.points');

    $attempt->update(['answered_count' => $answeredCount, 'total_score' => $totalScore]);
});
```

**Query SQL mentah**

```sql
START TRANSACTION;
INSERT INTO tb_quiz_answers (attempt_id, question_id, selected_option, is_correct, answered_at)
VALUES (?, ?, ?, ?, NOW())
ON DUPLICATE KEY UPDATE
    selected_option = VALUES(selected_option),
    is_correct = VALUES(is_correct),
    answered_at = NOW();

UPDATE tb_quiz_attempts
SET answered_count = (
        SELECT COUNT(*)
        FROM tb_quiz_answers
        WHERE attempt_id = ?
    ),
    total_score = (
        SELECT COALESCE(SUM(q.points), 0)
        FROM tb_quiz_answers qa
        INNER JOIN ms_questions q ON q.id = qa.question_id
        WHERE qa.attempt_id = ?
          AND qa.is_correct = 1
    )
WHERE id = ?;
COMMIT;
```

**Implementasi di Laravel**

```php
DB::beginTransaction();
try {
    DB::statement(
        'INSERT INTO tb_quiz_answers (attempt_id, question_id, selected_option, is_correct, answered_at)
         VALUES (?, ?, ?, ?, NOW())
         ON DUPLICATE KEY UPDATE
             selected_option = VALUES(selected_option),
             is_correct = VALUES(is_correct),
             answered_at = NOW()',
        [$attempt->id, $question->id, $selectedOption, $isCorrect ? 1 : 0]
    );
    DB::update(
        'UPDATE tb_quiz_attempts
         SET answered_count = (SELECT COUNT(*) FROM tb_quiz_answers WHERE attempt_id = ?),
             total_score = (
                 SELECT COALESCE(SUM(q.points), 0)
                 FROM tb_quiz_answers qa
                 INNER JOIN ms_questions q ON q.id = qa.question_id
                 WHERE qa.attempt_id = ? AND qa.is_correct = 1
             )
         WHERE id = ?',
        [$attempt->id, $attempt->id, $attempt->id]
    );
    DB::commit();
} catch (\Throwable $e) {
    DB::rollBack();
    throw $e;
}
```

**Penjelasan:** `DB::transaction()` menjamin operasi upsert jawaban pada `tb_quiz_answers` (menggunakan unique key `(attempt_id, question_id)`) dan pembaruan `answered_count` serta `total_score` pada `tb_quiz_attempts` berjalan atomik.

---

## Proses 5: ORM agregasi (GROUP BY dan HAVING)
Menghitung jumlah catatan absensi per status kehadiran (`present`, `excused`, `sick`, `absent`) pada sebuah sesi latihan tertentu di `tb_attendances`.

**Kode ORM (`AbsensiController.php`, rekap status per sesi)**

```php
$summary = Attendance::select('status', DB::raw('COUNT(id) as total_students'))
    ->where('session_id', $sessionId)
    ->groupBy('status')
    ->having('total_students', '>=', 1)
    ->orderBy('total_students', 'desc')
    ->get();
```

**Query SQL mentah**

```sql
SELECT status, COUNT(id) AS total_students
FROM tb_attendances
WHERE session_id = ?
GROUP BY status
HAVING total_students >= ?
ORDER BY total_students DESC;
```

**Implementasi di Laravel**

```php
$summary = DB::select(
    'SELECT status, COUNT(id) AS total_students
     FROM tb_attendances
     WHERE session_id = ?
     GROUP BY status
     HAVING total_students >= ?
     ORDER BY total_students DESC',
    [$sessionId, 1]
);
```

**Penjelasan:** `COUNT(id)` menghitung total murid untuk setiap kategori `status` (`present`, `excused`, `sick`, `absent`) yang dikelompokkan oleh `GROUP BY` pada `session_id` tertentu, lalu disaring menggunakan `HAVING`.
