@extends('adminlte::page')

@section('title', 'Edit Jadwal Maintenance')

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
                <form action="{{ route('maintenance-schedule.update', [$maintenance_schedule->uuid]) }}" method="POST"
                    enctype="multipart/form-data">
                    <div class='card-body'>
                        @method('PUT')
                        @csrf
                        @include('maintenance_schedule.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                        <a href="{{ route('maintenance-schedule') }}" class="btn btn-default float-right mr-1">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('maintenance_schedule.forms.complaint_form_modal')
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/page-maintenance-schedule-edit.js?v=2') }}"></script>
@stop
