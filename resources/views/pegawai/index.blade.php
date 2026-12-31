@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
    <div class="mb-4">
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card h-100 text-bg-primary">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small text-white-50">Total Pegawai</div>
                            <div class="display-6 fw-semibold">{{ $totalPegawai }}</div>
                            <div class="small">pegawai terdaftar</div>
                        </div>
                        <i class="bi bi-people-fill fs-1" aria-hidden="true"></i>
                    </div>
                </div>
            </div>

            @forelse ($jumlahPerDepartemen as $jumlahDeprtmn)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="small text-body-secondary">Departemen</div>
                                <h5 class="card-title mb-2">{{ $jumlahDeprtmn->departemen }}</h5>
                                <span class="badge text-bg-secondary">{{ $jumlahDeprtmn->jumlah }} pegawai</span>
                            </div>
                            <span class="bg-primary-subtle text-primary rounded-circle p-3">
                                <i class="bi bi-building fs-4" aria-hidden="true"></i>
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center text-body-secondary">
                            Belum ada data departemen.
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <h4 class="mb-0">Daftar Pegawai</h4>
        <a href="{{ route('pegawai.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Pegawai
        </a>
    </div>

    <form action="{{ route('pegawai.index') }}" method="GET" class="row g-2 align-items-center mb-3">
        <div class="col-12 col-md-5">
            <input type="search" name="search" value="{{ $search }}" class="form-control"
                placeholder="Cari nama atau NIP..." aria-label="Cari nama atau NIP">
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <select name="jabatan" class="form-select" aria-label="Filter jabatan">
                <option value="">Semua Jabatan</option>
                @foreach ($daftarJabatan as $pilihanJabatan)
                    <option value="{{ $pilihanJabatan }}" @selected($jabatan === $pilihanJabatan)>
                        {{ $pilihanJabatan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-sm-6 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Cari</button>
            @if ($search !== '' || $jabatan !== '')
                <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary">Clear Filter</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Foto</th>
                            <th scope="col">NIP</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th scope="col">Jabatan</th>
                            <th scope="col">Departemen</th>
                            <th scope="col">Kontak</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pegawai as $dataPegawai)
                            <tr>
                                <th scope="row">{{ $pegawai->firstItem() + $loop->index }}</th>
                                <td class="text-center">
                                    @if ($dataPegawai->foto)
                                        <img src="{{ asset('storage/'.$dataPegawai->foto) }}" alt="Foto {{ $dataPegawai->nama }}"
                                            width="50" height="50" class="rounded-circle object-fit-cover">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $dataPegawai->nip }}</td>
                                <td>{{ $dataPegawai->nama }}</td>
                                <td>{{ $dataPegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td>{{ $dataPegawai->jabatan }}</td>
                                <td>{{ $dataPegawai->departemen }}</td>
                                <td>{{ $dataPegawai->no_hp }}<br>{{ $dataPegawai->email }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('pegawai.show', $dataPegawai) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('pegawai.edit', $dataPegawai) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('pegawai.destroy', $dataPegawai) }}" method="POST"
                                            onsubmit="return confirm('Hapus data pegawai ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Data pegawai belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pegawai->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
