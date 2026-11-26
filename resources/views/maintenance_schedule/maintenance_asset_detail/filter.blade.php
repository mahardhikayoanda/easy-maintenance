<div class="row">

    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Asset</label>
            <select type="text" class="form-control group-filter" id="asset-filter" >
                <option value="">--Choose--</option>
                @foreach ($maintenance_schedule->maintenanceAsset as $index => $row)
                    <option value="{{ $row->uuid }}" @if (isset($maintenance_asset) and $maintenance_asset->uuid == $row->uuid) selected @endif>{{ $row->technician->name }} - {{ $row->siteAsset->name }} </option>
                @endforeach
            </select>
        </div>
    </div>

</div>
