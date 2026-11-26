@extends('adminlte::page')

@section('title', 'Visitor')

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
                    @if (have_permission('security_visitor_download'))
                        <button id="download-visitor-report" class="btn btn-primary btn-md float-right bg-green">Visitor Report&nbsp;&nbsp;&nbsp;<i class="fas fa-file-excel"></i></button>
                    @endif
                    @if (have_permission('security_visitor_download'))
                        <button id="download-visitor-report-with-image" class="btn btn-primary btn-md float-right bg-green" style="margin-right: 10px">Visitor Report with Image&nbsp;&nbsp;&nbsp;<i class="fas fa-file-excel"></i></button>
                    @endif
                </div>
                <br>
                <div class="card-body">
                    @include('security.guest_book.visitor.filter')
                    <br>
                    <table id="datatable" class="table table-md table-hover dt-responsive nowrap" width="100%">
                        <thead>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/security/guest-book/visitor/page-visitor.js?v=1') }}"></script>
@stop
