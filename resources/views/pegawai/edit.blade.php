@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
    <div class="row justify-content-center mt-3">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    Edit Data Pegawai
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">Periksa kembali data yang dimasukkan.</div>
                    @endif

                    <form action="{{ route('pegawai.update', $pegawai) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3 row">
                            <label for="nip" class="col-md-4 col-form-label text-md-end">NIP</label>
                            <div class="col-md-6">
                                <input id="nip" name="nip" value="{{ old('nip', $pegawai->nip) }}" required maxlength="30"
                                    class="form-control @error('nip') is-invalid @enderror">
                                @error('nip')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="nama" class="col-md-4 col-form-label text-md-end">Nama Lengkap</label>
                            <div class="col-md-6">
                                <input id="nama" name="nama" value="{{ old('nama', $pegawai->nama) }}" required maxlength="150"
                                    class="form-control @error('nama') is-invalid @enderror">
                                @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="jenis_kelamin" class="col-md-4 col-form-label text-md-end">Jenis Kelamin</label>
                            <div class="col-md-6">
                                <select id="jenis_kelamin" name="jenis_kelamin" required
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="L" @selected(old('jenis_kelamin', $pegawai->jenis_kelamin) === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin', $pegawai->jenis_kelamin) === 'P')>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="alamat" class="col-md-4 col-form-label text-md-end">Alamat</label>
                            <div class="col-md-6">
                                <textarea id="alamat" name="alamat" rows="3" required
                                    class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pegawai->alamat) }}</textarea>
                                @error('alamat')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="no_hp" class="col-md-4 col-form-label text-md-end">Nomor Telepon</label>
                            <div class="col-md-6">
                                <input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp', $pegawai->no_hp) }}" required maxlength="20"
                                    class="form-control @error('no_hp') is-invalid @enderror">
                                @error('no_hp')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="email" class="col-md-4 col-form-label text-md-end">Email</label>
                            <div class="col-md-6">
                                <input id="email" name="email" type="email" value="{{ old('email', $pegawai->email) }}" required maxlength="255"
                                    class="form-control @error('email') is-invalid @enderror">
                                @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="jabatan" class="col-md-4 col-form-label text-md-end">Jabatan</label>
                            <div class="col-md-6">
                                <input id="jabatan" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" required maxlength="100"
                                    class="form-control @error('jabatan') is-invalid @enderror">
                                @error('jabatan')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="departemen" class="col-md-4 col-form-label text-md-end">Departemen</label>
                            <div class="col-md-6">
                                <input id="departemen" name="departemen" value="{{ old('departemen', $pegawai->departemen) }}" required maxlength="100"
                                    class="form-control @error('departemen') is-invalid @enderror">
                                @error('departemen')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="foto" class="col-md-4 col-form-label text-md-end">Foto Profil</label>
                            <div class="col-md-6">
                                @if ($pegawai->foto)
                                    <div class="mb-2 text-center">
                                        <img src="{{ asset('storage/'.$pegawai->foto) }}" alt="Foto {{ $pegawai->nama }}"
                                            width="60" height="60" class="rounded-circle object-fit-cover">
                                    </div>
                                @endif
                                <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                    class="form-control @error('foto') is-invalid @enderror">
                                <div class="form-text">JPG, JPEG, atau PNG, maksimal 2 MB.</div>
                                @error('foto')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
