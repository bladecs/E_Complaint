@extends('layouts.ecomplaint')

@section('title', 'Dashboard Super Admin')
@section('eyebrow', 'Super Admin')
@section('page_title', 'Konfigurasi Sistem E-Complaint')
@section('page_description', 'Ringkasan pengguna, unit layanan, kategori keluhan, dan tiket yang masuk ke sistem.')

@section('content')
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-ecomplaint.stat-card label="Pengguna" :value="$stats['users']" hint="Akun semua role." />
        <x-ecomplaint.stat-card label="Unit Layanan" :value="$stats['service_units']" hint="Unit tujuan routing keluhan." />
        <x-ecomplaint.stat-card label="Kategori" :value="$stats['complaint_categories']" hint="Kategori untuk routing otomatis." />
        <x-ecomplaint.stat-card label="Keluhan" :value="$stats['complaints']" hint="Total tiket yang tercatat." />
    </section>

    <section class="mt-6 grid gap-6 lg:grid-cols-3">
        <a href="{{ route('admin-unit.complaints.index') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-blue-700">Operasional</p>
            <h2 class="mt-3 text-xl font-bold text-slate-900">Kelola Keluhan Masuk</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Buka antrian keluhan, tanggapan, status, dan eskalasi.</p>
        </a>
        <a href="{{ route('manajemen.dashboard') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-emerald-700">Analitik</p>
            <h2 class="mt-3 text-xl font-bold text-slate-900">Dashboard Manajemen</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Lihat rasio penyelesaian, status, dan beban unit layanan.</p>
        </a>
        <a href="{{ route('master.complaint-categories.index') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-slate-500">Master Data</p>
            <h2 class="mt-3 text-xl font-bold text-slate-900">Unit dan Kategori</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Atur kategori, unit tujuan, prioritas, dan SLA yang digunakan untuk routing keluhan.</p>
        </a>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Keluhan Terbaru</h2>
        <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="px-4 py-3">Pelapor</th>
                        <th class="px-4 py-3">Keluhan</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentComplaints as $complaint)
                        <tr>
                            <td class="px-4 py-3 font-bold text-blue-800">{{ $complaint->ticket_number }}</td>
                            <td class="px-4 py-3">{{ $complaint->reporter?->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $complaint->title }}</td>
                            <td class="px-4 py-3"><x-ecomplaint.status-badge :status="$complaint->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada keluhan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
