@extends('layouts.app')

@section('title', 'Rekap Nilai & Feedback')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-slate-900/10">
        <div>
            <p class="text-sm font-medium text-[#B71C1C]">Evaluasi Kompetensi</p>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Rekap Nilai &amp; Feedback</h1>
            <p class="text-sm text-slate-600 mt-1">Hasil penilaian praktik kepalangmerahan beserta catatan dari pelatih</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-900/10 px-4 py-3">
            <p class="text-xs text-slate-500">Rata-rata nilai</p>
            <p class="font-display text-2xl font-semibold text-[#B71C1C] tabular-nums">{{ $avgScore }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-900/10 p-6">
        <div tabindex="0" role="region" aria-labelledby="nilai-murid-caption" class="table-wrapper">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="nilai-murid-caption" class="text-left font-display text-base font-semibold text-[#1E293B] pb-4">Daftar penilaian praktik</caption>
                <thead>
                    <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                        <th scope="col" class="py-3 pr-4 font-medium">Tanggal</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Kompetensi</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Materi</th>
                        <th scope="col" class="py-3 pr-4 font-medium text-right">Skor</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Predikat</th>
                        <th scope="col" class="py-3 font-medium">Feedback pelatih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/5">
                    @forelse($penilaianList as $row)
                        <tr>
                            <th scope="row" class="py-3 pr-4 font-medium text-[#1E293B] tabular-nums whitespace-nowrap">{{ $row->date->format('d M Y') }}</th>
                            <td class="py-3 pr-4 font-medium text-[#1E293B]">{{ $row->competency->competency_name }}</td>
                            <td class="py-3 pr-4 text-slate-600">{{ $row->competency->material->title ?? '-' }}</td>
                            <td class="py-3 pr-4 text-right font-semibold tabular-nums {{ $row->score >= ($row->competency->standard_score ?? 75) ? 'text-emerald-700' : 'text-[#B71C1C]' }}">{{ $row->score }}</td>
                            <td class="py-3 pr-4 text-slate-700">{{ $row->grade_predicate }}</td>
                            <td class="py-3 text-slate-600">{{ $row->feedback ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada penilaian praktik yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
