@extends('adminlte::page')

@section('title', 'Site Manager')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
                @if (have_permission('housekeeping_site_manager_add_remove_housekeeping_site_manager'))
                <button class="add btn btn-primary btn-md float-right" data-toggle="modal" data-target="#modal-add"><i class="fas fa-plus"></i></button>
                @endif
            </div>
            <br>
            <div class="card-body">
                @include('housekeeping.site.site_manager.filter')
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
                        <label>Manager</label>
                        <select class="form-control form-select is-invalid select-in-modal" id="manager_uuid" name="manager_uuid" style="width:100%">
                            @if (isset($manager)) {!! each_option($manager, 'name', null) !!} @endif
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Site</label>
                        <select class="form-control form-select select-in-modal" id="site_uuid" name="site_uuid" style="width:100%">
                            @if (isset($site)) {!! each_option($site, 'name', null) !!} @endif
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="assign-manager">Submit</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/housekeeping/site/page-site-manager.js?v=1') }}"></script>
@stop
