{{-- <div class="row"> --}}
<div class="col-12 mb-2">
    <h6 class="text-primary">Pilih Area Location</h6>
</div>

<?php
$area_locations = isset($upkeep_schedule)
    ? $upkeep_schedule->upkeepScheduleAreas
        ->groupBy('area_location_id')
        ->map(function ($areas, $areaLocationId) {
            $firstArea = $areas->first();

            return [
                'area_location' => $firstArea->areaLocation,
                'area_technicians' => $areas
                    ->groupBy('area_id')
                    ->map(function ($areaGroup, $areaId) {
                        $firstAreaInGroup = $areaGroup->first();

                        return [
                            'uuid' => $firstAreaInGroup->uuid,
                            'area' => $firstAreaInGroup->area,
                            'area_location_uuid' => $firstAreaInGroup->areaLocation->uuid,
                            'technicians' => $areaGroup
                                ->flatMap(function ($upkeepArea) {
                                    return $upkeepArea->housekeepingOnAreaUpkeep->map(function ($housekeepingOnArea) {
                                        return $housekeepingOnArea->housekeeping;
                                    });
                                })
                                ->unique('id'),
                        ];
                    })
                    ->values(),
            ];
        })
        ->values()
    : [
        [
            'area_location' => [
                'uuid' => '',
                'name' => '',
            ],
            'area_technicians' => [
                [
                    'area' => [
                        'uuid' => '',
                        'name' => '',
                    ],
                    'technicians' => [],
                ],
            ],
        ],
    ];
?>

<div class="col-12" id="area_locations_container">
    @foreach ($area_locations as $areaIndex => $area)
        <div class="border rounded p-4 d-flex flex-column mb-4 area-location-item">
            <div class="d-flex justify-content-between mb-3">
                <h5 class="text-primary">Area Location {{ $areaIndex + 1 }}</h5>
                @if (!isset($upkeep_schedule))
                    <button class="btn btn-outline-danger remove-area-location" type="button">
                        <i class="fa fa-trash"></i> Hapus Area Location
                    </button>
                @endif
            </div>

            <div class="form-group">
                <label for="area_locations">Area Location <span class="text-danger">*</span></label>
                <select name="area_locations[{{ $areaIndex }}][area_location_uuid]"
                    class="form-control area-location-select" @disabled(isset($upkeep_schedule))>
                    <option value="">-- Pilih Area Location --</option>
                    @isset($area['area_location']['uuid'])
                        <option value="{{ $area['area_location']['uuid'] }}" selected>
                            {{ $area['area_location']['name'] }}</option>
                    @endisset
                </select>
            </div>

            <div id="area_technician_container_{{ $areaIndex }}" class="row area-technician-container">
                @foreach ($area['area_technicians'] as $techIndex => $tech)
                    <div class="col-12 mb-2 d-flex align-items-center area-technician-row">
                        @isset($tech['uuid'])
                            <input type="hidden"
                                name="area_locations[{{ $areaIndex }}][area_technicians][{{ $techIndex }}][uuid]"
                                value="{{ $tech['uuid'] }}">
                        @endisset

                        <div class="form-group w-100">
                            <label for="area_uuid">Area <span class="text-danger">*</span></label>
                            <select
                                name="area_locations[{{ $areaIndex }}][area_technicians][{{ $techIndex }}][area_uuid]"
                                class="form-control area-select" @disabled(isset($upkeep_schedule))>
                                <option value="">-- Pilih Area --</option>
                                @isset($tech['area']['uuid'])
                                    <option value="{{ $tech['area']['uuid'] }}" selected>
                                        {{ $tech['area']['name'] }}</option>
                                @endisset
                            </select>
                        </div>

                        @php
                            $filteredTechniciansByArea = [];
                            if (isset($technicians)) {
                                $filteredTechniciansByArea = $technicians->filter(function ($housekeeping) use ($tech) {
                                    return $housekeeping->areaLocationHousekeeping->count() > 0 &&
                                        in_array(
                                            $tech['area_location_uuid'],
                                            $housekeeping->areaLocationHousekeeping
                                                ->pluck('areaLocation.uuid')
                                                ->toArray(),
                                        );
                                });
                            }
                        @endphp

                        <div class="form-group w-100 ml-3">
                            <div class="d-flex justify-content-between">
                                <label for="technician_select">Housekeeping <span class="text-danger">*</span></label>
                                @if (!isset($upkeep_schedule))
                                    <a href="#"
                                        class="alert-link font-weight-light text-primary select-all-technician">Pilih
                                        semua Housekeeping</a>
                                @endif
                            </div>
                            <select
                                name="area_locations[{{ $areaIndex }}][area_technicians][{{ $techIndex }}][technicians[]]"
                                class="form-control technician-select" multiple="multiple">
                                <option value="">-- Pilih Housekeeping --</option>

                                @isset($upkeep_schedule)
                                    @foreach ($filteredTechniciansByArea as $housekeeping)
                                        <option value="{{ $housekeeping->uuid }}" @selected(in_array($housekeeping->uuid, $tech['technicians']->pluck('uuid')->toArray()))>
                                            {{ $housekeeping->name }}</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                        @if (!isset($upkeep_schedule))
                            <button class="btn btn-outline-danger ml-3 remove-area-technician" type="button"
                                style="margin-top: 16px;">
                                <i class="fa fa-trash"></i>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>

            @if (!isset($upkeep_schedule))
                <button class="btn btn-outline-primary add-area-technician ml-auto" type="button">
                    <i class="fa fa-plus"></i> Tambah Jadwal
                </button>
            @endif
        </div>
    @endforeach
</div>
{{-- </div> --}}

@if (!isset($upkeep_schedule))
    <button class="btn btn-outline-primary add-area-location ml-2" type="button">
        <i class="fa fa-plus"></i> Tambah Area Location
    </button>
@endif
