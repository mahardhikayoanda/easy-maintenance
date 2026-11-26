@extends('adminlte::page')

@section('title', 'Tambah Item Pengecekan')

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
                <form action="{{ route('housekeeping.master-data.check-up-item.store') }}" method="POST"
                    enctype="multipart/form-data" id="item-checking-form">
                    <div class='card-body'>
                        @csrf
                        @include('housekeeping.master_data.check_up_item.form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                        <a href="{{ route('housekeeping.master-data.check-up-item.index') }}"
                            class="btn btn-default float-right mr-1">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/housekeeping/master-data/check-up-item/page-check-up-item-create.js?v=1') }}"></script>
@stop
