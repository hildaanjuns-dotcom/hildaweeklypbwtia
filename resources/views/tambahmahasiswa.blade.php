cat > resources/views/tambahmahasiswa.blade.php <<'BLADE'
@extends('layouts.backend')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <h3 class="mb-3 text-center">Tambah Data Mahasiswa</h3>

            <div class="card p-4">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mahasiswa.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama"
                            class="form-control"
                            value="{{ old('nama') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="number" name="nim"
                            class="form-control"
                            value="{{ old('nim') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Program Studi</label>
                        <input type="text" name="prodi"
                            class="form-control"
                            value="{{ old('prodi') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="nohp"
                            class="form-control"
                            value="{{ old('nohp') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Foto</label>
                        <input type="text" name="foto"
                            class="form-control"
                            value="{{ old('foto') }}"
                            placeholder="Contoh: foto.jpg">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>

                    <a href="{{ url('/datamahasiswa') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
BLADE