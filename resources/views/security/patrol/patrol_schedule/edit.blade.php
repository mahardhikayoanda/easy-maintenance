@extends('adminlte::page')

@section('title', 'Edit Patrol Schedule')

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
                <form action="{{ route('security.patrol-schedule.update', [$patrol_schedule->uuid]) }}" method="POST"
                    enctype="multipart/form-data" id="patrol-schedule-form">
                    <input type="hidden" name="uuid" value="{{ $patrol_schedule->uuid }}">
                    <div class="card-body">
                        @method('PUT')
                        @csrf
                        @include('security.patrol.patrol_schedule.form', ['isEdit' => true])
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-schedule">Simpan</button>
                        <a href="{{ route('security.patrol-schedule.index') }}" class="btn btn-default float-right mr-1">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/security/patrol/patrol-schedule/page-patrol-schedule-edit.js?v=1') }}"></script>
@stop
