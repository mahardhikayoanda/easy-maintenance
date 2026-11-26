$(function () {
    'use strict';
    const PATROL_COMPLAINT_FORM = {
        form: $('#upkeep-schedule-form'),
        upkeep_type_id: $('#upkeep_type_id'),
        site_uuid: $('#site_complaint_uuid'),
        site_manager_complaint_uuid: $('#site_manager_complaint_uuid'),
    
        validateForm: function(jsonData) {
            return validateFormWithOptions([
                {
                    name: 'site_complaint_uuid',
                    message: 'Site harus dipilih'
                },
                {
                    name: 'datetime',
                    message: 'Tanggal harus dipilih'
                },
                ...(IS_MASTER_ADMIN ? [
                    {
                        name: 'site_manager_complaint_uuid',
                        message: 'Site Manager harus dipilih'
                    }
                ] : []),
                ...jsonData.complaint_area_locations.flatMap(function(area, index) {
                    return [
                        {
                            name: 'complaint_area_locations[' + index + '][uuid]',
                            message: 'Area Location harus dipilih'
                        },
                        ...area.area_housekeeping.flatMap(function(housekeeping, index) {
                            return [
                                {
                                    name: 'complaint_area_locations[' + index + '][area_housekeeping][' + index + '][area_uuid]',
                                    message: 'Area harus dipilih'
                                },
                                {
                                    name: 'complaint_area_locations[' + index + '][area_housekeeping][' + index + '][housekeepings[]]',
                                    message: 'Housekeeping harus dipilih'
                                },
                                {
                                    name: 'complaint_area_locations[' + index + '][area_housekeeping][' + index + '][problem_note]',
                                    message: 'Masalah harus diisi'
                                },
                            ]
                        })
                    ]
                })
            ]);
        }
    }

    PATROL_COMPLAINT_FORM.form.on('submit', function(e) {
        e.preventDefault();

        if (PATROL_COMPLAINT_FORM.upkeep_type_id.val() == 1) return;

        var formData = $(this).serializeArray();
        var jsonData = handleArrayData(formData);

        const {isValid} = PATROL_COMPLAINT_FORM.validateForm(jsonData);

        if (!isValid) {
            e.preventDefault();
            return false;
        };

        submitHandler({
            ...jsonData,
            site_uuid: jsonData.site_complaint_uuid,
            manager_uuid: jsonData.site_manager_complaint_uuid,
            area_locations: jsonData.complaint_area_locations.map((item) => ({
                uuid: item.uuid,
                area_housekeeping: item.area_housekeeping.map((housekeeping) => ({
                    photo: JSON.parse(housekeeping.photo || '[]').join(','),
                    problem_note: housekeeping.problem_note,
                    other_information: housekeeping.other_information,
                    area_uuid: housekeeping.area_uuid,
                    housekeepings: housekeeping.housekeepings?.join(',') || ''
                }))
            }))
        });
    });
});

var dropzone_template = '<div class="dz-preview dz-file-preview">'+
        '<div class="dz-image"><img data-dz-thumbnail /></div>'+
        '<div class="dz-details">'+
            '<div class="dz-size"><span data-dz-size></span></div>'+
            '<div class="dz-filename"><span data-dz-name></span></div>'+
            '<input type="hidden" name="complaint_image[]" class="dz-image-id">'+
            '</div>'+
            '<div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress></span></div>'+
            '<div class="dz-error-message"><span data-dz-errormessage></span></div>'+
            '</div>'

    Dropzone.options.myDropzone = {
        previewTemplate: dropzone_template,
        url: "/upload-file",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        paramName: "image",
        addRemoveLinks: true,
        uploadMultiple: true,
        parallelUploads: 1,
        maxFilesize: 5,
        maxFiles: 5,
        acceptedFiles: ".jpg, .jpeg, .png, .gif, .pdf",
        dictInvalidFileType: "Invalid File Type",
        dictCancelUpload: "Cancel",
        dictRemoveFile: "Remove",
        dictDefaultMessage: "Drop files here to upload",
        removedfile: function(file) {
            file.previewElement && file.previewElement.remove();
        },
        success: function(file, response){
            if (response && response.success) {
                file.previewElement.querySelector(".dz-image-id").value = response.data.uuid;
            } else {
                file.previewElement && file.previewElement.remove();
                Swal && Swal.fire('Error', (response && response.message) || 'Upload failed','error')
            }
        },
        error: function(file, response){
            file.previewElement && file.previewElement.remove();
            Swal && Swal.fire('Error', (typeof response === 'string' ? response : 'Upload failed'),'error')
        },
        init: function() {
            var myDropzone = this;
            // Preload existing files if provided
            var currentInput = $('#current-complaint-image');
            if (currentInput.length && currentInput.val()) {
                try {
                    $.each(JSON.parse(currentInput.val()), function(index, value) {
                        $.ajax({
                            url: "/file-storage/"+value,
                            type: 'GET',
                            dataType: 'json',
                            cache: false,
                            processData: false,
                            contentType: false,
                            success: function(res) {
                                var data = res.data;
                                var mockFile = { name: data.name, size: data.size, id: data.uuid };
                                myDropzone.emit("addedfile", mockFile);
                                myDropzone.emit("thumbnail", mockFile, data.url);
                                myDropzone.emit("complete", mockFile);
                                myDropzone.files.push(mockFile);
                                mockFile.previewElement.querySelector(".dz-image-id").value = data.uuid;
                            }
                        })
                    })
                } catch (e) {
                    // ignore preload errors
                }
            }
        }
    };