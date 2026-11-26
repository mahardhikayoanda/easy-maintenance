@extends('adminlte::page')

@section('title', 'Create Complaint')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{route('complaint.store')}}" method="post" enctype="multipart/form-data" autocomplete="off">
                <div class="card-body">
                    @method('POST')
                    @csrf
                    @include('complaint.form')
                </div>
                <div class="card-footer">
                     <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                    <a href="{{route('complaint')}}" class="btn btn-default float-right mr-1">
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
<script src="{{ asset('js/page/page-complaint-create.js') }}"></script>
@stop
