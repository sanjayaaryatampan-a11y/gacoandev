@extends('template.master')

@section('content')
<div class="card">
    <div class="card-master">
        Data User

        <a href="{{ route('users.create') }}"
        class="btn btn-primary float-end">Tambah</a>

    </div>
<div class="card-body">
    <table class="table table-bordered">
        <thead>
            <tr>
            <th>No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Nama Jabatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->Email }}</td>
                <td>{{ $user->Nama_Jabatan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>


@endsection
