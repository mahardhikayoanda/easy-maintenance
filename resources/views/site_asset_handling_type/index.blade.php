@extends('adminlte::page')

@section('title', 'Daftar Penanganan Aset')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
                @if (have_permission('assign_jenis_pengecekan_aset_add_remove_jenis_pengecekan'))
                <button class="add btn btn-primary btn-md float-right" data-toggle="modal" data-target="#modal-add"><i class="fas fa-plus"></i></button>
                @endif
            </div>
            <br>
            <div class="card-body">
                <input type="hidden" id="asset_uuid" value="{{ $asset->uuid }}">
                <h4>{{ $asset->name }}<br><small>{{ $asset->assetCategory->name }} - {{ $asset->assetSubCategory->name }}</small></h4>

                @include('site_asset_handling_type.filter')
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

<!-- Modal -->
<div class="modal fade" id="modal-add" tabindex="-1" role="dialog" aria-labelledby="modal-add" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-12">
                    <div class="form-group">
                        <label>Pengecekan</label>
                        <select class="form-control form-select is-invalid" id="maintenance_asset_handling_type_uuid" name="maintenance_asset_handling_type_uuid" style="width:100%">
                            <option value="">--Choose--</option>
                            @foreach ($maintenance_asset_handling_type as $index => $row)
                                <option value="{{ $row->uuid }}">{{ $row->assetCategory->name }} | {{ $row->assetSubCategory->name }} | {{ $row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="assign-handling">Submit</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/page-site-asset-handling-type.js') }}"></script>
@stop
