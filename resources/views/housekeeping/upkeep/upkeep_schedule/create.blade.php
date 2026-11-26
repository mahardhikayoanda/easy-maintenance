@extends('adminlte::page')

@section('title', 'Create Upkeep Schedule')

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
                <form action="{{ route('housekeeping.upkeep-schedule.store') }}" method="post" enctype="multipart/form-data"
                    id="upkeep-schedule-form">
                    <div class="card-body">
                        @method('POST')
                        @csrf
                        @include('housekeeping.upkeep.upkeep_schedule.form')
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-schedule">Simpan</button>
                        <a href="{{ route('housekeeping.upkeep-schedule.index') }}"
                            class="btn btn-default float-right mr-1">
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
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-schedule/page-upkeep-schedule-create.js?v=1') }}"></script>
@stop
