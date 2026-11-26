@extends('adminlte::page')

@section('title', 'Housekeeping Performance')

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
                    @if (have_permission('user_view'))
                        <button id="download-pdf" class="btn btn-danger btn-md float-right"><i
                                class="fas fa-file-pdf"></i></button>
                    @endif
                </div>
                <br>

                <div class="card-body">
                    @include('housekeeping.site.housekeeping_performance.filter')
                    <hr>
                    <div class="row">
                        <div class="col-12 col-md-4">
                            <h5>Housekeeping Information</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <p class="mb-0">Nama</p>
                                    </div>
                                    <div class="col-sm-8">
                                        <p class="text-muted mb-0">{{ $housekeeping->name }}</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <p class="mb-0">Alamat Email</p>
                                    </div>
                                    <div class="col-sm-8">
                                        <p class="text-muted mb-0">{{ $housekeeping->email }}</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <p class="mb-0">No Handphone</p>
                                    </div>
                                    <div class="col-sm-8">
                                        <p class="text-muted mb-0">{{ $housekeeping->phone_number }}</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <p class="mb-0">Jabatan</p>
                                    </div>
                                    <div class="col-sm-8">
                                        <p class="text-muted mb-0">{{ $housekeeping->position }}</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <p class="mb-0">Site</p>
                                    </div>
                                    <div class="col-sm-8">
                                        <p class="text-muted mb-0">
                                            {{ $housekeeping->siteHousekeepings && $housekeeping->siteHousekeepings->count() > 0 ? implode(', ', $housekeeping->siteHousekeepings->pluck('site.name')->toArray()) : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <h5>Upkeep Schedule</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-0">Total Task</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0"><label id="schedule-total-task"></label></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-0">Finished Task</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0"><label id="schedule-finished-task"></label></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-0">On-Time Schedule Rate (%)</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0"><label id="schedule-ontime-rate"></label></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-0">Average Schedule Duration</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0"><label id="schedule-average-duration"></label></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <h5>Upkeep Complaint</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-0">Total Task</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0"><label id="complaint-total-task"></label></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-0">Finished Task</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0"><label id="complaint-finished-task"></label></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <input type="hidden" id="housekeeping_uuid" value="{{ $housekeeping->uuid }}">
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
    <script src="{{ asset('js/page/housekeeping/site/page-housekeeping-performance.js?v=1') }}"></script>
@stop
