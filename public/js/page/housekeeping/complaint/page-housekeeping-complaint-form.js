$(function () {
    'use strict';

    // Initialize Dropzone
    const HOUSEKEEPING_COMPLAINT = {
        site_uuid : $('#site_uuid'),
        area_location_uuid : $('#area_location_uuid'),
        area_uuid: $('#area_uuid'),

        fetchAreaLocation: function () {
            if (!this.site_uuid.val()) {
                this.area_location_uuid.empty().append('<option value="">-- Choose Site First --</option>');
                return
            }

            $select2ListData({
                html: this.area_location_uuid,
                rowDataFormat: function (dt) {
                    return {
                        id: dt.uuid,
                        text: dt.name
                    }
                },
                fetchData: {
                    urlString: '/housekeeping/master-data/area/location/get',
                    queryData: {
                        site_uuid: this.site_uuid.val()
                    }
                }
            })
        },

        fetchArea: function () {
            if (!this.area_location_uuid.val()) {
                this.area_uuid.empty().append('<option value="">-- Choose Area Location First --</option>');
                return
            }

            $select2ListData({
                html: this.area_uuid,
                rowDataFormat: function (dt) {
                    return {
                        id: dt.uuid,
                        text: dt.name
                    }
                },
                fetchData: {
                    urlString: '/housekeeping/master-data/area/list',
                    queryData: {
                        area_location_uuid: this.area_location_uuid.val()
                    }
                }
            })
        }
    }

    $(document).ready(function () {
        HOUSEKEEPING_COMPLAINT.site_uuid.on('change', function () {
            HOUSEKEEPING_COMPLAINT.fetchAreaLocation()
        })
        
        HOUSEKEEPING_COMPLAINT.area_location_uuid.on('change', function () {
            HOUSEKEEPING_COMPLAINT.fetchArea()
        })
    })
});


Dropzone.autoDiscover = false;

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

var dzOptions = {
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

// Initialize only once (prevent 'already attached' errors)
(function initHousekeepingComplaintDropzone(){
    var el = document.getElementById('my-dropzone');
    if (!el) return;
    try {
        if (window.myHousekeepingComplaintDropzone) {
            window.myHousekeepingComplaintDropzone.destroy();
        }
    } catch (e) {}
    window.myHousekeepingComplaintDropzone = new Dropzone(el, dzOptions);
})();





