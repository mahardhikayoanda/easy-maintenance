@extends('adminlte::page')

@section('title', 'Edit Aset')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{route('asset.update',[$asset->uuid])}}" method="POST" enctype="multipart/form-data">
                <div class='card-body'>
                    @method('PUT')
                    @csrf
                    @include('asset.form')
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                    <a href="{{route('asset')}}" class="btn btn-default float-right mr-1">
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
    <script src="{{ asset('js/page/page-asset-edit.js?v=1') }}"></script>
    @stop
