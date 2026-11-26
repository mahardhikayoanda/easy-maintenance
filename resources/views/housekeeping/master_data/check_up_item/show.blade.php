@extends('adminlte::page')

@section('title', 'Detail Item Pengecekan')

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
                    <div class="float-right">
                        <a href="{{ route('housekeeping.master-data.check-up-item.edit', ':uuid') }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('housekeeping.master-data.check-up-item.index') }}"
                            class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <table class="table table-bordered table-striped">
                                <tr>
                                    <th width="30%">Site</th>
                                    <td id="site-name">-</td>
                                </tr>
                                <tr>
                                    <th>Asset</th>
                                    <td id="asset-name">-</td>
                                </tr>
                                <tr>
                                    <th>Nama Pemeriksa</th>
                                    <td id="checker-name">-</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pengecekan</th>
                                    <td id="checking-date">-</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge" id="status-badge">-</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Prioritas</th>
                                    <td>
                                        <span class="badge" id="priority-badge">-</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-12 col-lg-6">
                            <h5>Item yang Diperiksa</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div id="items-to-check">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Temuan</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div id="findings">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Rekomendasi</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div id="recommendations">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Catatan Tambahan</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div id="notes">-</div>
                                </div>
                            </div>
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
    <script src="{{ asset('js/page/housekeeping/master-data/check-up-item/page-check-up-item-show.js?v=1') }}"></script>
@stop
