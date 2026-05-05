@extends('layouts.ecomplaint')

@section('title', 'Keluhan Masuk')
@section('eyebrow', 'Panel Admin Unit')
@section('page_title', 'Keluhan Masuk')
@section('page_description', 'Filter keluhan berdasarkan status, unit layanan, atau kata kunci.')

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" class="grid gap-3 lg:grid-cols-[1fr_190px_240px_auto]">
            <input name="q" value="{{ $selectedQuery }}" placeholder="Cari tiket, pelapor, judul, kategori"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm outline-none focus:border-blue-700">
            <select name="status" class="rounded-lg border border-slate-300 px-4 py-2 text-sm outline-none focus:border-blue-700">
                <option value="">Semua status</option>
                @foreach (\App\Models\Complaint::STATUSES as $status)
                    <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ str_replace('_', ' ', $status) }}</option>
                @endforeach
            </select>
            <select name="service_unit_id" class="rounded-lg border border-slate-300 px-4 py-2 text-sm outline-none focus:border-blue-700">
                <option value="">Semua unit</option>
                @foreach ($serviceUnits as $unit)
                    <option value="{{ $unit->id }}" @selected($selectedUnit === $unit->id)>{{ $unit->name }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-bold text-white">Filter</button>
        </form>

        <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="px-4 py-3">Pelapor</th>
                        <th class="px-4 py-3">Keluhan</th>
                        <th class="px-4 py-3">SLA</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($complaints as $complaint)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin-unit.complaints.show', $complaint) }}" class="font-bold text-blue-800 hover:underline">{{ $complaint->ticket_number }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $complaint->reporter?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $complaint->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $complaint->category?->name ?? '-' }} - {{ $complaint->serviceUnit?->name ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $complaint->due_at?->format('d M Y H:i') ?? '-' }}
                                @if ($complaint->isOverdue())
                                    <span class="mt-1 block text-xs font-bold text-rose-700">Melewati SLA</span>
                                @endif
                            </td>
                            <td class="px-4 py-3"><x-ecomplaint.status-badge :status="$complaint->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Data keluhan belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $complaints->links() }}</div>
    </section>
@endsection
