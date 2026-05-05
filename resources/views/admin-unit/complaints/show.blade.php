@extends('layouts.ecomplaint')

@section('title', $complaint->ticket_number)
@section('eyebrow', 'Penanganan Keluhan')
@section('page_title', $complaint->title)
@section('page_description', 'Nomor tiket: '.$complaint->ticket_number.' - pelapor: '.($complaint->reporter?->name ?? '-'))

@section('content')
    <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_520px]">
        <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <x-ecomplaint.status-badge :status="$complaint->status" />
                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold uppercase text-slate-700">{{ $complaint->priority }}</span>
                @if ($complaint->isOverdue())
                    <span class="rounded-md bg-rose-100 px-2.5 py-1 text-xs font-bold uppercase text-rose-800">Melewati SLA</span>
                @endif
            </div>

            <dl class="mt-6 grid gap-4 text-sm md:grid-cols-2">
                <div><dt class="font-bold text-slate-500">Kategori</dt><dd class="mt-1">{{ $complaint->category?->name ?? '-' }}</dd></div>
                <div><dt class="font-bold text-slate-500">Unit Layanan</dt><dd class="mt-1">{{ $complaint->serviceUnit?->name ?? '-' }}</dd></div>
                <div><dt class="font-bold text-slate-500">Lokasi/Kanal</dt><dd class="mt-1">{{ $complaint->location ?? '-' }}</dd></div>
                <div><dt class="font-bold text-slate-500">Batas SLA</dt><dd class="mt-1">{{ $complaint->due_at?->format('d M Y H:i') ?? '-' }}</dd></div>
            </dl>

            <div class="mt-6 border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold text-slate-900">Uraian Keluhan</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $complaint->description }}</p>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <section class="rounded-lg border border-slate-200 p-4">
                    <h3 class="font-bold text-slate-900">Update Status</h3>
                    <form action="{{ route('admin-unit.complaints.update-status', $complaint) }}" method="POST" class="mt-4 grid gap-3">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach (\App\Models\Complaint::STATUSES as $status)
                                <option value="{{ $status }}" @selected($complaint->status === $status)>{{ str_replace('_', ' ', $status) }}</option>
                            @endforeach
                        </select>
                        <textarea name="change_note" rows="3" placeholder="Catatan perubahan status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        <button class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-bold text-white">Simpan Status</button>
                    </form>
                </section>

                <section class="rounded-lg border border-slate-200 p-4">
                    <h3 class="font-bold text-slate-900">Eskalasi</h3>
                    <form action="{{ route('admin-unit.complaints.escalate', $complaint) }}" method="POST" class="mt-4 grid gap-3">
                        @csrf
                        <select name="to_unit_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">Tetap di unit saat ini</option>
                            @foreach ($serviceUnits as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                        <select name="escalated_to" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">Tidak pilih personel</option>
                            @foreach ($adminUsers as $adminUser)
                                <option value="{{ $adminUser->id }}">{{ $adminUser->name }} - {{ $adminUser->role?->name }}</option>
                            @endforeach
                        </select>
                        <textarea name="reason" rows="3" placeholder="Alasan eskalasi" class="rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        <button class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-bold text-white">Eskalasi Keluhan</button>
                    </form>
                </section>
            </div>

            <section class="mt-6 rounded-lg border border-slate-200 p-4">
                <h3 class="font-bold text-slate-900">Tambah Tanggapan</h3>
                <form action="{{ route('admin-unit.complaints.responses.store', $complaint) }}" method="POST" class="mt-4 grid gap-3">
                    @csrf
                    <textarea name="message" rows="4" placeholder="Tulis tanggapan untuk pelapor atau catatan internal" class="rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                    <div class="grid gap-3 md:grid-cols-2">
                        <select name="visibility" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="public">Tampil ke pelapor</option>
                            <option value="internal">Catatan internal</option>
                        </select>
                        <select name="status_after" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">Tidak ubah status</option>
                            <option value="in_progress">In progress</option>
                            <option value="waiting_response">Waiting response</option>
                            <option value="resolved">Resolved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <button class="w-fit rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white">Simpan Tanggapan</button>
                </form>
            </section>
        </article>

        <aside class="grid gap-6">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Lampiran</h2>
                <div class="mt-4 grid gap-2">
                    @forelse ($complaint->attachments as $attachment)
                        <a href="{{ asset('storage/'.$attachment->file_path) }}" target="_blank" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">{{ $attachment->file_name }}</a>
                    @empty
                        <p class="text-sm text-slate-500">Tidak ada lampiran.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Tanggapan</h2>
                <div class="mt-4 grid gap-3">
                    @forelse ($complaint->responses as $response)
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <span class="text-xs font-bold uppercase text-slate-500">{{ $response->visibility }}</span>
                                @if ($response->status_after)
                                    <x-ecomplaint.status-badge :status="$response->status_after" />
                                @endif
                            </div>
                            <p class="text-sm leading-6 text-slate-700">{{ $response->message }}</p>
                            <p class="mt-2 text-xs text-slate-500">{{ $response->responder?->name ?? '-' }} - {{ $response->created_at?->format('d M Y H:i') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada tanggapan.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Riwayat Status</h2>
                <div class="mt-4 grid gap-3">
                    @foreach ($complaint->statusHistories as $history)
                        <div class="border-l-4 border-blue-700 pl-3">
                            <p class="text-sm font-bold">{{ str_replace('_', ' ', $history->to_status) }}</p>
                            <p class="text-xs text-slate-500">{{ $history->created_at?->format('d M Y H:i') }} oleh {{ $history->changer?->name ?? '-' }}</p>
                            @if ($history->change_note)
                                <p class="mt-1 text-sm text-slate-600">{{ $history->change_note }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        </aside>
    </section>
@endsection
