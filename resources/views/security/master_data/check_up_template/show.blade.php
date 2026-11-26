@extends('adminlte::page')

@section('title', 'Detail Template Pengecekan')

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
                    @if (have_permission('security_check_up_template_edit'))
                        <a href="{{ route('security.master-data.check-up-template.edit', $check_up_template->uuid) }}"
                            class="btn btn-warning btn-md float-right mr-1"><i class="fas fa-edit"></i></a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h4>Informasi Template</h4>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Nama Template</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $check_up_template->name }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Kode</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $check_up_template->code }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Deskripsi</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $check_up_template->description ?? '-' }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Status</p>
                                </div>
                                <div class="col-sm-9">
                                    @if ($check_up_template->status == 'active')
                                        <span class="badge badge-primary">Active</span>
                                    @else
                                        <span class="badge badge-secondary">Inactive</span>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Item Pengecekan</p>
                                </div>
                                <div class="col-sm-9">
                                    @if ($check_up_template->checkUpTemplateItems->count() > 0)
                                        @foreach ($check_up_template->checkUpTemplateItems as $item)
                                            <span class="badge badge-light border">{{ $item->checkUpItem->title }}</span>
                                        @endforeach
                                    @else
                                        <p class="text-muted mb-0">Tidak ada item pengecekan</p>
                                    @endif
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
    <script src="{{ asset('js/page/security/master-data/check-up-template/page-check-up-template-show.js?v=1') }}"></script>
@stop
