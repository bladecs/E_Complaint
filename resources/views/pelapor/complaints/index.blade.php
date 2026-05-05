@extends('layouts.ecomplaint')

@section('title', 'Keluhan Saya')
@section('eyebrow', 'Riwayat Pelapor')
@section('page_title', 'Keluhan Saya')
@section('page_description', 'Cari dan pantau seluruh tiket keluhan yang pernah Anda kirim.')
@section('page_action')
    <a href="{{ route('pelapor.complaints.create') }}" class="inline-flex rounded-lg bg-white px-4 py-2 text-sm font-bold text-blue-800 shadow-sm transition hover:bg-blue-50">Buat Keluhan</a>
@endsection

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" class="grid gap-3 md:grid-cols-[1fr_220px_auto]">
            <input name="q" value="{{ $selectedQuery }}" placeholder="Cari tiket, judul, kategori, unit"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
            <select name="status" class="rounded-lg border border-slate-300 px-4 py-2 text-sm outline-none focus:border-blue-700">
                <option value="">Semua status</option>
                @foreach (\App\Models\Complaint::STATUSES as $status)
                    <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ str_replace('_', ' ', $status) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-bold text-white">Filter</button>
        </form>

        <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="px-4 py-3">Keluhan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Unit</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($complaints as $complaint)
                        <tr>
                            <td class="px-4 py-3 font-bold text-blue-800">{{ $complaint->ticket_number }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('pelapor.complaints.show', $complaint) }}" class="font-semibold text-slate-900 hover:text-blue-700">{{ $complaint->title }}</a>
                                <p class="mt-1 text-xs text-slate-500">{{ $complaint->submitted_at?->format('d M Y H:i') }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $complaint->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $complaint->serviceUnit?->name ?? '-' }}</td>
                            <td class="px-4 py-3"><x-ecomplaint.status-badge :status="$complaint->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Data keluhan belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $complaints->links() }}</div>
    </section>
@endsection
