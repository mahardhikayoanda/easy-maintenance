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
                <button class="add btn btn-primary btn-md float-right" data-toggle="modal" data-target="#modal-add"><i class="fas fa-plus"></i></button>
                <input type="hidden" value="{{ $handling_type_template->uuid }}" id="handling_type_template_uuid">
            </div>
            <br>
            <div class="card-body">
                <table id="datatable" class="table display" style="width:100%">

                    <thead>
                        <tr>
                            <th>Number</th>
                            <th></th>
                            <th>Pengecekan</th>
                            <th>Kategori</th>
                            <th>Sub Kategori</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($handling_type_template_item as $index => $value )
                        <tr>
                            <td width="5%" style="font-weight:900;background-color:#f3f3f3">{{ $value->row_index ?? $index+1 }}</td>
                            <td>{{ $value->uuid }}</td>
                            <td>{{ $value->maintenanceAssetHandlingType->name }}</td>
                            <td>{{ $value->maintenanceAssetHandlingType->assetCategory->name }}</td>
                            <td>{{ $value->maintenanceAssetHandlingType->assetSubCategory->name }}</td>
                            <td>
                                <?php
                                $action = [];
                                (have_permission('template_pengecekan_add_remove_item')) ? array_push($action, "<button value='".$value->maintenanceAssetHandlingType->uuid."' class='delete dropdown-item' >Delete</button>") : '';
                                ?>
                                {!! generate_action_button($action) !!}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-add" role="dialog" aria-labelledby="modal-add" aria-hidden="true">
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
                        <label>Kategori</label>
                        <select class="form-control form-select is-invalid" id="asset_category_uuid" name="asset_category_uuid" style="width:100%">
                            <option value="">--Choose--</option>
                            @foreach ($asset_category as $index => $row)
                            <option value="{{ $row->uuid }}">{{ $row->name }} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group">
                        <label>Sub Kategori</label>
                        <select class="form-control form-select is-invalid" id="asset_sub_category_uuid" name="asset_sub_category_uuid" style="width:100%">
                            <option value="">--Tida ada data--</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group">
                        <label>Pengecekan</label>
                        <select class="form-control form-select is-invalid" id="maintenance_asset_handling_type_uuid" name="maintenance_asset_handling_type_uuid" style="width:100%">
                            <option value="">--Tida ada data--</option>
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
<script src="{{ asset('js/page/page-handling-type-template-item.js') }}"></script>

@stop

