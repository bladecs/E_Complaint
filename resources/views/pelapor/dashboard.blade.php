@extends('layouts.ecomplaint')

@section('title', 'Dashboard Pelapor')
@section('eyebrow', 'Portal Pelapor')
@section('page_title', 'Dashboard Keluhan Saya')
@section('page_description', 'Buat keluhan layanan akademik, pantau status tiket, dan baca tanggapan unit layanan.')
@section('page_action')
    <a href="{{ route('pelapor.complaints.create') }}" class="inline-flex rounded-lg bg-white px-4 py-2 text-sm font-bold text-blue-800 shadow-sm transition hover:bg-blue-50">Buat Keluhan</a>
@endsection

@section('content')
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-ecomplaint.stat-card label="Total Keluhan" :value="$stats['total_complaints']" hint="Semua keluhan yang pernah Anda kirim." />
        <x-ecomplaint.stat-card label="Masih Diproses" :value="$stats['open_complaints']" hint="Keluhan yang menunggu tindak lanjut." />
        <x-ecomplaint.stat-card label="Selesai" :value="$stats['resolved_complaints']" hint="Keluhan yang sudah selesai atau ditutup." />
        <x-ecomplaint.stat-card label="Kategori Aktif" :value="$stats['category_count']" hint="Pilihan kategori layanan tersedia." />
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Keluhan Terbaru</h2>
                <p class="mt-1 text-sm text-slate-500">Riwayat singkat tiket yang baru Anda kirim.</p>
            </div>
            <a href="{{ route('pelapor.complaints.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat semua</a>
        </div>

        <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Unit</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($recentComplaints as $complaint)
                        <tr>
                            <td class="px-4 py-3 font-bold text-blue-800">{{ $complaint->ticket_number }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('pelapor.complaints.show', $complaint) }}" class="font-semibold text-slate-900 hover:text-blue-700">{{ $complaint->title }}</a>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $complaint->serviceUnit?->name ?? '-' }}</td>
                            <td class="px-4 py-3"><x-ecomplaint.status-badge :status="$complaint->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada keluhan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
