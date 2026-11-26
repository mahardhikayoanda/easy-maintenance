@extends('adminlte::page')

@section('title', 'Edit Security Area Location')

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
                <form action="{{ route('security.master-data.area-location.update', [$area_location->uuid]) }}" method="POST"
                    enctype="multipart/form-data">
                    <div class='card-body'>
                        @method('PUT')
                        @csrf
                        @include('security.area_location.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                        <a href="{{ route('security.master-data.area-location.index') }}"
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
@stop
