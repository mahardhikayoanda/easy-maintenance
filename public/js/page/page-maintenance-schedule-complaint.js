$(function () {
    'use strict';
    //init variable

    const maintenanceScheduleComplaint = {
        preview_image : $('.preview-image'),
        upload_image : $('.upload-image'),
        complaint_image_list : $('#complaint_image_list'),

        previewImage : (input) => {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $(input).siblings('.preview-image').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        },
        preUploadFile : (preload, preload_preview, uploaded, url) => {

            function startLoading() {
                $(preload_preview).attr('src',"/img/loading.gif");
            }

            function failedUpload() {
                $(preload_preview).attr('src',"/img/no_picture.png");
            }

            var file = $(preload).get(0).files[0];
            let data = new FormData();
            data.append('image', file);
            data.append('category', 'image');
            startLoading()
            setTimeout(function () {
                $.ajax({
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/upload-file',
                    data: data,
                    enctype: 'multipart/form-data',
                    processData: false, // do not process the data as url encoded params
                    contentType: false, // by default jQuery sets this to urlencoded string
                    type: 'POST',
                    success: function (res) {
                        $(preload_preview).attr('src',res.data.url);
                        $(uploaded).val(res.data.uuid)
                        $(url).val(res.data.url)
                        // Swal.fire({
                        //     icon: 'success',
                        //     title: 'Uploaded!',
                        //     text: res.message,
                        // })
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        failedUpload()
                        Swal.fire({
                            icon: 'warning',
                            title: 'Oops...',
                            text: xhr.responseJSON.message.image,
                        })
                    }
                });
            },500);
        },
        renderComplaintImageForm : () => {
            let html =
            '<div class="col-12 col-lg-3 mt-1">'+
            '<div class="row form-group">'+
            '<div class="col-12 col-lg-10">'+
            '<input type="file" class="upload-image form-control"/>'+
            '</div>'+
            '<div class="col-12 col-lg-2">'+
            '<button class="btn btn-danger btn-md float-right remove-complaint-image"><i class="fas fa-trash"></i></button>'+
            '</div>'+
            '</div>'+
            '<input type="hidden" name="image_uuid[]" class="image-uuid"/>'+
            '<input type="hidden" name="url[]" class="image-url"/>'+
            '<img class="preview-image" src="/img/no_picture.png" alt="your image" width="100%" />'+
            '<hr>'+
            '</div>'
            maintenanceScheduleComplaint.complaint_image_list.append(html)
        },
        removeComplaintImage : (current) => {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Anda tidak akan dapat mengembalikan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, tolong hapus!',
                cancelButtonText: 'Tidak, batalkan!',
                reverseButtons: true,
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $(current).parent('div').parent('div').parent('div').remove()
                }
            })
        },
    }

    maintenanceScheduleComplaint.complaint_image_list.on('change','.upload-image', function (e) {
        e.preventDefault()
        maintenanceScheduleComplaint.preUploadFile(this, $(this).parent('div').parent('div').siblings('.preview-image'), $(this).parent('div').parent('div').siblings('.image-uuid'), $(this).parent('div').parent('div').siblings('.image-url'));
    });

    maintenanceScheduleComplaint.complaint_image_list.on('click','.remove-complaint-image', function (e) {
        e.preventDefault()
        maintenanceScheduleComplaint.removeComplaintImage(this)
    });
})


