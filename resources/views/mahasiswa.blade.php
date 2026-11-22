@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <div class="row">
        <div class="col-md-12">

            <h3>Data Mahasiswa</h3>

            <button type="button" class="btn btn-success mt-4">
                Tambah +
            </button>

            <table class="table table-bordered mt-3">
                <thead>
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

                    @foreach ($datas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>

                        <td>
                            <img src="{{ asset($data->foto) }}"
                                 width="70"
                                 height="70"
                                 alt="Foto {{ $data->nama }}">
                        </td>

                        <td>
                            <button type="button" class="btn btn-primary">
                                Edit
                            </button>

                            <button type="button" class="btn btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection