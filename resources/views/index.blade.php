@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h3>Dataset</h3>

        <a href="{{ route('dataset.create') }}"
           class="btn btn-success">

            Upload

        </a>

    </div>

    <table class="table table-bordered">

        <thead>

        <tr>

            <th>No</th>

            <th>Nama Dataset</th>

            <th>File</th>

            <th>Tanggal</th>

        </tr>

        </thead>

        <tbody>

        @foreach($datasets as $dataset)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $dataset->nama_dataset }}</td>

            <td>{{ $dataset->nama_file }}</td>

            <td>{{ $dataset->created_at }}</td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection