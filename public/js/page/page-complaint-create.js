
const preview_image = $('#preview-image')
const upload_image = $('#upload-image')
const asset_category_uuid = $('#asset_category_uuid')
const asset_category_form = $('#asset-category-form')

const site_uuid = $('#site-uuid')
const area_uuid = $('#area-uuid')
const site_asset_uuid = $('#site-asset-uuid')

const current_complaint_image = $('#current-complaint-image')

const role = $('#role')

const selected_area_uuid = $('#selected-area-uuid')
const selected_site_uuid = $('#selected-site-uuid')
const selected_asset_uuid = $('#selected-asset-uuid')

upload_image.on('change', function (e) {
    readURL(this)
});

role.on('change', function (e) {
    e.preventDefault();

    if ($("#"+this.id + " option:selected").text() === 'Teknisi') {
        asset_category_form.removeClass('hidden')
    } else {
        asset_category_form.addClass('hidden')
    }
})

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            preview_image.attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

site_uuid.on('change', function (e) {
    e.preventDefault()
    $select2ListData({
        html: area_uuid,
        rowDataFormat: function (dt) {
            return {
                id: dt.uuid,
                text: dt.name
            }
        },
        fetchData : {
            urlString: '/area/get',
            queryData: {
                site_uuid: this.value
            }
        },
        selected_value:selected_area_uuid.val()
    })
});

area_uuid.on('change', function (e) {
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
                site_uuid: site_uuid.val(),
                area_uuid: this.value
            }
        },
        selected_value:selected_asset_uuid.val()
    })
});

if (site_uuid.val()!='') {
    site_uuid.trigger('change')
}

if (area_uuid.val()!='') {
    site_uuid.trigger('change')
}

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
// autoQueue:false,
previewTemplate: dropzone_template,
url: "/upload-file",
headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
},
paramName: "image",
addRemoveLinks: true,
uploadMultiple: true, // uplaod files in a single request
parallelUploads: 100, // use it with uploadMultiple
maxFilesize: 1, // MB
maxFiles: 5,
acceptedFiles: ".jpg, .jpeg, .png, .gif, .pdf",
// Language Strings
dictInvalidFileType: "Invalid File Type",
dictCancelUpload: "Cancel",
dictRemoveFile: "Remove",
dictDefaultMessage: "Drop files here to upload",
parallelUploads:1,
removedfile: function(file) {
    file.previewElement.remove();
},
success: function(file, response){
    //Here you can get your response.
    file.previewElement.querySelector(".dz-image-id").value = response.data.uuid;
},
init: function() {
    let myDropzone = this;

    $.each(JSON.parse(current_complaint_image.val()), function(index, value) {
        $.ajax({
            url: "/file-storage/"+value,
            type: 'GET',
            dataType: 'json',
            cache: false,
            processData: false,
            contentType: false,
            success: function(res) {
                let data = res.data
                let mockFile = { name: data.name, size: data.size, id: data.uuid };

                myDropzone.emit("addedfile", mockFile);
                myDropzone.emit("thumbnail", mockFile, data.url);
                myDropzone.emit("complete", mockFile);
                myDropzone.files.push(mockFile);
                mockFile.previewElement.querySelector(".dz-image-id").value = data.uuid;
            }
        })
    })
}
}



