@extends('layouts.ecomplaint')

@section('title', 'Dashboard Manajemen')
@section('eyebrow', 'Dashboard Analitik')
@section('page_title', 'Evaluasi Layanan Akademik')
@section('page_description', 'Pantau tren keluhan, rasio penyelesaian, beban unit layanan, dan tiket yang melewati SLA.')

@section('content')
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <x-ecomplaint.stat-card label="Total Keluhan" :value="$stats['total_complaints']" />
        <x-ecomplaint.stat-card label="Keluhan Aktif" :value="$stats['open_complaints']" />
        <x-ecomplaint.stat-card label="Selesai" :value="$stats['resolved_complaints']" />
        <x-ecomplaint.stat-card label="Resolution Rate" :value="$stats['resolution_rate'].'%'" />
        <x-ecomplaint.stat-card label="Melewati SLA" :value="$stats['overdue_complaints']" />
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[0.9fr_1.5fr]">
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Keluhan per Unit</h2>
            <div class="mt-5 grid gap-3">
                @forelse ($complaintsByUnit as $unit)
                    @php($max = max(1, $complaintsByUnit->max('complaints_count')))
                    <div>
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold text-slate-700">{{ $unit->name }}</span>
                            <span class="font-bold text-blue-800">{{ $unit->complaints_count }}</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-blue-700" style="width: {{ ($unit->complaints_count / $max) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data unit.</p>
                @endforelse
            </div>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Status Keluhan</h2>
            <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach (\App\Models\Complaint::STATUSES as $status)
                    <div class="rounded-lg border border-slate-200 p-4">
                        <x-ecomplaint.status-badge :status="$status" />
                        <p class="mt-3 text-2xl font-bold text-slate-900">{{ $complaintsByStatus[$status] ?? 0 }}</p>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Keluhan Terbaru</h2>
        <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="px-4 py-3">Pelapor</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Unit</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentComplaints as $complaint)
                        <tr>
                            <td class="px-4 py-3 font-bold text-blue-800">{{ $complaint->ticket_number }}</td>
                            <td class="px-4 py-3">{{ $complaint->reporter?->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $complaint->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $complaint->serviceUnit?->name ?? '-' }}</td>
                            <td class="px-4 py-3"><x-ecomplaint.status-badge :status="$complaint->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada keluhan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
