@extends('layouts.ecomplaint')

@section('title', 'Buat Keluhan')
@section('eyebrow', 'Form Pelaporan')
@section('page_title', 'Buat Keluhan Baru')
@section('page_description', 'Isi keluhan secara jelas agar unit layanan dapat melakukan routing dan tindak lanjut dengan cepat.')

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form action="{{ route('pelapor.complaints.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-5">
            @csrf

            <div>
                <div>
                    <label for="complaint_category_id" class="mb-2 block text-sm font-bold text-slate-700">Kategori Keluhan</label>
                    <select id="complaint_category_id" name="complaint_category_id" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('complaint_category_id') == $category->id)>
                                {{ $category->name }} - {{ $category->serviceUnit?->name ?? 'Belum ada unit' }} - Prioritas {{ $category->priority }} - SLA {{ $category->sla_hours }} jam
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-slate-500">Prioritas dan SLA ditentukan dari master kategori oleh Super Admin atau Manajemen.</p>
                </div>
            </div>

            <div>
                <label for="title" class="mb-2 block text-sm font-bold text-slate-700">Judul Keluhan</label>
                <input id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Nilai praktikum belum muncul di sistem"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-bold text-slate-700">Uraian Keluhan</label>
                <textarea id="description" name="description" rows="7" placeholder="Jelaskan kronologi, dampak, dan informasi pendukung lain."
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">{{ old('description') }}</textarea>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="location" class="mb-2 block text-sm font-bold text-slate-700">Lokasi atau Kanal Layanan</label>
                    <input id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Gedung A / AKASIA / Loket Akademik"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                </div>
                <div>
                    <label for="attachments" class="mb-2 block text-sm font-bold text-slate-700">Bukti Pendukung</label>
                    <input id="attachments" name="attachments[]" type="file" multiple
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-sm file:font-bold file:text-blue-700">
                    <p class="mt-2 text-xs text-slate-500">Maksimal 5 file, tiap file 5 MB. Format: JPG, PNG, PDF, DOC, DOCX.</p>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('pelapor.complaints.index') }}" class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-bold text-slate-600">Batal</a>
                <button class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-bold text-white">Kirim Keluhan</button>
            </div>
        </form>
    </section>
@endsection
