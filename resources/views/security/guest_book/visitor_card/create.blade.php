@extends('adminlte::page')

@section('title', 'Create Visitor Card')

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
                <form action="{{ route('security.guest-book.visitor-card.store') }}" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        @method('POST')
                        @csrf
                        @include('security.guest_book.visitor_card.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                        <a href="{{ route('security.guest-book.visitor-card.index') }}" class="btn btn-default float-right mr-1">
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
    {{-- <script src="{{ asset('js/page/security/area/page-area-create.js?v=1') }}"></script> --}}
@stop
