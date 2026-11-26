@extends('adminlte::page')

@section('title', 'Create Patrol Schedule')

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
                <form action="{{ route('security.patrol-schedule.store') }}" method="post" enctype="multipart/form-data"
                    id="patrol-schedule-form">
                    <div class="card-body">
                        @method('POST')
                        @csrf
                        @include('security.patrol.patrol_schedule.form')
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
    <script src="{{ asset('js/page/security/patrol/patrol-schedule/page-patrol-schedule-create.js?v=1') }}"></script>
@stop
