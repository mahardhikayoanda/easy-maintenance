@extends('adminlte::page')

@section('title', 'Housekeeping Attendance Report')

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
                    <button id="download-excel" class="btn btn-success btn-md float-right mx-1"><i
                            class="fas fa-file-excel"></i></button>
                </div>
                <div class="card-body">
                    @include('housekeeping.attendance.filter')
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


    <div class="modal fade modal-detail-attendance" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center" id="exampleModalLongTitle">Attendance Detail</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-center" id="schedule-detail"><b></b></h5>
                        </div>
                        <div class="col-12 col-lg-6">
                            <table class="table">
                                <tr>
                                    <td class="text-center">Check In</td>
                                </tr>
                                <tr>
                                    <td class="text-center"><img id="img-checkin" src="/img/no_picture.png" width="200">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center"><label id="checkin-time">-</label></td>
                                </tr>
                                <tr>
                                    <td class="text-center"><label id="checkin-detail">-</label></td>
                                </tr>
                                <tr>
                                    <td class="text-center"><label id="checkin-location">-</label></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-12 col-lg-6">
                            <table class="table">
                                <tr>
                                    <td class="text-center">Check Out</td>
                                </tr>
                                <tr>
                                    <td class="text-center"><img id="img-checkout" src="/img/no_picture.png" width="200">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center"><label id="checkout-time">-</label></td>
                                </tr>
                                <tr>
                                    <td class="text-center"><label id="checkout-detail">-</label></td>
                                </tr>
                                <tr>
                                    <td class="text-center"><label id="checkout-location">-</label></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/housekeeping/page-housekeeping-attendance.js?v=1.0') }}"></script>
@stop
