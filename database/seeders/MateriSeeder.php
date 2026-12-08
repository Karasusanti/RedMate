<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\Material;
use App\Models\MaterialAttachment;
use App\Models\User;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        $pelatihId = User::where('role', 'pelatih')->value('id');

        $materiList = [
            [
                'material_code' => 'PMR-01',
                'title' => 'Gerakan Kepalangmerahan',
                'sort_order' => 1,
                'content' => 'Memahami sejarah Gerakan Palang Merah dan Bulan Sabit Merah Internasional yang diprakarsai oleh Jean Henry Dunant melalui peristiwa Solferino tahun 1859, tujuh Prinsip Dasar Gerakan, serta sejarah berdirinya Palang Merah Indonesia (PMI) dan peran Palang Merah Remaja (PMR) Wira di sekolah.',
                'competency' => ['Pemahaman 7 Prinsip Dasar Kepalangmerahan', 75],
                'subs' => [
                    ['PMR-01.1', 'Sejarah Berdirinya Palang Merah & PMI', 'Gerakan Palang Merah berawal dari kepedulian Jean Henry Dunant terhadap prajurit korban Pertempuran Solferino (1859) yang ia tuliskan dalam buku "A Memory of Solferino". Di Indonesia, PMI resmi berdiri pada 17 September 1945 dengan Ketua Pertama Drs. Mohammad Hatta.'],
                    ['PMR-01.2', '7 Prinsip Dasar Gerakan Kepalangmerahan', 'Tujuh prinsip dasar yang wajib dipegang teguh oleh setiap anggota PMR adalah Kemanusiaan, Kesamaan, Kenetralan, Kemandirian, Kesukarelaan, Kesatuan, dan Kesemestaan.'],
                ],
                'attachment' => ['pdf', 'https://pmi.or.id/modul-gerakan-kepalangmerahan.pdf', 'Modul Ringkas Sejarah & 7 Prinsip Dasar PMI'],
            ],
            [
                'material_code' => 'PMR-02',
                'title' => 'Kepemimpinan',
                'sort_order' => 2,
                'content' => 'Mengembangkan karakter pemimpin sebaya (peer leadership) di lingkungan sekolah, teknik komunikasi efektif, kerja sama tim, pengambilan keputusan darurat, serta perencanaan program kerja unit PMR Wira.',
                'competency' => ['Praktik Komunikasi & Kerja Sama Tim PMR', 75],
                'subs' => [
                    ['PMR-02.1', 'Konsep Dasar Kepemimpinan PMR Wira', 'Anggota PMR Wira dilatih menjadi teladan sebaya dalam perilaku hidup bersih dan sehat, empati sosial, serta kemampuan menggerakkan teman sebaya dalam kegiatan kemanusiaan di sekolah.'],
                    ['PMR-02.2', 'Komunikasi Efektif & Dinamika Kelompok', 'Komunikasi efektif meliputi kemampuan mendengar aktif, menyampaikan instruksi dengan jelas saat situasi darurat, dan mengelola konflik secara konstruktif dalam organisasi.'],
                ],
            ],
            [
                'material_code' => 'PMR-03',
                'title' => 'Pertolongan Pertama',
                'sort_order' => 3,
                'content' => 'Penguasaan prosedur penilaian penderita (DRCAB), penanganan luka dan perdarahan, pembalutan dan pembidaian, penanganan pingsan, syok, luka bakar, serta teknik evakuasi korban secara aman.',
                'competency' => ['Praktik Balut Bidai & Penilaian Dini Korban', 80],
                'subs' => [
                    ['PMR-03.1', 'Penilaian Keadaan & Penilaian Dini (DRCAB)', 'Sebelum menolong korban, penolong wajib memastikan keamanan lokasi (Danger), memeriksa respons (Response), membuka jalan napas dan sirkulasi (Circulation, Airway, Breathing), serta meminta bantuan medis.'],
                    ['PMR-03.2', 'Penanganan Perdarahan, Balut, dan Bidai', 'Pengendalian perdarahan dilakukan dengan penekanan langsung, elevasi, dan balut tekan menggunakan kasa steril serta mitella. Patah tulang ditangani dengan pembidaian melewati dua sendi untuk mencegah pergeseran.'],
                ],
                'attachment' => ['pdf', 'https://pmi.or.id/panduan-pertolongan-pertama.pdf', 'Panduan Standar Pertolongan Pertama PMR Wira'],
            ],
            [
                'material_code' => 'PMR-04',
                'title' => 'Sanitasi & Kesehatan',
                'sort_order' => 4,
                'content' => 'Penerapan Perilaku Hidup Bersih dan Sehat (PHBS) di sekolah, pengelolaan air bersih, sanitasi lingkungan UKS, cuci tangan pakai sabun (CTPS), serta pencegahan penyakit menular di lingkungan remaja.',
                'competency' => ['Kampanye PHBS & Manajemen Kebersihan UKS', 75],
                'subs' => [
                    ['PMR-04.1', 'PHBS dan 6 Langkah Cuci Tangan', 'Cuci tangan pakai sabun dengan air mengalir selama minimal 20 detik menggunakan 6 langkah standar WHO terbukti efektif menekan penyebaran infeksi saluran pernapasan dan pencernaan di sekolah.'],
                    ['PMR-04.2', 'Sanitasi Lingkungan Sekolah & Pengelolaan Sampah', 'Pemilahan sampah organik dan anorganik, pengendalian vektor penyakit seperti nyamuk Aedes aegypti melalui 3M Plus, serta menjaga ventilasi ruang UKS dan kelas.'],
                ],
            ],
            [
                'material_code' => 'PMR-05',
                'title' => 'Kesehatan Remaja',
                'sort_order' => 5,
                'content' => 'Pendidikan Sebaya (Peer Educator) mengenai kesehatan reproduksi remaja, pencegahan anemia pada remaja putri, gizi seimbang, bahaya NAPZA dan rokok, serta kesehatan mental remaja sekolah.',
                'competency' => ['Simulasi Peer Educator Kesehatan Remaja', 75],
                'subs' => [
                    ['PMR-05.1', 'Gizi Seimbang & Pencegahan Anemia Remaja', 'Remaja membutuhkan asupan zat besi, protein, dan vitamin seimbang sesuai panduan Isi Piringku untuk mendukung konsentrasi belajar dan mencegah anemia.'],
                    ['PMR-05.2', 'Kesehatan Mental & Pencegahan Perilaku Berisiko', 'Mengenali tanda stres akademik, membangun dukungan sebaya yang sehat, serta menolak penyalahgunaan rokok, vape, dan NAPZA.'],
                ],
            ],
            [
                'material_code' => 'PMR-06',
                'title' => 'Kesiapsiagaan Bencana',
                'sort_order' => 6,
                'content' => 'Pengenalan risiko bencana di Indonesia (gempa bumi, banjir, kebakaran), penyusunan rencana siaga keluarga dan sekolah, tas siaga bencana, serta simulasi jalur evakuasi sekolah aman.',
                'competency' => ['Simulasi Evakuasi & Tas Siaga Bencana', 80],
                'subs' => [
                    ['PMR-06.1', 'Siklus Manajemen Bencana & Tas Siaga', 'Kesiapsiagaan dilakukan sebelum bencana terjadi dengan menyiapkan Tas Siaga Bencana berisi air minum, obat P3K, senter, peluit, dokumen penting, dan makanan tahan lama untuk 72 jam.'],
                    ['PMR-06.2', 'Prosedur Berlindung & Evakuasi Gempa Bumi', 'Saat gempa berlangsung di dalam ruangan, terapkan Drop, Cover, and Hold On di bawah meja kokoh, jauhi kaca, lalu evakuasi tertib menuju titik kumpul aman setelah guncangan mereda.'],
                ],
            ],
            [
                'material_code' => 'PMR-07',
                'title' => 'Donor Darah',
                'sort_order' => 7,
                'content' => 'Memahami pentingnya donor darah sukarela (DDS), syarat pendonor darah sehat, mengenal golongan darah ABO dan Rhesus, manfaat donor darah bagi kesehatan, serta peran PMR Wira dalam kampanye Donor Darah Siswa.',
                'competency' => ['Edukasi & Kampanye Donor Darah Sukarela', 75],
                'subs' => [
                    ['PMR-07.1', 'Donor Darah Sukarela (DDS) & Golongan Darah', 'Donor Darah Sukarela adalah seseorang yang menyumbangkan darahnya secara sukarela tanpa mengharapkan imbalan materi. Penggolongan darah utama menggunakan sistem ABO (A, B, AB, O) dan faktor Rhesus (+ / -).'],
                    ['PMR-07.2', 'Syarat Menjadi Pendonor Darah PMI', 'Pendonor berusia minimal 17 tahun, berat badan minimal 45 kg, tekanan darah normal, kadar hemoglobin 12,5–17 g/dL, serta dalam kondisi sehat jasmani dan tidak sedang mengonsumsi obat tertentu.'],
                ],
            ],
        ];

        foreach ($materiList as $data) {
            $material = Material::firstOrCreate(
                ['material_code' => $data['material_code']],
                [
                    'parent_id' => null,
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'sort_order' => $data['sort_order'],
                    'created_by' => $pelatihId,
                ]
            );

            foreach ($data['subs'] as $index => [$code, $subTitle, $subContent]) {
                Material::firstOrCreate(
                    ['material_code' => $code],
                    [
                        'parent_id' => $material->id,
                        'title' => $subTitle,
                        'content' => $subContent,
                        'sort_order' => $index + 1,
                        'created_by' => $pelatihId,
                    ]
                );
            }

            if (isset($data['attachment'])) {
                [$fileType, $filePath, $description] = $data['attachment'];
                MaterialAttachment::firstOrCreate(
                    ['material_id' => $material->id, 'file_path' => $filePath],
                    [
                        'file_type' => $fileType,
                        'description' => $description,
                    ]
                );
            }

            Competency::firstOrCreate(
                ['material_id' => $material->id, 'competency_name' => $data['competency'][0]],
                ['standard_score' => $data['competency'][1]]
            );
        }
    }
}
