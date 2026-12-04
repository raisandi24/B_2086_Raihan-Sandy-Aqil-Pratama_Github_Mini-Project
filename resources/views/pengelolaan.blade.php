@extends('layouts.app')

@section('title', 'Pengelolaan Setoran | Bank Sampah Kampus')

@section('content')
<section class="page-heading">
    <div><span class="eyebrow">DATA BANK SAMPAH</span><h1>Pengelolaan Setoran Sampah</h1><p>Catat dan pantau setoran sampah dari seluruh fakultas kampus.</p></div>
    <span class="sp-pill">● Sistem aktif · {{ auth()->user()->role === 'admin' ? 'Admin' : 'User' }}</span>
</section>

<section class="management-summary setoran-stats">
    <div><span>TOTAL SETORAN</span><strong>{{ $totalCount }}</strong><small>Transaksi tercatat</small></div>
    <div><span>TOTAL BERAT SAMPAH</span><strong>{{ $totalWeight }} kg</strong><small>Akumulasi data yang dapat diakses</small></div>
    <div><span>FAKULTAS BERPARTISIPASI</span><strong>{{ $facultyCount }}</strong><small>Fakultas yang menyetorkan sampah</small></div>
</section>

<section class="sp-panel">
    <div class="sp-head"><div><h2>＋ Tambah Setoran Sampah</h2><div class="sp-hint">Isi data fakultas dan sampah yang disetorkan.</div></div></div>
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    @if (session('success'))<div class="sp-toast" role="status">{{ session('success') }}</div>@endif
    <form action="{{ route('pengelolaan.store') }}" method="POST" id="setoranForm">
        @csrf
        <div class="sp-grid">
            <div class="sp-field"><label for="faculty">Fakultas penyetor</label><input id="faculty" name="faculty" type="text" maxlength="80" placeholder="Contoh: Fakultas Ilmu Komputer" value="{{ old('faculty') }}" required></div>
            <div class="sp-field"><label for="kind">Jenis sampah</label><input id="kind" name="kind" type="text" maxlength="60" placeholder="Contoh: Botol plastik" value="{{ old('kind') }}" required></div>
            <div class="sp-field"><label for="category">Kategori sampah</label><input id="category" name="category" type="text" maxlength="40" placeholder="Contoh: Plastik" value="{{ old('category') }}" required></div>
            <div class="sp-field"><label for="weight">Berat setoran (kg)</label><input id="weight" name="weight" type="number" min="0.01" step="0.01" placeholder="Contoh: 5" value="{{ old('weight') }}" required></div>
            <div class="sp-field"><label for="date">Tanggal setoran</label><input id="date" name="date" type="date" value="{{ old('date', $today) }}" required></div>
        </div>
        <div class="sp-actions"><button class="btn btn-primary" type="submit">Simpan Setoran <span>→</span></button></div>
    </form>
</section>

<section class="sp-panel">
    <div class="sp-head"><div><h2>Daftar Setoran Sampah</h2><div class="sp-hint">{{ auth()->user()->role === 'admin' ? 'Admin dapat mengelola seluruh data setoran.' : 'Berikut data setoran yang Anda tambahkan.' }}</div></div><div class="sp-toolbar"><input class="sp-search" id="wasteSearch" type="search" placeholder="Cari fakultas atau sampah..."></div></div>
    <div class="table-responsive"><table id="wasteTable">
        <thead><tr><th>NO.</th><th>FAKULTAS PENYETOR</th><th>JENIS SAMPAH</th><th>KATEGORI</th><th>BERAT</th><th>TANGGAL</th><th>STATUS</th>@if(auth()->user()->role === 'admin')<th>AKSI</th>@endif</tr></thead>
        <tbody>
        @forelse ($deposits as $deposit)
            <tr data-search="{{ mb_strtolower($deposit->faculty . ' ' . $deposit->kind . ' ' . $deposit->category) }}">
                <td class="row-no">{{ $loop->iteration }}</td><td class="sp-faculty">{{ $deposit->faculty }}</td><td>{{ $deposit->kind }}</td><td><span class="sp-tag">{{ $deposit->category }}</span></td><td class="sp-weight">{{ number_format((float) $deposit->weight, 2, ',', '.') }} kg</td><td>{{ $deposit->date->format('d M Y') }}</td><td>{{ $deposit->status }}</td>
                @if(auth()->user()->role === 'admin')
                <td style="white-space:nowrap"><a class="text-link" href="{{ route('admin.setoran.edit', $deposit->id) }}">Edit</a>
                    <form action="{{ route('admin.setoran.delete', $deposit->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus data setoran ini?')">@csrf @method('DELETE')<button type="submit" class="text-link" style="border:0;background:none;cursor:pointer;color:#c0392b">Hapus</button></form>
                </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center;padding:24px">Belum ada data setoran.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div id="emptyState" class="empty-state" hidden>Data tidak ditemukan.</div>
    <div class="sp-footnote">Data setoran disimpan pada file JSON lokal di dalam aplikasi dan terhubung dengan akun pengguna yang memasukkannya.</div>
</section>
@endsection
