@extends('layouts.app')

@section('title', 'Rekap Absensi Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-slate-900/10">
        <p class="text-sm font-medium text-[#B71C1C]">Kehadiran Anggota</p>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Rekapitulasi Absensi Pribadi</h1>
        <p class="text-sm text-slate-600 mt-1">Riwayat kehadiran latihan rutin, diklat, dan tugas UKS yang dicatat pelatih</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Hadir</p>
            <p class="font-display text-2xl font-semibold text-emerald-700 tabular-nums mt-1">{{ $summary['present'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Izin</p>
            <p class="font-display text-2xl font-semibold text-amber-700 tabular-nums mt-1">{{ $summary['excused'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Sakit</p>
            <p class="font-display text-2xl font-semibold text-sky-700 tabular-nums mt-1">{{ $summary['sick'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Alfa</p>
            <p class="font-display text-2xl font-semibold text-[#B71C1C] tabular-nums mt-1">{{ $summary['absent'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4 col-span-2 sm:col-span-1">
            <p class="text-xs text-slate-500">Poin keaktifan</p>
            <p class="font-display text-2xl font-semibold text-[#1E293B] tabular-nums mt-1">{{ $summary['points'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-900/10 p-6">
        <div tabindex="0" role="region" aria-labelledby="absensi-murid-caption" class="table-wrapper">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="absensi-murid-caption" class="text-left font-display text-base font-semibold text-[#1E293B] pb-4">Daftar riwayat absensi</caption>
                <thead>
                    <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                        <th scope="col" class="py-3 pr-4 font-medium">Tanggal</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Nama sesi</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Jenis kegiatan</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Status</th>
                        <th scope="col" class="py-3 font-medium">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/5">
                    @forelse($riwayat as $row)
                        @php
                            $badgeClass = match($row->status) {
                                'present' => 'bg-emerald-50 text-emerald-800',
                                'excused' => 'bg-amber-50 text-amber-800',
                                'sick' => 'bg-sky-50 text-sky-800',
                                default => 'bg-red-50 text-[#B71C1C]',
                            };
                        @endphp
                        <tr>
                            <th scope="row" class="py-3 pr-4 font-medium text-[#1E293B] tabular-nums whitespace-nowrap">{{ $row->session->date->format('d M Y') }}</th>
                            <td class="py-3 pr-4 text-[#1E293B]">{{ $row->session->session_name }}</td>
                            <td class="py-3 pr-4 text-slate-600">{{ $row->session->activity_type ?? '-' }}</td>
                            <td class="py-3 pr-4">
                                <span class="inline-block px-2.5 py-1 rounded-md text-xs font-medium {{ $badgeClass }}">{{ $row->statusLabel() }}</span>
                            </td>
                            <td class="py-3 text-slate-600">{{ $row->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">Belum ada data absensi untuk akun Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
