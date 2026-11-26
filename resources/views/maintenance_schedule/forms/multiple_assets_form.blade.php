<div id="multiple-assets-container" class="col-12 pr-0 row">
    <?php
    if (isset($maintenance_schedule)) {
        $maintenance_assets = $maintenance_schedule->maintenanceAsset->map(function ($item) {
            return [
                'site_asset_uuid' => $item->siteAsset->uuid,
                'site_asset_name' => $item->siteAsset->name,
                'technicians' => isset($item->technicianOnAssetMaintenance)
                    ? $item->technicianOnAssetMaintenance
                        ->map(function ($item) {
                            return $item->technician->uuid;
                        })
                        ->toArray()
                    : [],
            ];
        });
    } else {
        $maintenance_assets = [
            [
                'site_asset_uuid' => $site_asset_uuid ?? '',
                'site_asset_name' => '',
                'technicians' => [],
            ],
        ];
    }
    ?>

    {{-- <div class="d-flex col-12 justify-content-between mt-2 pr-0"> --}}
    <h5 class="text-primary col-12 mt-2">List Aset</h5>
    {{-- </div> --}}
    <div class="col-12 d-flex flex-column pr-0" id="schedule-assets-container">
        @foreach ($maintenance_assets as $index => $maintenance_asset)
            <div class="d-flex align-items-start schedule-asset-item" id="schedule-asset-0" data-index="0">
                <div class="form-group w-100">
                    <label>Aset</label>
                    <select type="text" class="form-control schedule-site-asset-input"
                        id="schedule-site-asset-uuid-{{ $index }}"
                        name="site_assets[{{ $index }}][site_asset_uuid]" style="width:100%"
                        @if (isset($maintenance_schedule)) disabled @endif>
                        @if (isset($maintenance_asset['site_asset_uuid']))
                            <option value="{{ $maintenance_asset['site_asset_uuid'] }}" selected>
                                {{ $maintenance_asset['site_asset_name'] }}</option>
                        @endif
                        @if (isset($site_asset))
                            <option value="{{ $site_asset['uuid'] }}" selected>
                                {{ $site_asset['name'] }}</option>
                        @endif
                    </select>
                    @if (isset($maintenance_schedule))
                        <input type="hidden" name="site_assets[{{ $index }}][site_asset_uuid]"
                            value="{{ $maintenance_asset['site_asset_uuid'] }}">
                    @endif
                </div>

                <?php
                if (isset($maintenance_schedule)) {
                    $in_charge_technician = $maintenance_asset['technicians'];
                }
                $technician_input_name = isset($maintenance_schedule) ? 'site_assets[' . $index . '][technician]' : 'site_assets[' . $index . '][technicians[]]';
                ?>

                <div class="form-group w-100 ml-3 pr-0">
                    <div class="d-flex justify-content-between">
                        <label>Teknisi</label>
                        @if (!isset($maintenance_schedule))
                            <a href="#" id="select-all-technician-{{ $index }}"
                                class="alert-link font-weight-light text-primary select-all-technician">
                                Pilih semua teknisi
                            </a>
                        @endif
                    </div>

                    @if (isset($maintenance_schedule))
                        <select type="text" class="form-control schedule-technician-input"
                            id="schedule-technician-{{ $index }}" name="{{ $technician_input_name }}"
                            style="width:100%" multiple="multiple">
                            <option value="">--Pilih Teknisi--</option>
                            @foreach ($technician as $tech)
                                <option value="{{ $tech->uuid }}" @if (in_array($tech->uuid, $in_charge_technician)) selected @endif>
                                    {{ $tech->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <select type="text" class="form-control schedule-technician-input"
                            id="schedule-technician-{{ $index }}" name="{{ $technician_input_name }}"
                            style="width:100%" multiple="multiple">
                        </select>
                    @endif
                </div>

                @if (!isset($maintenance_schedule))
                    <button class="btn btn-outline-danger ml-3 schedule-asset-trash" style="margin-top: 32px;"
                        data-index="{{ $index }}" type="button" disabled>
                        <i class="fa fa-trash"></i>
                    </button>
                @endif
            </div>
        @endforeach
    </div>

    @if (!isset($maintenance_schedule))
        <div class="col-12">
            <button class="btn btn-outline-primary" id="add-schedule-asset" type="button">
                <i class="fa fa-plus mr-1"></i>
                Tambah Aset
            </button>
        </div>
    @endif
</div>
