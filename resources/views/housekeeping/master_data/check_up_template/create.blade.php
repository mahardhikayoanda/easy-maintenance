@extends('adminlte::page')

@section('title', 'Tambah Template Pengecekan')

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
                <form action="{{ route('housekeeping.master-data.check-up-template.store') }}" method="POST"
                    enctype="multipart/form-data" id="template-form">
                    <div class='card-body'>
                        @csrf
                        @include('housekeeping.master_data.check_up_template.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-template">Simpan</button>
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
    <script src="{{ asset('js/page/housekeeping/master-data/check-up-template/page-check-up-template-create.js?v=1') }}">
    </script>
@stop
