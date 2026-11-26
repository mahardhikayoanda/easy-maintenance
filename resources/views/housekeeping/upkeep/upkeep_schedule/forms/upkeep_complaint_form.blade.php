<div class="col-12 mb-2">
    <h6 class="text-primary">Pilih Area Location</h6>
</div>

@php
    if (isset($upkeep_schedule)) {
        $area_locations = $upkeep_schedule->upkeepScheduleAreas->map(function ($area) {
            return [
                'area_location' => $area->areaLocation,
                'complaint_information' => $area->upkeepScheduleAreaComplaintInformation->map(function (
                    $complaintInformation,
                ) {
                    return [
                        'area' => $complaintInformation->upkeepScheduleArea->area,
                        'problem_note' => $complaintInformation->problem_note,
                        'other_information' => $complaintInformation->other_information,
                        'photo' => $complaintInformation->upkeepScheduleAreaComplaintImages,
                    ];
                }),
                'housekeepings' => $area->housekeepingOnAreaUpkeep->map(function ($housekeepingOnArea) {
                    return $housekeepingOnArea->housekeeping;
                }),
            ];
        });
    } else {
        $area_locations = [
            [
                'area_location' => [
                    'uuid' => '',
                    'name' => '',
                ],
                'complaint_information' => [
                    [
                        'problem_note' => '',
                        'other_information' => '',
                        'photo' => null,
                    ],
                ],
                'housekeepings' => [],
            ],
        ];
    }
@endphp
<div class="col-12" id="compaint_area_locations_container">
    @foreach ($area_locations as $area_index => $area)
        <div class="border rounded p-4 d-flex flex-column mb-4 area-location-item">
            <div class="d-flex justify-content-between mb-3">
                <h5 class="text-primary area-location-title">Area Location 1</h5>
                @if (!isset($upkeep_schedule))
                    <button class="btn btn-outline-danger remove-complaint-area-location" type="button">
                        <i class="fa fa-trash"></i> Hapus Area Location
                    </button>
                @endif
            </div>

            <div class="form-group mb-0">

                <label for="complaint_number">Area Location <span class="text-danger">*</span></label>
                <select name="complaint_area_locations[{{ $area_index }}][uuid]"
                    id="complaint_area_location_uuid_{{ $area_index }}"
                    class="form-control complaint-area-location-select" style="width: 100%;"
                    @disabled(isset($upkeep_schedule))>
                    <option value="">-- Pilih Area Location --</option>

                    @isset($area['area_location']['uuid'])
                        <option value="{{ $area['area_location']['uuid'] }}" selected>
                            {{ $area['area_location']['name'] }}</option>
                    @endisset
                </select>
            </div>

            <div id="complaint_area_housekeepings_container_{{ $area_index }}"
                class="complaint_area_housekeepings_container d-flex flex-column" data-area-index="1">

                @foreach ($area['complaint_information'] as $complaint_index => $complaint)
                    <div class="complaint-area-housekeeping-row">
                        <hr class="w-100">

                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="text-primary area-title">Area {{ $area_index + 1 }}</h5>
                            @if (!isset($upkeep_schedule))
                                <button class="btn btn-outline-danger remove-complaint-area-housekeeping ml-auto"
                                    type="button">
                                    <i class="fa fa-trash"></i> Hapus Area
                                </button>
                            @endif
                        </div>

                        <div class="d-flex">
                            <div class="form-group w-100 mr-3">
                                <label for="complaint_number">Area <span class="text-danger">*</span></label>
                                <select
                                    name="complaint_area_locations[{{ $area_index }}][area_housekeeping][{{ $complaint_index }}][area_uuid]"
                                    id="complaint_area_uuid_{{ $area_index }}_{{ $complaint_index }}"
                                    class="form-control w-100 complaint-area-select" style="width: 100%;"
                                    @disabled(isset($upkeep_schedule))>
                                    <option value="">-- Pilih Area --</option>

                                    @isset($complaint['area']['uuid'])
                                        <option value="{{ $complaint['area']['uuid'] }}" selected>
                                            {{ $complaint['area']['name'] }}</option>
                                    @endisset
                                </select>
                            </div>
                            <div class="form-group w-100">
                                <label for="complaint_number">Housekeeping <span class="text-danger">*</span></label>
                                <select
                                    name="complaint_area_locations[{{ $area_index }}][area_housekeeping][{{ $complaint_index }}][housekeepings[]]"
                                    id="complaint_housekeeping_uuid_{{ $area_index }}_{{ $complaint_index }}"
                                    class="form-control w-100 complaint-housekeeping-select" style="width: 100%;"
                                    multiple="multiple">
                                    <option value="">-- Pilih Housekeeping --</option>

                                    @if (isset($area['housekeepings']))
                                        @foreach ($area['housekeepings'] as $housekeeping)
                                            <option value="{{ $housekeeping->uuid ?? ($housekeeping['uuid'] ?? '') }}"
                                                selected>
                                                {{ $housekeeping->name ?? ($housekeeping['name'] ?? '') }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="d-flex">
                            <div class="form-group w-100 mr-3">
                                <label for="problem_detail">Masalah <span class="text-danger">*</span></label>
                                <textarea
                                    name="complaint_area_locations[{{ $area_index }}][area_housekeeping][{{ $complaint_index }}][problem_note]"
                                    id="problem_detail_{{ $area_index }}_{{ $complaint_index }}" class="form-control" rows="2">{{ $complaint['problem_note'] ?? '' }}</textarea>
                            </div>

                            <div class="form-group w-100 ">
                                <label for="other_information">Informasi Lainnya</label>
                                <textarea
                                    name="complaint_area_locations[{{ $area_index }}][area_housekeeping][{{ $complaint_index }}][other_information]"
                                    id="other_information_{{ $area_index }}_{{ $complaint_index }}" class="form-control" rows="2">{{ $complaint['other_information'] ?? '' }}</textarea>
                            </div>
                        </div>

                        @php
                            $default_images = [];
                            if (isset($complaint['photo']) && $complaint['photo']->count() > 0) {
                                $default_images = $complaint['photo']->map(function ($img) {
                                    return [
                                        'uuid' => $img->photo->uuid ?? '',
                                        'url' => $img->photo->url ?? '',
                                        'name' => $img->photo->name ?? '',
                                    ];
                                });
                            }
                        @endphp

                        <div class="form-group w-100">
                            <label class="form-label">Foto Complaint</label>
                            <div class="dropzone complaint-dropzone"
                                id="complaint-dropzone_{{ $area_index }}_{{ $complaint_index }}"
                                @if (isset($default_images) && count($default_images) > 0) data-default-images="{{ json_encode($default_images) }}" @endif>
                                <div class="dz-message">Drop files here to upload</div>
                                <div class="dz-preview dz-file-preview"></div>
                            </div>

                            <input type="hidden" class="complaint-images-input"
                                name="complaint_area_locations[{{ $area_index }}][area_housekeeping][{{ $complaint_index }}][photo]"
                                value='{{ isset($complaint['photo']) && is_object($complaint['photo']) && $complaint['photo']->count() > 0 ? join(',', $complaint['photo']->pluck('uuid')->toArray()) : '' }}'>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (!isset($upkeep_schedule))
                <button class="btn btn-outline-primary add-complaint-area-housekeeping mt-2 ml-auto" type="button"
                    data-area-index="{{ $area_index }}">
                    <i class="fa fa-plus"></i> Tambah Area
                </button>
            @endif
        </div>
    @endforeach
</div>

@if (!isset($upkeep_schedule))
    <button class="btn btn-outline-primary add-complaint-area-location mr-auto ml-2" type="button">
        <i class="fa fa-plus"></i> Tambah Area Location
    </button>
@endif

<div class="col-12">
    <hr>
</div>

<div class="col-12">
    <div class="form-group mb-3">
        <label for="complaint_number">Date & Time <span class="text-danger">*</span></label>
        <input type="text" class="form-control flatpickr-datetime @error('datetime') is-invalid @enderror"
            id="datetime" name="datetime" value="{{ $upkeep_schedule->datetime ?? now()->format('U') }}">
        @error('datetime')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>


@push('js')
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-schedule/page-upkeep-complaint-area-location.js?v=1') }}">
    </script>
@endpush
