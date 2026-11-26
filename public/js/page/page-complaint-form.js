$('select').select2({
    theme: "bootstrap"
})

function handleCategoryChange() {
    var selectedCategory = $('#support-category').val();

    var assetGroup = $('#site-asset-group');
    var locationGroup = $('#area-location-group');
    var areaGroup = $('#area-group');

    if (selectedCategory === 'teknis') {
        assetGroup.slideDown();
        locationGroup.slideUp();
        areaGroup.slideUp();
    } else if (selectedCategory === 'keamanan') {
        assetGroup.slideUp();
        locationGroup.slideDown();
        areaGroup.slideDown();
    } else if (selectedCategory === 'kebersihan') {
        assetGroup.slideUp();
        locationGroup.slideDown();
        areaGroup.slideDown();
    } else {
        assetGroup.slideUp();
        locationGroup.slideUp();
        areaGroup.slideUp();
    }
}

$('#support-category').on('change', handleCategoryChange);

handleCategoryChange();

$('#area-location-uuid').on('change', function() {
    var locationUuid = $(this).val();
    var subLocationSelect = $('#area-uuid');

    // Kosongkan dan nonaktifkan sub-lokasi jika tidak ada area yang dipilih
    if (!locationUuid) {
        subLocationSelect.empty().append('<option value="">-- Pilih Area Location Terlebih Dahulu --</option>').prop('disabled', true);
        return;
    }

    $.ajax({
        url: '/get-area/' + locationUuid,
        type: 'GET',
        data: {
            support_category: $('#support-category').val()
        },
        dataType: 'json',
        beforeSend: function() {
            subLocationSelect.empty().append('<option value="">Loading...</option>').prop('disabled', true);
        },
        success: function(response) {            
            subLocationSelect.prop('disabled', false);
            subLocationSelect.empty().append('<option value="">-- Silakan Pilih Area --</option>');

            var locations = response.data; 

            if (locations.length > 0) {
                $.each(locations, function(index, locationData) {
                    subLocationSelect.append('<option value="' + locationData.uuid + '">' + locationData.name + '</option>');
                });
            } else {
                subLocationSelect.empty().append('<option value="">-- Tidak Ada Area Tersedia --</option>');
            }
        },
        error: function() {
            subLocationSelect.empty().append('<option value="">Gagal memuat data</option>').prop('disabled', true);
        }
    });
});

$("#support-category").on('change', function() {
    let path = window.location.pathname.split("/");  
    let uuid = path[path.length - 1];

    const areaLocationSelect = $('#area-location-uuid');

    $.ajax({
        url: '/get-area-location',
        type: 'GET',
        data: {
            support_category: $(this).val(),
            area_for_complaint_uuid: uuid
        },
        dataType: 'json',
        success: function(response) {
            areaLocationSelect.empty().append('<option value="">-- Silakan Pilih Area Location --</option>');

            var areaLocations = response.data; 

            if (areaLocations.length > 0) {
                $.each(areaLocations, function(index, locationData) {
                    areaLocationSelect.append('<option value="' + locationData.uuid + '">' + locationData.name + '</option>');
                });
            } else {
                areaLocationSelect.empty().append('<option value="">-- Tidak Ada Area Location Tersedia --</option>');
            }
        },
        error: function() {
            areaLocationSelect.empty().append('<option value="">Gagal memuat data</option>').prop('disabled', true);
        }
    });
});

getLocation()
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(retrievePosition);
    } else {
        alert("Geolocation is not supported by this browser.");
    }
}

function retrievePosition(position) {
    let lat,lng
    lat = position.coords.latitude
    lng = position.coords.longitude;
    $("[name='lat']").val(lat)
    $("[name='lng']").val(lng)
    $.ajax({
        url: "https://geocode.maps.co/reverse?lat="+lat+"&lon="+lng+"&api_key=658a6ab1771d9289595678lkse64c5b",
        dataType:'json',
        async:true,
        type:'get',
        success: function (res) {
            d = new Date();
            $('.local-time').text("Local time: " + d.toLocaleString());
            $('.detail-address').text("location: " + res.display_name)
        },
        statusCode: {
            500: function(data) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: "Can't retrieve location",
                })
            },
        },
    });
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
    maxFilesize: 10, // MB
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
        if (response.success) {
            file.previewElement.querySelector(".dz-image-id").value = response.data.uuid;
            if (typeof window.onComplaintImageUploaded === 'function') {
                try { window.onComplaintImageUploaded(file, response, this); } catch(e) {}
            }
        } else {
            file.previewElement.remove();
            Swal.fire('Error', response.message,'error')
        }
    },
    error: function(file, response){
        file.previewElement.remove();
        Swal.fire('Error', response,'error')
    },
    init: function() {
        let myDropzone = this;

        $.each(JSON.parse($('#current-complaint-image').val()), function(index, value) {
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
