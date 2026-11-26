@extends('adminlte::page')

@section('title', 'List Security')

@section('content_header')
@stop

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header'>
                    <input type="hidden" value="{{ $area_uuid }}" id="area-uuid">
                    @if ($breadcrumb)
                        {!! $breadcrumb !!}
                        @if (have_permission('area_security_view'))
                            <button class="add btn btn-primary btn-md float-right" data-toggle="modal" data-target="#modal-add"><i class="fas fa-plus"></i></button>
                        @endif
                    @endif
                </div>
                <br>
                <div class="card-body">
                    {{-- @include('security.area.filter') --}}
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
                <h5 class="modal-title" id="exampleModalLabel">Add Security</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-12">
                    <div class="form-group">
                        <label>Security</label>
                        <select class="form-control form-select is-invalid select-in-modal" id="security-uuid" name="security_uuid" style="width:100%">
                            @if (isset($securities)) {!! each_option($securities, 'name', null) !!} @endif
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="assign-security">Submit</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/security/area/list-security/page-area-security.js?v=1') }}"></script>
@stop