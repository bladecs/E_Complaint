@extends('layouts.ecomplaint')

@section('title', 'Edit Kategori Keluhan')
@section('eyebrow', 'Master Data')
@section('page_title', 'Edit Kategori Keluhan')
@section('page_description', 'Perubahan prioritas dan SLA akan dipakai pada keluhan baru setelah kategori ini diperbarui.')

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form action="{{ route('master.complaint-categories.update', $category) }}" method="POST" class="grid gap-5">
            @csrf
            @method('PATCH')

            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-bold text-slate-700">Nama Kategori</label>
                    <input id="name" name="name" value="{{ old('name', $category->name) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700">
                </div>

                <div>
                    <label for="service_unit_id" class="mb-2 block text-sm font-bold text-slate-700">Unit Tujuan</label>
                    <select id="service_unit_id" name="service_unit_id" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700">
                        <option value="">Belum ditentukan</option>
                        @foreach ($serviceUnits as $unit)
                            <option value="{{ $unit->id }}" @selected(old('service_unit_id', $category->service_unit_id) == $unit->id)>{{ $unit->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <label for="priority" class="mb-2 block text-sm font-bold text-slate-700">Prioritas</label>
                    <select id="priority" name="priority" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700">
                        @foreach (['low' => 'Rendah', 'normal' => 'Normal', 'high' => 'Tinggi', 'urgent' => 'Mendesak'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('priority', $category->priority) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sla_hours" class="mb-2 block text-sm font-bold text-slate-700">SLA dalam Jam</label>
                    <input id="sla_hours" name="sla_hours" type="number" min="1" max="720" value="{{ old('sla_hours', $category->sla_hours) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700">
                </div>
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-bold text-slate-700">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700">{{ old('description', $category->description) }}</textarea>
            </div>

            <label class="flex items-center gap-3 text-sm font-bold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="h-4 w-4 rounded border-slate-300 text-blue-700">
                Kategori aktif dan dapat dipilih pelapor
            </label>

            <div class="flex justify-end gap-3">
                <a href="{{ route('master.complaint-categories.index') }}" class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-bold text-slate-600">Batal</a>
                <button class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-bold text-white">Simpan Kategori</button>
            </div>
        </form>
    </section>
@endsection
