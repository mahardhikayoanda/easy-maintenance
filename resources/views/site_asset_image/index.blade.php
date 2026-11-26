@extends('adminlte::page')

@section('title', 'Gambar Aset')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
                @if (have_permission('gambar_aset_add'))
                <button class="add btn btn-primary btn-md float-right" data-toggle="modal" data-target="#modal-add"><i class="fas fa-plus"></i></button>
                @endif
            </div>
            <br>
            <div class="card-body">
                <input type="hidden" id="asset_uuid" value="{{ $asset->uuid }}">
                <h4>Image {{ $asset->name }}<br><small>{{ $asset->assetCategory->name }} - {{ $asset->assetSubCategory->name }}</small></h4>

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
                        <br>
                        <label id="loading-upload" class="d-none"><i class="fas fa-circle-notch fa-spin"></i> Uploading...</label>
                        <input type="file" class="form-control" id="upload-image">
                        <img id="preview-image" src="{{ asset('img/no_picture.png') }}" alt="your image" width="100%" />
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
    <script src="{{ asset('js/page/page-site-asset-image.js') }}"></script>
@stop
