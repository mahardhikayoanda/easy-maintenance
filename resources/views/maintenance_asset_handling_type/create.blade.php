@extends('adminlte::page')

@section('title', 'Create Penangan Aset')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{route('maintenance-asset-handling-type.store')}}" method="post" enctype="multipart/form-data">
                <div class="card-body">
                    @method('POST')
                    @csrf
                    @include('maintenance_asset_handling_type.form')
                </div>
                <div class="card-footer">
                     <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                    <a href="{{route('maintenance-asset-handling-type')}}" class="btn btn-default float-right mr-1">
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
    <script>
        const asset_category_uuid = $('#asset-category-uuid')
        const asset_sub_category_uuid = $('#asset-sub-category-uuid')
        asset_category_uuid.on('change', function (e) {
            e.preventDefault()
            let data = $select2ListData({
                html: asset_sub_category_uuid,
                rowDataFormat: function (dt) {
                    return {
                        id: dt.uuid,
                        text: dt.name
                    }
                },
                fetchData : {
                    urlString: '/asset-sub-category/get',
                    queryData: {
                        asset_category_uuid: this.value
                    }
                }
            })
        });
    </script>
@stop
