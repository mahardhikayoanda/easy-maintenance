@extends('adminlte::page')

@section('title', 'Edit Housekeeping Complaint')

@section('content_header')
@stop

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header'>
                    @if ($breadcrumb)
                        {!! $breadcrumb !!}
                    @endif
                </div>
                <form action="{{ route('housekeeping.complaint.update', [$complaint->uuid]) }}" method="post"
                    enctype="multipart/form-data">
                    <input type="hidden" name="complaint_uuid" value="{{ $complaint->uuid }}">
                    <div class="card-body">
                        @method('PUT')
                        @csrf
                        @include('housekeeping.complaint.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                        <a href="{{ route('housekeeping.complaint.index') }}" class="btn btn-default float-right mr-1">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
@stop

@section('js')
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <script src="{{ asset('js/page/housekeeping/complaint/page-housekeeping-complaint-form.js?v=1') }}"></script>
@stop
