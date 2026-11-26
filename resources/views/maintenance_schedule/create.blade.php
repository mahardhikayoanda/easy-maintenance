@extends('adminlte::page')

@section('title', 'Create Jadwal Maintenance')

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
                <form action="{{ route('maintenance-schedule.store') }}" method="post" enctype="multipart/form-data"
                    id="maintenance-schedule-form">
                    <div class="card-body">
                        @method('POST')
                        @csrf
                        @include('maintenance_schedule.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-schedule">Simpan</button>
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
    <script src="{{ asset('js/page/page-maintenance-schedule-create.js?v=2') }}"></script>
@stop
