@extends('layouts.app')

@section('title', ($record ? 'Ubah ' : 'Tambah ').$config['title'])

@section('content')
    <div class="page-heading"><div><p class="eyebrow">BERANDA / {{ strtoupper($config['title']) }}</p><h1>{{ $record ? 'Ubah ' : 'Tambah ' }}{{ $config['title'] }}</h1><p class="page-description">Isi data dengan benar agar laporan dan perhitungan tetap konsisten.</p></div></div>
    @if($resource === 'perubahan-keluarga')<div class="alert alert-success">Kelahiran akan menambahkan anggota anak baru. Perceraian atau meninggal menonaktifkan anggota terpilih dan menyimpan tanggal efektif. Riwayat perubahan tidak dapat diubah atau dihapus.</div>@endif
    <section class="form-panel"><form method="POST" action="{{ $record ? route('resources.update', [$resource, $record->getKey()]) : route('resources.store', $resource) }}" class="form-grid">
        @csrf @if($record) @method('PUT') @endif
        @foreach($config['fields'] as $name => $field)
            @php($value = old($name, $record?->{$name}))
            <div class="form-field {{ ($field['type'] ?? '') === 'textarea' ? 'field-wide' : '' }}">
                <label for="field-{{ $name }}">{{ $field['label'] }}@if(in_array('required', $field['rules'], true)) <span aria-hidden="true">*</span>@endif</label>
                @if(isset($field['options']) || isset($field['options_model']))
                    <select id="field-{{ $name }}" name="{{ $name }}" @if(in_array('required', $field['rules'], true)) required @endif><option value="">Pilih {{ strtolower($field['label']) }}</option>@foreach($options[$name] as $optionValue => $optionLabel)<option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ isset($field['option_label']) && $field['option_label'] === 'kelas_bpjs' ? 'Kelas '.$optionLabel : $optionLabel }}</option>@endforeach</select>
                @elseif(($field['type'] ?? '') === 'textarea')
                    <textarea id="field-{{ $name }}" name="{{ $name }}" rows="4">{{ $value }}</textarea>
                @else
                    <input id="field-{{ $name }}" name="{{ $name }}" type="{{ $field['type'] ?? 'text' }}" value="{{ $value }}" @if(($field['type'] ?? '') === 'number') min="0" step="0.01" @endif @if(in_array('required', $field['rules'], true)) required @endif @if($record && $name === 'nip') readonly @endif>
                @endif
                @error($name)<span class="field-error">{{ $message }}</span>@enderror
            </div>
        @endforeach
        <div class="form-actions field-wide"><a class="button button-secondary" href="{{ route('resources.index', $resource) }}">Batal</a><button class="button button-primary" type="submit">{{ $record ? 'Simpan Perubahan' : 'Simpan Data' }}</button></div>
    </form></section>
    <p class="page-note">Tarif dan contoh pada sistem ini merupakan simulasi studi kasus akademik, bukan ketentuan resmi BPJS.</p>
@endsection
