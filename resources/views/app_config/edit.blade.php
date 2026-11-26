@extends('adminlte::page')

@section('title', 'App Configuration Information')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{route('app-configuration-information.update',[$app_config->uuid])}}" method="POST" enctype="multipart/form-data">
                <div class='card-body'>
                    @method('PUT')
                    @csrf
                    @include('app_config.form')
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                    <a href="{{route('app-configuration-information')}}" class="btn btn-default float-right mr-1">
                        Batal
                    </a>
                </div>
            </form>
        </div>
        </>
    </div>
    @stop

    @section('css')
    @stop

    @section('js')
    <script src="https://cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>


    @if ($app_config->editor_type == 2)
    <script>
        CKEDITOR.replace( 'value' );
    </script>
    @endif
    @stop
