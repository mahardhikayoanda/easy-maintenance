@extends('adminlte::page')

@section('title', 'Edit Housekeeping Area')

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
                <form action="{{ route('housekeeping.master-data.area.update', [$area->uuid]) }}" method="POST"
                    enctype="multipart/form-data">
                    <div class='card-body'>
                        @method('PUT')
                        @csrf
                        @include('housekeeping.area.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                        <a href="{{ route('housekeeping.master-data.area.index') }}"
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
    <script src="{{ asset('js/page/housekeeping/area/page-area-edit.js?v=1') }}"></script>
@stop
