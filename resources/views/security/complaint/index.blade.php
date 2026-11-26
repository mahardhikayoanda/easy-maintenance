@extends('adminlte::page')

@section('title', 'Security Complaint')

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
                    @if (have_permission('security_complaint_create'))
                        <a href="{{ route('security.complaint.create') }}" class="btn btn-primary btn-md float-right"><i
                                class="fas fa-plus"></i></a>
                    @endif
                </div>
                <br>
                <div class="card-body">
                    @include('security.complaint.filter')
                    <br>
                    <table id="datatable" class="table table-md table-hover dt-responsive nowrap" width="100%">
                        <thead>
                            <tr>
                                {{-- <th>Complaint Date</th>
                                <th>Complaint Number</th>
                                <th>Area</th>
                                <th>Applicant Info</th>
                                <th>Problem Detail</th>
                                <th>Status</th>
                                <th>Action</th> --}}
                            </tr>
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
    <script src="{{ asset('js/page/security/complaint/page-security-complaint.js?v=1') }}"></script>
@stop
