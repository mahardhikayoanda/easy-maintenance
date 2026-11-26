@extends('adminlte::page')

@section('title', 'Visitor Detail')

@section('content_header')
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header'>
                    @if ($breadcrumb) {!! $breadcrumb !!} @endif
                </div>
                <div class="card-body">
                    <h5>Visitor Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table" style="table-layout: fixed">
                                <tr>
                                    <th style="width: 30%">Guest Name</th>
                                    <td class="text-break">{{ $visitor->guest_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td class="text-break">{{ $visitor->phone_number ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Company</th>
                                    <td class="text-break">{{ $visitor->company ?? '-' }}</td>
                                </tr>
                                
                                <tr>
                                    <th>Guest Identity</th>
                                    <td>
                                        @if ($visitor->guestIdentityCard && $visitor->guestIdentityCard->url)
                                            <a href="{{ asset($visitor->guestIdentityCard->url) }}" target="_blank">
                                                <img src="{{ asset($visitor->guestIdentityCard->url) }}" alt="Guest Identity" class="img-thumbnail" style="width: 30%; height: 30%">
                                            </a>
                                        @else
                                            No Photo
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table" style="table-layout: fixed">
                                <tr>
                                    <th style="width: 30%">Visit Date</th>
                                    <td class="text-break">{{ $visitor->visit_date ? \Carbon\Carbon::parse($visitor->visit_date)->format('d F Y') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Site</th>
                                    <td class="text-break">{{ $visitor->visitorCard->site->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Visitor Card</th>
                                    <td class="text-break">{{ $visitor->visitorCard->card_number ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Meeting With</th>
                                    <td class="text-break">{{ $visitor->meeting_with ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Appointment</th>
                                    <td class="text-break">{{ $visitor->appointment == true ? "Sudah Janji" : "Belum Janji"}}</td>
                                </tr>
                                <tr>
                                    <th>Purpose</th>
                                    <td class="text-break">{{ $visitor->purpose ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td class="text-break">
                                        @if($visitor->status == 'check_in')
                                            <span class="badge badge-success">Check In</span>
                                        @elseif($visitor->status == 'check_out')
                                            <span class="badge badge-danger">Check Out</span>
                                        @else
                                            {{ $visitor->status ?? '-' }}
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Check-In Details</h5>
                            <table class="table table-bordered table-sm" style="table-layout: fixed">
                                <tr>
                                    <th style="width: 30%;">Check-In Time</th>
                                    <td class="text-break">{{ $visitor->check_in_at ? \Carbon\Carbon::createFromTimestamp($visitor->check_in_at + ($visitor->timezone * 3600))->format('d F Y - H:i:s') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Check-In By</th>
                                    <td class="text-break">{{ $visitor->checkInBy->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Photo In</th>
                                    <td>
                                        @if ($visitor->photoIn && $visitor->photoIn->url)
                                            <a href="{{ asset($visitor->photoIn->url) }}" target="_blank">
                                                <img src="{{ asset($visitor->photoIn->url) }}" alt="Photo In" class="img-fluid img-thumbnail" style="width: 30%; height: 30%">
                                            </a>
                                        @else
                                            No Photo
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Check-Out Details</h5>
                            <table class="table table-bordered table-sm" style="table-layout: fixed">
                                <tr>
                                    <th style="width: 30%;">Check-Out Time</th>
                                    <td class="text-break">{{ $visitor->check_out_at ? \Carbon\Carbon::createFromTimestamp($visitor->check_out_at + ($visitor->timezone * 3600))->format('d F Y - H:i:s') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Check-Out By</th>
                                    <td class="text-break">{{ $visitor->checkOutBy->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Photo Out</th>
                                    <td>
                                        @if ($visitor->photoOut && $visitor->photoOut->url)
                                            <a href="{{ asset($visitor->photoOut->url) }}" target="_blank">
                                                <img src="{{ asset($visitor->photoOut->url) }}" alt="Photo Out" class="img-fluid img-thumbnail" style="width: 30%; height: 30%">
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @if (isset($visitor->notes))
                                    <tr>
                                        <th>Notes</th>
                                        <td>{{ $visitor->notes }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
@stop
