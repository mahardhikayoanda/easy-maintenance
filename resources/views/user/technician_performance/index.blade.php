@extends('adminlte::page')

@section('title', 'Technician Performance')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
                {{-- @if (have_permission('user_create'))
                <a href="{{ route('user.create') }}" class="btn btn-primary btn-md float-right"><i
                        class="fas fa-plus"></i></a>
                @endif --}}
                <button id="download-pdf" class="btn btn-danger btn-md float-right mx-1"><i class="fas fa-file-pdf"></i></button>
            </div>
            <br>

            <div class="card-body">
                @include('user.technician_performance.filter')
                <hr>
                <div class="row">
                    <div class="col-12 col-md-4">
                        <h5>Technician Information</h5>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Nama</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{  $technician->name }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Alamat Email</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{   $technician->email  }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">No Handphone</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{   $technician->phone_number  }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Jabatan</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{   $technician->position  }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Site</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{ implode(', ',$technician->technicianSite->pluck('name')->toArray()) }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Asset Category</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{ implode(', ',$technician->assetCategory->pluck('name')->toArray()) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <h5>Maintenance Terjadwal</h5>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Baru</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="schedule-new"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Berjalan</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="schedule-ongoing"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Approval</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="schedule-approval"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Tunda</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="schedule-pending"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Selesai</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="schedule-done"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Total</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="schedule-total"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Total Lama Pengerjaan</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="schedule-total-lama-pengerjaan"></label></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <h5>Maintenance Complaint</h5>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Baru</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="complaint-new"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Berjalan</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="complaint-ongoing"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Approval</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="complaint-approval"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Tunda</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="complaint-pending"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Selesai</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="complaint-done"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Total</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="complaint-total"></label></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Total Lama Pengerjaan</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0"><label id="complaint-total-lama-pengerjaan"></label></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <input type="hidden" id="technician_uuid" value="{{ $technician->uuid }}">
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
<script src="{{ asset('js/page/page-user-technician-performance.js?v=1') }}"></script>
@stop
