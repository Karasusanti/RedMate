@extends('layouts.app')

@section('title', 'Pengerjaan Quiz')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header Status & Timer --}}
    <div class="bg-white rounded-2xl border border-slate-900/10 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sticky top-20 z-30 shadow-sm">
        <div>
            <p class="text-xs font-medium text-[#B71C1C]">Token {{ $attempt->quiz->token_code }}</p>
            <h1 class="font-display text-lg sm:text-xl font-semibold text-[#1E293B]">{{ $attempt->quiz->title }}</h1>
        </div>

        <div class="flex items-center gap-4">
            <div class="text-right">
                <p class="text-xs text-slate-500">Terjawab</p>
                <p class="text-sm font-semibold text-[#1E293B] tabular-nums">
                    <span id="answered-count">{{ $attempt->answered_count }}</span>/{{ $attempt->quiz->questions->count() }}
                </p>
            </div>
            <div class="px-3.5 py-2 rounded-xl bg-red-50 border border-red-200 text-right">
                <p class="text-[11px] text-[#B71C1C]">Sisa waktu</p>
                <p id="quiz-timer" class="font-display text-lg font-semibold text-[#B71C1C] tabular-nums" data-seconds="{{ $remainingSeconds }}">--:--</p>
            </div>
        </div>
    </div>

    <div id="save-status" role="status" class="text-xs text-slate-500 px-1">Pilih jawaban pada setiap soal. Jawaban tersimpan otomatis.</div>

    {{-- Daftar Soal --}}
    <div class="space-y-5">
        @foreach($attempt->quiz->questions as $idx => $question)
            <fieldset class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
                <legend class="font-display text-base font-semibold text-[#1E293B] leading-relaxed">
                    <span class="text-[#B71C1C] tabular-nums mr-1.5">{{ $idx + 1 }}.</span>
                    {{ $question->question_text }}
                </legend>

                <div class="grid grid-cols-1 gap-2.5 pt-2">
                    @foreach($question->optionsArray() as $letter => $optionText)
                        @php $checked = ($answersMap[$question->id] ?? null) === $letter; @endphp
                        <label
                            for="opt-{{ $question->id }}-{{ $letter }}"
                            class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-900/15 hover:bg-slate-50 cursor-pointer rm-transition has-[:checked]:border-[#D32F2F] has-[:checked]:bg-red-50/50"
                        >
                            <input
                                type="radio"
                                id="opt-{{ $question->id }}-{{ $letter }}"
                                name="question_{{ $question->id }}"
                                value="{{ $letter }}"
                                data-question="{{ $question->id }}"
                                class="mt-1 w-4 h-4 accent-[#D32F2F] quiz-option-input"
                                @checked($checked)
                            >
                            <span class="text-sm text-[#1E293B] leading-relaxed">
                                <strong class="font-semibold mr-1">{{ $letter }}.</strong>
                                {{ $optionText }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
    </div>

    <form id="submit-quiz-form" action="{{ route('murid.quiz.submit', $attempt) }}" method="POST" class="flex items-center justify-end pt-2">
        @csrf
        <button type="submit" class="min-h-12 px-6 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn rm-heartbeat">
            Selesaikan &amp; Kumpulkan Ujian
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const statusEl = document.getElementById('save-status');
    const countEl = document.getElementById('answered-count');
    const timerEl = document.getElementById('quiz-timer');
    const submitForm = document.getElementById('submit-quiz-form');
    const answerUrl = @json(route('murid.quiz.answer', $attempt));

    document.querySelectorAll('.quiz-option-input').forEach((input) => {
        input.addEventListener('change', async () => {
            statusEl.textContent = 'Menyimpan jawaban...';
            try {
                const res = await fetch(answerUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        question_id: Number(input.dataset.question),
                        selected_option: input.value,
                    }),
                });
                const data = await res.json();
                if (res.ok && data.saved) {
                    countEl.textContent = data.answered_count;
                    statusEl.textContent = 'Jawaban tersimpan otomatis pada ' + new Date().toLocaleTimeString('id-ID');
                } else {
                    statusEl.textContent = data.message || 'Gagal menyimpan jawaban.';
                }
            } catch {
                statusEl.textContent = 'Koneksi terganggu. Coba klik ulang pilihan Anda.';
            }
        });
    });

    if (timerEl) {
        let remaining = Number(timerEl.dataset.seconds || 0);
        const render = () => {
            const mins = Math.floor(remaining / 60);
            const secs = remaining % 60;
            timerEl.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        };
        render();
        const interval = setInterval(() => {
            if (remaining <= 0) {
                clearInterval(interval);
                submitForm?.submit();
                return;
            }
            remaining -= 1;
            render();
        }, 1000);
    }
});
</script>
@endpush
