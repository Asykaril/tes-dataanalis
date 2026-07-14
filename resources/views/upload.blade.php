@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header">

                    <h3>Upload Dataset</h3>

                </div>

                <div class="card-body">

                    <form action="{{ route('dataset.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <input
                                class="form-control"
                                type="file"
                                name="excel">

                        </div>

                        <button class="btn btn-primary">

                            Upload Excel

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection