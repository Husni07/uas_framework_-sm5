@extends('layouts.app')

@section('title', 'Detail Pegawai')

@section('content')
    <div class="row justify-content-center mt-3">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    Informasi Pegawai
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if ($pegawai->foto)
                            <img src="{{ asset('storage/'.$pegawai->foto) }}" alt="Foto {{ $pegawai->nama }}" width="120" height="120" class="rounded-circle object-fit-cover">
                        @else
                            <p class="text-muted">Tidak ada foto profil.</p>
                        @endif
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">NIP</strong>
                        <div class="col-md-8">{{ $pegawai->nip }}</div>
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">Nama</strong>
                        <div class="col-md-8">{{ $pegawai->nama }}</div>
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">Jenis Kelamin</strong>
                        <div class="col-md-8">{{ $pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">Alamat</strong>
                        <div class="col-md-8">{{ $pegawai->alamat }}</div>
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">Nomor Telepon</strong>
                        <div class="col-md-8">{{ $pegawai->no_hp }}</div>
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">Email</strong>
                        <div class="col-md-8">{{ $pegawai->email }}</div>
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">Jabatan</strong>
                        <div class="col-md-8">{{ $pegawai->jabatan }}</div>
                    </div>
                    <div class="row mb-2">
                        <strong class="col-md-4">Departemen</strong>
                        <div class="col-md-8">{{ $pegawai->departemen }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
