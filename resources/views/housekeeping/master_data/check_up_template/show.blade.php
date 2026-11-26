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
                    <div class="float-right">
                        <a href="{{ route('housekeeping.master-data.check-up-template.edit', $check_up_template->uuid) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('housekeeping.master-data.check-up-template.index') }}"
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
                                    <th width="30%">Nama Template</th>
                                    <td>{{ $check_up_template->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kode</th>
                                    <td>{{ $check_up_template->code }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>{{ $check_up_template->status }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $check_up_template->description ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-12 col-lg-6">
                            <h5>Item Pengecekan</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Kode</th>
                                            <th>Judul</th>
                                            <th>Kondisi</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($check_up_template->checkUpTemplateItems as $item)
                                            <tr>
                                                <td>{{ $item->checkUpItem->code }}</td>
                                                <td>{{ $item->checkUpItem->title }}</td>
                                                <td>
                                                    {{ $item->checkUpItem->checkUpItemConditions->pluck('condition')->join(', ') }}
                                                </td>
                                                <td>{{ $item->checkUpItem->description ?? '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Tidak ada item</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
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
    <script src="{{ asset('js/page/housekeeping/master-data/check-up-template/page-check-up-template-show.js?v=1') }}">
    </script>
@stop
