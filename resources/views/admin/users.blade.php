@extends('templates.master')
@section('content')
<div class="card">
<div class="card-header">
    Data User
    <a href="{{ route('users.create') }}" class="btn btn-primary float-end">tambah</a>
</div>
<div class="card-body">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Nama Jabatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->nama_jabatan }}</td>
            </tr>
            @endforeach

    </table>

</div>
</div>
@endsection