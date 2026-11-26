// Disable Dropzone auto-discovery ASAP (before DOM ready), to avoid implicit init without URL
if (window.Dropzone) { try { Dropzone.autoDiscover = false; } catch (e) {} }

$(function () {
    'use strict';
    
    // Ensure Dropzone doesn't auto-bind on .dropzone elements
    if (window.Dropzone) {
        Dropzone.autoDiscover = false;
    }
    
    const PATROL_COMPLAINT_AREA_LOCATION = {
        container: $('#compaint_area_locations_container'),
        areaLocationCounter: 1,
        areaCounter: {},
        site_uuid: $('#site_complaint_uuid'),
        site_manager_uuid: $('#site_manager_complaint_uuid'),
        absent_datetime: calibrateUnix((new Date().valueOf()/1000).toFixed(0)),

        init: function() {
            this.bindEvents();
            this.bootstrapInitialMarkup();
            
            this.site_uuid.on('change', function () {
                $('.complaint-area-location-select').each(function () {
                    PATROL_COMPLAINT_AREA_LOCATION.initAreaLocationSelect($(this));
                });
                PATROL_COMPLAINT_AREA_LOCATION.initSiteManagerSelect();
            });
        },

        initSiteManagerSelect: function () {
            if (!this.site_uuid.val()) {
                this.site_manager_uuid.select2();
                return;
            }

            if (INITIAL_PATROL_SCHEDULE) return;
          
            $select2ListData({
                html: this.site_manager_uuid,
                rowDataFormat: function (dt) {
                    return { id: dt.uuid, text: dt.name };
                },
                fetchData: { urlString: '/security/site/manager/list', queryData: { site_uuid: this.site_uuid.val() } }
            });
        },

        initAreaLocationSelect: function ($el) {
            if (!this.site_uuid.val()) {
                $el.select2();
                return;
            }

            if (INITIAL_PATROL_SCHEDULE) return;
            
            $select2ListData({
                html: $el,
                rowDataFormat: function (dt) {
                    return { id: dt.uuid, text: dt.name };
                },
                fetchData: { urlString: '/security/master-data/area/location/list', queryData: { site_uuid: this.site_uuid.val() } }
            });
        },

        initAreaSelect: function ($el, area_location_uuid) {
            if (!area_location_uuid) {
                $el.select2();
                return;
            }

            if (INITIAL_PATROL_SCHEDULE) return;

            $select2ListData({
                html: $el,
                rowDataFormat: function (dt) {
                    return { id: dt.uuid, text: dt.name };
                },
                fetchData: { urlString: '/security/master-data/area/list', queryData: { area_location_uuid: area_location_uuid } }
            });
        },

        initSecuritySelect: function ($el, area_uuid) {
            if (!this.site_uuid.val() || !area_uuid) {
                $el.select2();
                return;
            }

            if (INITIAL_PATROL_SCHEDULE) return;

            $select2ListData({
                html: $el,
                rowDataFormat: function (dt) {
                    return { id: dt.uuid, text: dt.name };
                },
                fetchData: { urlString: '/user/get-security', queryData: { site_uuid: this.site_uuid.val(), absent_datetime: this.absent_datetime, area_uuid: area_uuid } }
            });
        },

        initImageInput: function ($dropzoneEl) {
            if (!window.Dropzone || !$dropzoneEl || !$dropzoneEl.length) return;

            // Avoid duplicate initialization
            try {
                if ($dropzoneEl.get(0).dropzone) {
                    return;
                }
            } catch (e) {}

            var $hiddenInput = $dropzoneEl.closest('.form-group').find('input.complaint-images-input');
            if (!$hiddenInput.length) {
                console.error('Hidden input not found for dropzone', $dropzoneEl);
                return;
            }
            var csrf = $('meta[name="csrf-token"]').attr('content');

            var dropzoneTemplate = '<div class="dz-preview dz-file-preview">'+
                '<div class="dz-image"><img data-dz-thumbnail /></div>'+
                '<div class="dz-details">'+
                    '<div class="dz-size"><span data-dz-size></span></div>'+
                    '<div class="dz-filename"><span data-dz-name></span></div>'+
                '</div>'+
                '<div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress></span></div>'+
                '<div class="dz-error-message"><span data-dz-errormessage></span></div>'+
            '</div>';

            var dz = new Dropzone($dropzoneEl.get(0), {
                previewTemplate: dropzoneTemplate,
                url: '/upload-file',
                headers: csrf ? { 'X-CSRF-TOKEN': csrf } : undefined,
                paramName: 'image',
                addRemoveLinks: true,
                uploadMultiple: true,
                parallelUploads: 1,
                maxFilesize: 5,
                maxFiles: 5,
                acceptedFiles: '.jpg, .jpeg, .png, .gif, .pdf',
                dictInvalidFileType: 'Invalid File Type',
                dictCancelUpload: 'Cancel',
                dictRemoveFile: 'Remove',
                dictDefaultMessage: 'Drop files here to upload',
                removedfile: function(file) {
                    try {
                        var current = [];
                        if ($hiddenInput.val()) {
                            current = JSON.parse($hiddenInput.val() || '[]');
                        }
                        if (file && file._uploadedUuid) {
                            current = current.filter(function(uuid){ return uuid !== file._uploadedUuid; });
                            $hiddenInput.val(JSON.stringify(current));
                        }
                    } catch (e) {}
                    if (file.previewElement && file.previewElement.parentNode) {
                        file.previewElement.parentNode.removeChild(file.previewElement);
                    }
                },
                success: function(file, response){
                    if (response && response.success && response.data && response.data.uuid) {
                        file._uploadedUuid = response.data.uuid;
                        var current = [];
                        try { current = JSON.parse($hiddenInput.val() || '[]'); } catch (e) { current = []; }
                        current.push(response.data.uuid);
                        $hiddenInput.val(JSON.stringify(current));
                        console.log("🚀 ~ current:", current)
                    } else {
                        if (file.previewElement && file.previewElement.parentNode) {
                            file.previewElement.parentNode.removeChild(file.previewElement);
                        }
                        if (window.Swal) Swal.fire('Error', (response && response.message) || 'Upload failed', 'error');
                    }
                },
                error: function(file, response){
                    if (file.previewElement && file.previewElement.parentNode) {
                        file.previewElement.parentNode.removeChild(file.previewElement);
                    }
                    if (window.Swal) Swal.fire('Error', (typeof response === 'string' ? response : 'Upload failed'), 'error');
                },
                init: function(){
                    var dzInstance = this;
                    // Preload existing UUIDs from hidden input if present
                    var existing = [];
                    try { existing = JSON.parse($hiddenInput.val() || '[]'); } catch (e) { existing = []; }

                    // Prefer preloading from data-default-images (contains url) to avoid extra ajax
                    var defaultsRaw = $dropzoneEl.attr('data-default-images');
                    if (defaultsRaw) {
                        try {
                            var defaults = JSON.parse(defaultsRaw);
                            if (Array.isArray(defaults) && defaults.length) {
                                defaults.forEach(function(item){
                                    if (!item || !item.url) return;
                                    var mockFile = { name: item.name || 'image', size: 0 };
                                    mockFile._uploadedUuid = item.uuid || null;
                                    dzInstance.emit('addedfile', mockFile);
                                    dzInstance.emit('thumbnail', mockFile, item.url);
                                    dzInstance.emit('complete', mockFile);
                                    dzInstance.files.push(mockFile);
                                    if (mockFile._uploadedUuid) {
                                        if (!existing.includes(mockFile._uploadedUuid)) existing.push(mockFile._uploadedUuid);
                                    }
                                });
                                $hiddenInput.val(JSON.stringify(existing));
                                return; // done preloading
                            }
                        } catch (e) {}
                    }

                    if (existing && existing.length) {
                        existing.forEach(function(uuid){
                            $.ajax({
                                url: '/file-storage/' + uuid,
                                type: 'GET',
                                dataType: 'json',
                                cache: false,
                                processData: false,
                                contentType: false,
                                success: function(res){
                                    if (!res || !res.data) return;
                                    var data = res.data;
                                    var mockFile = { name: data.name, size: data.size };
                                    mockFile._uploadedUuid = data.uuid;
                                    dzInstance.emit('addedfile', mockFile);
                                    dzInstance.emit('thumbnail', mockFile, data.url);
                                    dzInstance.emit('complete', mockFile);
                                    dzInstance.files.push(mockFile);
                                }
                            });
                        });
                    }
                }
            });
        },

        initAreaSecuritySelect: function ($container, area_location_uuid) {
                const area_select = $container.find('.complaint-area-select');
                PATROL_COMPLAINT_AREA_LOCATION.initAreaSelect(area_select, area_location_uuid);

                const technician_select = $container.find('.complaint-security-select');
                PATROL_COMPLAINT_AREA_LOCATION.initSecuritySelect(technician_select, area_select.val());

                const image_input = $container.find('.complaint-dropzone');
                PATROL_COMPLAINT_AREA_LOCATION.initImageInput(image_input);

                area_select.on('change', function () {
                    PATROL_COMPLAINT_AREA_LOCATION.initSecuritySelect(technician_select, $(this).val());
                });
        },

        bindEvents: function() {
            $(document).on('click', '.add-complaint-area-location', this.addAreaLocation.bind(this));
            $(document).on('click', '.remove-complaint-area-location', this.removeAreaLocation.bind(this));
            $(document).on('click', '.add-complaint-area-security', this.addAreaSecurity.bind(this));
            $(document).on('click', '.remove-complaint-area-security', this.removeAreaSecurity.bind(this));
        },

        bootstrapInitialMarkup: function() {
            const $existing = this.container.children().first();
            if (!$existing.length) return;

            // Normalize classes and structure for existing markup
            $existing.addClass('area-location-item').attr('data-index', 0);

            const area_location_select = $existing.find('.complaint-area-location-select');
            PATROL_COMPLAINT_AREA_LOCATION.initAreaLocationSelect(area_location_select);

            area_location_select.on('change', function () {
                const area_select = $existing.find('.complaint-area-select');
                PATROL_COMPLAINT_AREA_LOCATION.initAreaSelect(area_select, $(this).val());
            });

            // Normalize initial dropzone block: ensure .complaint-dropzone class and hidden input exists
            var $initialDz = $existing.find('.dropzone');
            if ($initialDz.length) {
                $initialDz.addClass('complaint-dropzone');
                var $formGroup = $initialDz.closest('.form-group');
                var $hidden = $formGroup.find('input.complaint-images-input');
                if (!$hidden.length) {
                    $formGroup.append('<input type="hidden" class="complaint-images-input" name="complaint_area_locations[0][area_security][0][photo]" value="[]">');
                }
            }

            // Update the area location title
            $existing.find('.area-location-title').text('Area Location 1');
            $existing.find('.area-title').text('Area 1');

            this.reindexAll();
            this.toggleRemoveButtons();

            // Initialize selects inside the normalized container
            $existing.find('.complaint_area_securities_container').find('.complaint-area-security-row').each(function () {
                PATROL_COMPLAINT_AREA_LOCATION.initAreaSecuritySelect($(this), $existing.find('.complaint-area-location-select').val());
            });
        },

        addAreaLocation: function() {
            const index = this.container.find('.area-location-item').length;
            const areaLocationHtml = this.generateAreaLocationHtml(index);

            this.container.append(areaLocationHtml);

            PATROL_COMPLAINT_AREA_LOCATION.initAreaLocationSelect($("#complaint_area_location_uuid_" + index));
            $("#complaint_area_location_uuid_" + index).on('change', function () {
                PATROL_COMPLAINT_AREA_LOCATION.initAreaSelect(
                    $("#complaint_area_securities_container_" + index).find('.complaint-area-select'),
                    $(this).val()
                );
            });

            PATROL_COMPLAINT_AREA_LOCATION.initAreaSecuritySelect(
                $("#complaint_area_securities_container_" + index),
                $("#complaint_area_location_uuid_" + index).val()
            );

            PATROL_COMPLAINT_AREA_LOCATION.reindexAll();
            this.toggleRemoveButtons();
        },

        removeAreaLocation: function(e) {
            $(e.target).closest('.area-location-item').remove();
            PATROL_COMPLAINT_AREA_LOCATION.reindexAll();
            this.toggleRemoveButtons();
        },

        addAreaSecurity: function(e) {
            const $areaLocationItem = $(e.target).closest('.area-location-item');
            const areaIndex = Number($areaLocationItem.attr('data-index'));
            const $areaContainer = $areaLocationItem.find('.complaint_area_securities_container');
            const areaSecurityIndex = $areaContainer.find('.complaint-area-security-row').length;

            const areaSecurityHtml = this.generateAreaSecurityHtml(areaIndex, areaSecurityIndex);
            $areaContainer.append(areaSecurityHtml);

            PATROL_COMPLAINT_AREA_LOCATION.initAreaSecuritySelect(
                $areaContainer.find('[data-area-security-index="' + areaSecurityIndex + '"]'),
                $areaLocationItem.find('.complaint-area-location-select').val()
            );

            this.reindexAll();
            this.toggleRemoveButtons();
        },

        removeAreaSecurity: function(e) {
            $(e.target).closest('.complaint-area-security-row').remove();
            // clear all bind events
            $(e.target).closest('.complaint-area-security-row').find('.complaint-area-select').off('change').off('select2:select');
            $(e.target).closest('.complaint-area-security-row').find('.complaint-security-select').off('change').off('select2:select');
            $(e.target).closest('.complaint-area-security-row').find('.complaint-dropzone').off('change').off('select2:select');
            this.reindexAll();
            this.toggleRemoveButtons();
        },

        generateAreaLocationHtml: function(index) {
            return `
                <div class="border rounded p-4 d-flex flex-column mb-4 area-location-item" data-index="${index}">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="text-primary area-location-title">Area Location ${index + 1}</h5>
                        <button class="btn btn-outline-danger remove-complaint-area-location" type="button">
                            <i class="fa fa-trash"></i> Hapus Area Location
                        </button>
                    </div>
                    <div class="form-group mb-0">
                        <label for="complaint_area_location_uuid_${index}">Area Location <span class="text-danger">*</span></label>
                        <select name="complaint_area_locations[${index}][uuid]" style="width: 100%;" 
                                id="complaint_area_location_uuid_${index}"
                                class="form-control complaint-area-location-select">
                            <option value="">-- Pilih Area Location --</option>
                        </select>
                    </div>
                    <div id="complaint_area_securities_container_${index}" 
                         class="complaint_area_securities_container d-flex flex-column" 
                         data-area-index="${index}">
                        ${this.generateAreaSecurityHtml(index, 0)}
                    </div>
                    <button class="btn btn-outline-primary add-complaint-area-security mt-2 ml-auto" type="button">
                        <i class="fa fa-plus"></i> Tambah Area
                    </button>
                </div>
            `;
        },

        generateAreaSecurityHtml: function(areaLocationIndex, areaSecurityIndex) {
            return `
                <div class="complaint-area-security-row" 
                     data-area-index="${areaLocationIndex}" 
                     data-area-security-index="${areaSecurityIndex}">
                    <hr class="w-100">

                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="text-primary area-title">Area ${areaSecurityIndex + 1}</h5>
                        <button class="btn btn-outline-danger remove-complaint-area-security ml-auto" type="button">
                            <i class="fa fa-trash"></i> Hapus Area
                        </button>
                    </div>

                    <div class="d-flex">
                      <div class="form-group w-100 mr-3">
                          <label for="complaint_area_uuid_${areaLocationIndex}_${areaSecurityIndex}">Area <span class="text-danger">*</span></label>
                          <select name="complaint_area_locations[${areaLocationIndex}][area_security][${areaSecurityIndex}][area_uuid]" 
                                  id="complaint_area_uuid_${areaLocationIndex}_${areaSecurityIndex}" 
                                  class="form-control complaint-area-select">
                              <option value="">-- Pilih Area --</option>
                          </select>
                      </div>
                      <div class="form-group w-100">
                          <label for="complaint_security_uuid_${areaLocationIndex}_${areaSecurityIndex}">Security <span class="text-danger">*</span></label>
                          <select name="complaint_area_locations[${areaLocationIndex}][area_security][${areaSecurityIndex}][securities[]]" 
                                  id="complaint_security_uuid_${areaLocationIndex}_${areaSecurityIndex}" 
                                  class="form-control complaint-security-select" style="width: 100%;"
                                  multiple="multiple">
                              <option value="">-- Pilih Security --</option>
                          </select>
                      </div>
                    </div>

                    <div class="d-flex">
                      <div class="form-group w-100 mr-3">
                          <label for="problem_detail_${areaLocationIndex}_${areaSecurityIndex}">Masalah <span class="text-danger">*</span></label>
                          <textarea name="complaint_area_locations[${areaLocationIndex}][area_security][${areaSecurityIndex}][problem_note]" 
                                    id="problem_detail_${areaLocationIndex}_${areaSecurityIndex}" 
                                    class="form-control" rows="2" placeholder="Deskripsikan masalah yang ditemukan" style="width: 100%;"></textarea>
                      </div>
                      <div class="form-group w-100">
                          <label for="other_information_${areaLocationIndex}_${areaSecurityIndex}">Informasi Lainnya</label>
                          <textarea name="complaint_area_locations[${areaLocationIndex}][area_security][${areaSecurityIndex}][other_information]" 
                                    id="other_information_${areaLocationIndex}_${areaSecurityIndex}" 
                                    class="form-control" rows="2" placeholder="Informasi tambahan" style="width: 100%;"></textarea>
                      </div>
                    </div>
                    <div class="form-group w-100">
                        <label class="form-label">Foto Complaint</label>
                        <div class="dropzone complaint-dropzone" id="complaint-dropzone-${areaLocationIndex}-${areaSecurityIndex}">
                            <div class="dz-message">Drop files here to upload</div>
                            <div class="dz-preview dz-file-preview"></div>
                        </div>
                        <input type="hidden" name="complaint_area_locations[${areaLocationIndex}][area_security][${areaSecurityIndex}][photo]" class="complaint-images-input">
                    </div>
                </div>  
            `;
        },

        reindexAll: function() {
            this.container.find('.area-location-item').each((index, element) => {
                const $item = $(element);
                $item.attr('data-index', index);
                $item.find('.area-location-title').text(`Area Location ${index + 1}`);

                const $locationSelect = $item.find('.complaint-area-location-select');
                $locationSelect.attr('id', `complaint_area_location_uuid_${index}`);
                $locationSelect.attr('name', `complaint_area_locations[${index}][uuid]`);

                const $areaContainer = $item.find('.complaint_area_securities_container');
                $areaContainer.attr('id', `complaint_area_securities_container_${index}`);
                $areaContainer.attr('data-area-index', index);

                $areaContainer.find('.complaint-area-security-row').each((securityIndex, securityElement) => {
                    const $row = $(securityElement);
                    $row.attr('data-area-index', index).attr('data-area-security-index', securityIndex);

                    const $areaSelect = $row.find('.complaint-area-select');
                    const $securitySelect = $row.find('.complaint-security-select');
                    const $problemTextarea = $row.find('textarea[name*="[problem_detail]"]');
                    const $otherInfoTextarea = $row.find('textarea[name*="[other_information]"]');
                    const $imagesInput = $row.find('.complaint-images-input');
                    const $dropzone = $row.find('.complaint-dropzone');

                    $row.find('.area-title').text(`Area ${securityIndex + 1}`);

                    $areaSelect.attr('id', `complaint_area_uuid_${index}_${securityIndex}`);
                    $areaSelect.attr('name', `complaint_area_locations[${index}][area_security][${securityIndex}][area_uuid]`);

                    $securitySelect.attr('id', `complaint_security_uuid_${index}_${securityIndex}`);
                    $securitySelect.attr('name', `complaint_area_locations[${index}][area_security][${securityIndex}][securities[]]`);

                    $problemTextarea.attr('id', `problem_detail_${index}_${securityIndex}`);
                    $problemTextarea.attr('name', `complaint_area_locations[${index}][area_security][${securityIndex}][problem_note]`);

                    $otherInfoTextarea.attr('id', `other_information_${index}_${securityIndex}`);
                    $otherInfoTextarea.attr('name', `complaint_area_locations[${index}][area_security][${securityIndex}][other_information]`);

                    $imagesInput.attr('name', `complaint_area_locations[${index}][area_security][${securityIndex}][photo]`);

                    $dropzone.attr('id', `complaint-dropzone-${index}-${securityIndex}`);
                    $dropzone.attr('name', `complaint_area_locations[${index}][area_security][${securityIndex}][photo]`);
                });
            });
        },

        toggleRemoveButtons: function() {
            // Area location remove buttons
            const itemCount = this.container.find('.area-location-item').length;
            this.container.find('.remove-complaint-area-location').prop('disabled', itemCount <= 1);

            // Area security remove buttons per item
            this.container.find('.area-location-item').each((index, element) => {
                const $rows = $(element).find('.complaint-area-security-row');
                $rows.find('.remove-complaint-area-security').prop('disabled', $rows.length <= 1);
            });
        },

        initDateTimePickers: function() {
            $('.flatpickr-datetime').flatpickr({
                enableTime: true,
                dateFormat: "U",
                altInput: true,
                altFormat: "F j, Y H:i"
            });
        },
    };

    PATROL_COMPLAINT_AREA_LOCATION.init();
    window.PATROL_COMPLAINT_AREA_LOCATION = PATROL_COMPLAINT_AREA_LOCATION;
});
