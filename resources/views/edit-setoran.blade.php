@extends('layouts.app')

@section('title', 'Edit Setoran | Bank Sampah Kampus')

@section('content')
<section class="page-heading"><div><span class="eyebrow">ADMINISTRATOR</span><h1>Edit Data Setoran</h1><p>Perbarui informasi setoran sampah yang tersimpan pada file JSON aplikasi.</p></div></section>
<section class="sp-panel">
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    <form action="{{ route('admin.setoran.update', $setoran->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="sp-grid">
            <div class="sp-field"><label>Fakultas penyetor</label><input name="faculty" maxlength="80" value="{{ old('faculty', $setoran->faculty) }}" required></div>
            <div class="sp-field"><label>Jenis sampah</label><input name="kind" maxlength="60" value="{{ old('kind', $setoran->kind) }}" required></div>
            <div class="sp-field"><label>Kategori sampah</label><input name="category" maxlength="40" value="{{ old('category', $setoran->category) }}" required></div>
            <div class="sp-field"><label>Berat (kg)</label><input name="weight" type="number" min="0.01" step="0.01" value="{{ old('weight', $setoran->weight) }}" required></div>
            <div class="sp-field"><label>Tanggal setoran</label><input name="date" type="date" value="{{ old('date', $setoran->date->format('Y-m-d')) }}" required></div>
            <div class="sp-field"><label>Status</label><select name="status" required>@foreach(['Diterima','Diproses','Ditolak'] as $status)<option value="{{ $status }}" @selected(old('status', $setoran->status) === $status)>{{ $status }}</option>@endforeach</select></div>
        </div>
        <div class="sp-actions"><button class="btn btn-primary" type="submit">Simpan Perubahan</button><a class="btn" href="{{ route('pengelolaan') }}">Batal</a></div>
    </form>
</section>
@endsection
