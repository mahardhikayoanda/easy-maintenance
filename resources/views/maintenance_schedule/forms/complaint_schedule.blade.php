<div class="row col-12 pr-0 @if (isset($maintenance_schedule) and $maintenance_schedule->maintenance_type_id == 1 or old('maintenance_type_id') == 1) display-none @endif" id="complaint-form">
    <div id="complaint-report" class="col-12 pr-0 @if (isset($maintenance_schedule) and $maintenance_schedule->maintenance_type_id == 1) display-none @endif">
        <!-- Complaints Table -->
        <div class="row mt-2">
            <div class="col-12 pr-0">
                <div class="d-flex justify-content-between">
                    <h5 class="text-primary">List Complaint</h5>
                    <button type="button" class="btn btn-outline-primary mb-3" data-toggle="modal"
                        data-target="#complaintModal">
                        <i class="fas fa-plus"></i> Tambah Complaint
                    </button>
                </div>
                <table class="table table-bordered table-striped" id="complaintsTable">
                    <thead>
                        <tr>
                            <th>Aset</th>
                            <th>Teknisi</th>
                            <th>Masalah</th>
                            <th>Informasi Lainnya</th>
                            <th>Images</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="complaintsTableBody">
                    </tbody>
                </table>
                <div id="noComplaintsMessage"
                    style="display: @if (isset($maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation)) none @else block @endif;">
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <p>No complaints added yet. Click "Add Complaint" to add your first complaint.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script src="{{ asset('js/page/page-maintenance-schedule-complaint.js') }}"></script>
    <script src="{{ asset('js/page/page-maintenance-schedule-complaint-modal.js') }}"></script>

    <!-- Pass initial data to JavaScript -->
    <input type="hidden" id="complaint-counter"
        value="{{ isset($maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation) ? '1' : '0' }}">

    @if (isset($maintenance_schedule) && $maintenance_schedule->maintenance_type_id == 2)
        <script>
            // Populate COMPLAINTS variable with existing maintenanceAsset data
            @if (isset($maintenance_schedule->maintenanceAsset) && count($maintenance_schedule->maintenanceAsset) > 0)
                COMPLAINTS = [
                    @foreach ($maintenance_schedule->maintenanceAsset as $index => $maintenance_asset)
                        @if (isset($maintenance_asset->maintenanceAssetComplaintInformation))
                            @php
                                $technicianUuids = [];
                                $technicianNames = [];

                                // Get technician UUIDs from technicianOnAssetMaintenance
                                foreach ($maintenance_asset->technicianOnAssetMaintenance as $tech) {
                                    if ($tech->technician) {
                                        $technicianUuids[] = $tech->technician->uuid;
                                        $technicianNames[] = $tech->technician->name;
                                    }
                                }

                                // Fallback to direct technician if no multiple assignments
                                if (empty($technicianUuids) && $maintenance_asset->technician) {
                                    $technicianUuids[] = $maintenance_asset->technician->uuid;
                                    $technicianNames[] = $maintenance_asset->technician->name;
                                }

                                // Get image data
                                $images = [];
                                if (isset($maintenance_asset->maintenanceAssetComplaintInformation->maintenanceAssetComplaintImage)) {
                                    foreach ($maintenance_asset->maintenanceAssetComplaintInformation->maintenanceAssetComplaintImage as $image) {
                                        $images[] = [
                                            'uuid' => $image->photo->uuid ?? '',
                                            'url' => $image->photo->url ?? '',
                                            'is_new' => false,
                                        ];
                                    }
                                }
                            @endphp {
                                id: {{ $index }},
                                uuid: '{{ $maintenance_asset->uuid }}',
                                asset: '{{ $maintenance_asset->siteAsset->uuid }}',
                                asset_name: '{{ $maintenance_asset->siteAsset->name }}',
                                technicians: {!! json_encode($technicianUuids) !!},
                                technician_names: {!! json_encode($technicianNames) !!},
                                problem_note: '{{ addslashes($maintenance_asset->maintenanceAssetComplaintInformation->problem_note ?? '') }}',
                                other_information: '{{ addslashes($maintenance_asset->maintenanceAssetComplaintInformation->other_information ?? '') }}',
                                images: {!! json_encode($images) !!},
                                image_count: {{ count($images) }},
                                is_from_database: true
                            }
                            {{ $loop->last ? '' : ',' }}
                        @endif
                    @endforeach
                ];
            @else
                COMPLAINTS = [];
            @endif
        </script>
    @endif
@endpush
