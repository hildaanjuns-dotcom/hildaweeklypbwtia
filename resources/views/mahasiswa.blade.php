
@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <h3>Data Mahasiswa</h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ url('/tambahmahasiswa') }}" class="btn btn-success mt-3">
        Tambah +
    </a>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Email</th>
                    <th>No.HP</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($datas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>

                        <td>
                            @if ($data->foto)
                                <img src="{{ asset($data->foto) }}"
                                     width="70"
                                     height="70"
                                     style="object-fit: cover;">
                            @else
                                Tidak ada foto
                            @endif
                        </td>

                        <td>
                            <button class="btn btn-primary btn-sm" disabled>
                                Edit
                            </button>

                            <button class="btn btn-danger btn-sm" disabled>
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
