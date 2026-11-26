@extends('adminlte::page')

@section('title', 'Edit Sub Kategori Aset')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{route('asset-sub-category.update',[$asset_sub_category->uuid])}}" method="POST" enctype="multipart/form-data">
                <div class='card-body'>
                    @method('PUT')
                    @csrf
                    @include('asset_sub_category.form')
                </div>
                <div class="card-footer">
                     <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                    <a href="{{route('asset-sub-category')}}" class="btn btn-default float-right mr-1">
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
    @stop
