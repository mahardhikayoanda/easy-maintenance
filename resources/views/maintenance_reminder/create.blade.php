@extends('adminlte::page')

@section('title', 'Create Maintenance Reminder')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{route('maintenance-reminder.store')}}" method="post" enctype="multipart/form-data">
                <div class="card-body">
                    @method('POST')
                    @csrf
                    @include('maintenance_reminder.form')
                </div>
                <div class="card-footer">
                     <button type="submit" class="btn btn-primary float-right" id="submit-data">Simpan</button>
                    <a href="{{route('maintenance-reminder')}}" class="btn btn-default float-right mr-1">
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
    const site_uuid = $('#site-uuid')
    const site_asset_uuid = $('#site-asset-uuid')
    const old_site_asset_uuid = $('#old-site-asset-uuid')

    if (old_site_asset_uuid.val() != '') {
        setTimeout(function () {
            site_uuid.trigger('change')
            setTimeout(function () {
                site_asset_uuid.val(old_site_asset_uuid.val()).trigger('change')
            },300)
        },200)
    }

    site_uuid.on('change', function (e) {
        e.preventDefault()
        let data = $select2ListData({
            html: site_asset_uuid,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData : {
                urlString: '/asset/get',
                queryData: {
                    site_uuid: this.value
                }
            }
        })
    });
</script>
@stop
