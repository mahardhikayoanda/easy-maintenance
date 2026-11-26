@extends('adminlte::page')

@section('title', 'Edit User')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{route('user.update',[$user->uuid])}}" method="POST" enctype="multipart/form-data" autocomplete="off">
                <div class='card-body'>
                    @method('PUT')
                    @csrf
                    @include('user.form')
                </div>
                <div class="card-footer">
                     <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                    <a href="{{route('user')}}" class="btn btn-default float-right mr-1">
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
    <script src="{{ asset('js/page/page-user-edit.js') }}"></script>
    @stop
