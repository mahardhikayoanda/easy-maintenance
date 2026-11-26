<div class="modal fade" id="complaintModal" role="dialog" aria-labelledby="complaintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="complaintModalLabel">Complaint</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 col-lg-6">
                        <label>Aset</label>
                        <select type="text" class="form-control" name="complaint_asset" id="complaint-asset"
                            style="width: 100%;">
                            @if (isset($site_assets))
                                @foreach ($site_assets as $asset)
                                    <option value="{{ $asset->uuid }}">{{ $asset->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('complaint_asset')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="d-flex justify-content-between">
                            <label>Teknisi</label>
                            <a href="#" id="complaint-select-all-technician"
                                class="alert-link font-weight-light text-primary">
                                Pilih semua teknisi
                            </a>
                        </div>
                        <select type="text" class="form-control" id="complaint-technician" multiple="multiple"
                            name="complaint_technicians[]" style="width:100%">
                            @if (isset($technicians))
                                @foreach ($technicians as $technician)
                                    <option value="{{ $technician->uuid }}">{{ $technician->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('complaint_technician')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-12 col-lg-6 mt-4">
                        <label>Masalah</label>
                        <textarea type="text" class="form-control" name="problem_note" rows=5>{{ isset($maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation) ? $maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation->problem_note : old('problem_note') }}</textarea>
                        @error('problem_note')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-12 col-lg-6 mt-4">
                        <label>Informasi Lainnya</label>
                        <textarea type="text" class="form-control" name="other_information" rows=5>{{ isset($maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation) ? $maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation->other_information : old('other_information') }}</textarea>
                    </div>
                    <div class="col-12">
                        <br>
                    </div>

                    <div class="col-12">
                        <button id="add-complaint-image" class="float-right btn btn-outline-primary">Add Complaint
                            Image</button>
                    </div>
                    <div class="col-12">
                        <div class="row form-group" id="complaint_image_list">
                            @if (old('image_uuid'))
                                @foreach (old('image_uuid') as $index => $row)
                                    <div class="col-12 col-lg-3 mt-1">
                                        <div class="row form-group">
                                            <div class="col-12 col-lg-10">
                                                <input type="file" class="upload-image form-control" />
                                            </div>
                                            <div class="col-12 col-lg-2">
                                                <button
                                                    class="btn btn-danger btn-md float-right remove-complaint-image"><i
                                                        class="fas fa-trash"></i></button>
                                            </div>
                                        </div>
                                        <input type="hidden" name="image_uuid[]" value='{{ old("image_uuid.$index") }}'
                                            class="image-uuid" />
                                        <input type="hidden" name="url[]" class="image-url"
                                            value='{{ old("url.$index") }}' />
                                        <img class="preview-image" src='{{ old("url.$index") }}' alt="your image"
                                            width="100%" />
                                        <hr>
                                    </div>
                                @endforeach
                            @elseif(isset($maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation))
                                @foreach ($maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation->maintenanceAssetComplaintImage as $index => $row)
                                    <div class="col-12 col-lg-3 mt-1">
                                        <div class="row form-group">
                                            <div class="col-12 col-lg-10">
                                                <input type="file" class="upload-image form-control" />
                                            </div>
                                            <div class="col-12 col-lg-2">
                                                <button
                                                    class="btn btn-danger btn-md float-right remove-complaint-image"><i
                                                        class="fas fa-trash"></i></button>
                                            </div>
                                        </div>
                                        <input type="hidden" name="image_uuid[]" value='{{ $row->photo->uuid }}'
                                            class="image-uuid" />
                                        <input type="hidden" name="url[]" class="image-url"
                                            value='{{ $row->photo->url }}' />
                                        <img class="preview-image" src="{{ $row->photo->url }}" alt="your image"
                                            width="100%" />
                                        <hr>
                                    </div>
                                @endforeach
                            @endif

                        </div>
                        @error('photo')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveComplaintBtn">Tambah Complaint</button>
            </div>
        </div>
    </div>
</div>
