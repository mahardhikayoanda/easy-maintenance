@extends('adminlte::page')

@section('title', 'Edit Template Pengecekan')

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
                </div>
                <form action="{{ route('housekeeping.master-data.check-up-template.update', $check_up_template->uuid) }}"
                    method="POST" enctype="multipart/form-data" id="template-form">
                    <input type="hidden" name="version" value="{{ $check_up_template->version }}">
                    <input type="hidden" name="check_up_template_uuid" value="{{ $check_up_template->uuid }}">
                    <div class='card-body'>
                        @csrf
                        @method('PUT')
                        @include('housekeeping.master_data.check_up_template.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-template">Update</button>
                        <a href="{{ route('housekeeping.master-data.check-up-template.index') }}"
                            class="btn btn-default float-right mr-1">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('housekeeping.master_data.check_up_template.forms.check_up_items_template_form_modal')

@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/housekeeping/master-data/check-up-template/page-check-up-template-edit.js?v=1') }}">
    </script>
@stop
