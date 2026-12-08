@extends('layouts.app')

@section('title', 'Kelola Soal: ' . $quiz->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-slate-900/10">
        <div>
            <a href="{{ route('pelatih.quiz.index') }}" class="text-sm text-slate-600 hover:text-[#1E293B] underline underline-offset-4">Kembali ke Quiz</a>
            <h1 class="font-display text-2xl font-semibold text-[#1E293B] mt-2">{{ $quiz->title }}</h1>
            <p class="text-sm text-slate-600 mt-1 tabular-nums">
                {{ $quiz->material->title ?? '-' }} &middot; Token <strong class="text-[#B71C1C]">{{ $quiz->token_code }}</strong> &middot;
                {{ $quiz->duration_minutes }} menit &middot; KKM {{ $quiz->passing_score }}
            </p>
        </div>
        <a href="{{ route('pelatih.quiz.monitor', $quiz) }}" class="min-h-11 inline-flex items-center gap-2 px-4 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
            <x-icon name="monitor" class="w-4 h-4" />
            <span>Buka Live Monitor</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Pengaturan Sesi & Tambah Soal --}}
        <div class="lg:col-span-5 space-y-6">
            <section aria-labelledby="session-control-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
                <h2 id="session-control-heading" class="font-display text-lg font-semibold text-[#1E293B]">Kontrol sesi &amp; token</h2>
                <form action="{{ route('pelatih.quiz.status', $quiz) }}" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="token_code" class="block text-xs font-medium text-[#1E293B] mb-1">Kode token</label>
                            <input type="text" id="token_code" name="token_code" value="{{ old('token_code', $quiz->token_code) }}" required maxlength="20" class="w-full min-h-10 px-3 rounded-xl border border-slate-300 text-sm uppercase font-semibold">
                        </div>
                        <div>
                            <label for="session_status" class="block text-xs font-medium text-[#1E293B] mb-1">Status sesi</label>
                            <select id="session_status" name="session_status" class="w-full min-h-10 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                                @foreach(\App\Models\Quiz::sessionStatusOptions() as $val => $lbl)
                                    <option value="{{ $val }}" @selected($quiz->session_status === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full min-h-11 rounded-xl bg-[#1E293B] hover:bg-slate-800 text-white text-sm font-medium rm-transition">
                        Simpan Pengaturan Sesi
                    </button>
                </form>
            </section>

            <section aria-labelledby="add-question-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
                <h2 id="add-question-heading" class="font-display text-lg font-semibold text-[#1E293B]">Tambah soal pilihan ganda</h2>

                <form action="{{ route('pelatih.quiz.questions.store', $quiz) }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label for="question_text" class="block text-sm font-medium text-[#1E293B] mb-1">Pertanyaan <span class="text-[#B71C1C]">*</span></label>
                        <textarea id="question_text" name="question_text" rows="3" required class="w-full p-3 rounded-xl border border-slate-300 text-sm">{{ old('question_text') }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="points" class="block text-xs font-medium text-[#1E293B] mb-1">Poin soal</label>
                            <input type="number" id="points" name="points" value="{{ old('points', 25) }}" min="1" max="100" required class="w-full min-h-10 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
                        </div>
                        <div>
                            <label for="correct_answer" class="block text-xs font-medium text-[#1E293B] mb-1">Kunci jawaban</label>
                            <select id="correct_answer" name="correct_answer" required class="w-full min-h-10 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                                @foreach(['A', 'B', 'C', 'D', 'E'] as $lbl)
                                    <option value="{{ $lbl }}" @selected(old('correct_answer', 'A') === $lbl)>Opsi {{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @foreach(['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $key => $lbl)
                        <div>
                            <label for="option_{{ $key }}" class="block text-xs font-medium text-slate-600 mb-1">Pilihan {{ $lbl }} <span class="text-[#B71C1C]">*</span></label>
                            <input type="text" id="option_{{ $key }}" name="option_{{ $key }}" value="{{ old('option_' . $key) }}" required class="w-full min-h-10 px-3 rounded-xl border border-slate-300 text-sm">
                        </div>
                    @endforeach

                    <div>
                        <label for="option_e" class="block text-xs font-medium text-slate-600 mb-1">Pilihan E (opsional)</label>
                        <input type="text" id="option_e" name="option_e" value="{{ old('option_e') }}" class="w-full min-h-10 px-3 rounded-xl border border-slate-300 text-sm">
                    </div>

                    <button type="submit" class="w-full min-h-11 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
                        Simpan Soal
                    </button>
                </form>
            </section>
        </div>

        {{-- Daftar Bank Soal --}}
        <div class="lg:col-span-7 space-y-6">
            <section aria-labelledby="questions-list-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
                <h2 id="questions-list-heading" class="font-display text-lg font-semibold text-[#1E293B]">Bank soal ({{ $quiz->questions->count() }})</h2>
                @forelse($quiz->questions as $idx => $q)
                    <div class="p-4 rounded-xl border border-slate-900/10 space-y-2">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-medium text-[#1E293B]">
                                <span class="tabular-nums font-semibold mr-1">{{ $idx + 1 }}.</span> {{ $q->question_text }}
                                <span class="ml-1.5 text-xs font-normal text-slate-500 tabular-nums">({{ $q->points }} poin)</span>
                            </p>
                            <form action="{{ route('pelatih.quiz.questions.destroy', $q) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-[#B71C1C] hover:underline shrink-0">Hapus</button>
                            </form>
                        </div>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs text-slate-600 pt-1">
                            @foreach($q->optionsArray() as $letter => $text)
                                <li class="px-2.5 py-1.5 rounded {{ $q->correct_answer === $letter ? 'bg-emerald-50 text-emerald-900 font-medium' : 'bg-slate-50' }}">
                                    {{ $letter }}. {{ $text }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada soal di paket quiz ini.</p>
                @endforelse
            </section>
        </div>
    </div>
</div>
@endsection
