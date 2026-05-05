@extends('layouts.ecomplaint')

@section('title', 'Dashboard Admin Unit')
@section('eyebrow', 'Panel Admin Unit')
@section('page_title', 'Monitoring Keluhan Masuk')
@section('page_description', 'Kelola keluhan yang masuk, beri tanggapan, ubah status, dan lakukan eskalasi bila diperlukan.')
@section('page_action')
    <a href="{{ route('admin-unit.complaints.index') }}" class="inline-flex rounded-lg bg-white px-4 py-2 text-sm font-bold text-blue-800 shadow-sm transition hover:bg-blue-50">Keluhan Masuk</a>
@endsection

@section('content')
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-ecomplaint.stat-card label="Keluhan Masuk" :value="$stats['incoming_complaints']" hint="Submitted dan routed." />
        <x-ecomplaint.stat-card label="Sedang Diproses" :value="$stats['in_progress_complaints']" hint="Dalam tindak lanjut unit." />
        <x-ecomplaint.stat-card label="Selesai" :value="$stats['resolved_complaints']" hint="Resolved dan closed." />
        <x-ecomplaint.stat-card label="Melewati SLA" :value="$stats['overdue_complaints']" hint="Perlu perhatian segera." />
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_420px]">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-bold text-slate-900">Keluhan Terbaru</h2>
                <a href="{{ route('admin-unit.complaints.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat semua</a>
            </div>
            <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Tiket</th>
                            <th class="px-4 py-3">Pelapor</th>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentComplaints as $complaint)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin-unit.complaints.show', $complaint) }}" class="font-bold text-blue-800 hover:underline">{{ $complaint->ticket_number }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $complaint->reporter?->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $complaint->serviceUnit?->name ?? '-' }}</td>
                                <td class="px-4 py-3"><x-ecomplaint.status-badge :status="$complaint->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada keluhan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Unit Layanan</h2>
            <div class="mt-4 grid gap-3">
                @foreach ($serviceUnits as $unit)
                    <div class="rounded-lg border border-slate-200 p-4">
                        <p class="font-bold text-slate-900">{{ $unit->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $unit->email ?? '-' }}</p>
                    </div>
                @endforeach
            </div>
        </aside>
    </section>
@endsection
