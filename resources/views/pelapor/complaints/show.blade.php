@extends('layouts.ecomplaint')

@section('title', $complaint->ticket_number)
@section('eyebrow', 'Detail Tiket')
@section('page_title', $complaint->title)
@section('page_description', 'Nomor tiket: '.$complaint->ticket_number)

@section('content')
    <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_440px]">
        <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <x-ecomplaint.status-badge :status="$complaint->status" />
                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold uppercase text-slate-700">{{ $complaint->priority }}</span>
                @if ($complaint->isOverdue())
                    <span class="rounded-md bg-rose-100 px-2.5 py-1 text-xs font-bold uppercase text-rose-800">Melewati SLA</span>
                @endif
            </div>

            <dl class="mt-6 grid gap-4 text-sm md:grid-cols-2">
                <div>
                    <dt class="font-bold text-slate-500">Kategori</dt>
                    <dd class="mt-1 text-slate-900">{{ $complaint->category?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="font-bold text-slate-500">Unit Layanan</dt>
                    <dd class="mt-1 text-slate-900">{{ $complaint->serviceUnit?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="font-bold text-slate-500">Dikirim</dt>
                    <dd class="mt-1 text-slate-900">{{ $complaint->submitted_at?->format('d M Y H:i') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="font-bold text-slate-500">Batas SLA</dt>
                    <dd class="mt-1 text-slate-900">{{ $complaint->due_at?->format('d M Y H:i') ?? '-' }}</dd>
                </div>
            </dl>

            <div class="mt-6 border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold text-slate-900">Uraian Keluhan</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $complaint->description }}</p>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold text-slate-900">Tanggapan Unit Layanan</h2>
                <div class="mt-4 grid gap-3">
                    @forelse ($complaint->responses->where('visibility', 'public') as $response)
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm leading-6 text-slate-700">{{ $response->message }}</p>
                            <p class="mt-2 text-xs font-semibold text-slate-500">{{ $response->responder?->name ?? '-' }} - {{ $response->created_at?->format('d M Y H:i') }}</p>
                        </div>
                    @empty
                        <p class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500">Belum ada tanggapan dari unit layanan.</p>
                    @endforelse
                </div>
            </div>
        </article>

        <aside class="grid gap-6">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Bukti Pendukung</h2>
                <div class="mt-4 grid gap-2">
                    @forelse ($complaint->attachments as $attachment)
                        <a href="{{ asset('storage/'.$attachment->file_path) }}" target="_blank" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                            {{ $attachment->file_name }}
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">Tidak ada lampiran.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Riwayat Status</h2>
                <div class="mt-4 grid gap-3">
                    @foreach ($complaint->statusHistories as $history)
                        <div class="border-l-4 border-blue-700 pl-3">
                            <p class="text-sm font-bold text-slate-900">{{ str_replace('_', ' ', $history->to_status) }}</p>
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
