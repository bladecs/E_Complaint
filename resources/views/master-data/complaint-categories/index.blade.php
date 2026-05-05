@extends('layouts.ecomplaint')

@section('title', 'Master Kategori Keluhan')
@section('eyebrow', 'Master Data')
@section('page_title', 'Kategori, Prioritas, dan SLA')
@section('page_description', 'Kategori keluhan, prioritas, unit tujuan, dan SLA ditentukan oleh Super Admin atau Manajemen. Pelapor hanya memilih kategori saat membuat tiket.')

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="overflow-hidden rounded-lg border border-slate-200">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Unit Tujuan</th>
                        <th class="px-4 py-3">Prioritas</th>
                        <th class="px-4 py-3">SLA</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-bold text-slate-900">{{ $category->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $category->code }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $category->serviceUnit?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-md bg-blue-100 px-2.5 py-1 text-xs font-bold uppercase text-blue-800">{{ $category->priority }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $category->sla_hours }} jam</td>
                            <td class="px-4 py-3">
                                <span class="rounded-md px-2.5 py-1 text-xs font-bold uppercase {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $category->is_active ? 'aktif' : 'nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('master.complaint-categories.edit', $category) }}" class="font-bold text-blue-700 hover:underline">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $categories->links() }}</div>
    </section>
@endsection
