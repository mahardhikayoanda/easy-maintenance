const fetchAsset = (html, site_uuid) => {
    if (site_uuid == '' || site_uuid == null) {
        $(html).empty().append('<option value="">Pilih Site Terlebih Dahulu</option>');
        return;
    }
    
    $select2ListData({
        html: html,
        rowDataFormat: function (dt) {
            return {
                id: dt.uuid,
                text: dt.name
            }
        },
        fetchData : {
            urlString: '/asset/get',
            queryData: {
                site_uuid: site_uuid
            }
        }
    })
};

const fetchTechnician = (html, site_uuid, site_asset_uuid, absent_datetime="", selected_technician=[]) => {
    if (site_uuid == '') {
        $(html).empty().append('<option value="">Pilih Site Terlebih Dahulu</option>');
        return;
    }

    $select2ListData({
        html: html,
        rowDataFormat: function (dt) {
            return {
                id: dt.uuid,
                text: dt.name,
                selected: selected_technician.includes(dt.uuid)
            }
        },
        fetchData : {
            urlString: '/user/get-technician',
            queryData: {
                site_uuid: site_uuid,
                site_asset_uuid: site_asset_uuid,
                absent_datetime : absent_datetime
            }
        }
    })
};

$(function () {
    'use strict';
    //init variable

    var absent_datetime = ''
    const maintenanceScheduleCreate = {
        site_uuid: $('#site-uuid'),
        technician: $('#technician'),
        site_asset_uuid: $('#site-asset-uuid'),
        maintenance_type_id: $('#maintenance-type-id'),
        complaint_report: $('#complaint-report'),
        preview_image : $('.preview-image'),
        upload_image : $('.upload-image'),
        complaint_image_list : $('#complaint_image_list'),
        add_complaint_image : $('#add-complaint-image'),

        complaint_form: $('#maintenance-complaint-date-container'),
        complaint_date_container: $('#maintenance-complaint-date-container'),
        schedule_form: $('#schedule-form'),
        schedule_title_container: $('#maintenance-title-container'),
        schedule_assets_container: $('#schedule-assets-container'),
        multiple_assets_form: $('#multiple-assets-container'),

        form: $('#maintenance-schedule-form'),

        onMaintenanceTypeChange: () => {
            if (maintenanceScheduleCreate.maintenance_type_id.val() == 2) { // complaint
                maintenanceScheduleCreate.complaint_form.removeClass('display-none')
                maintenanceScheduleCreate.schedule_form.addClass('display-none')
                maintenanceScheduleCreate.schedule_title_container.addClass('display-none')
                maintenanceScheduleCreate.complaint_date_container.removeClass('display-none')
                maintenanceScheduleCreate.multiple_assets_form.addClass('display-none')
            } else { // schedule
                maintenanceScheduleCreate.complaint_form.addClass('display-none')
                maintenanceScheduleCreate.schedule_form.removeClass('display-none')
                maintenanceScheduleCreate.schedule_title_container.removeClass('display-none')
                maintenanceScheduleCreate.complaint_date_container.addClass('display-none')
                maintenanceScheduleCreate.multiple_assets_form.removeClass('display-none')
            }
        },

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
            },500) ;

        },
        fetchTechnician: () => {
            if (maintenanceScheduleCreate.site_uuid.val() != '') {
                $select2ListData({
                    html: maintenanceScheduleCreate.technician,
                    rowDataFormat: function (dt) {
                        return {
                            id: dt.uuid,
                            text: dt.name
                        }
                    },
                    fetchData : {
                        urlString: '/user/get-technician',
                        queryData: {
                            site_uuid: maintenanceScheduleCreate.site_uuid.val(),
                            absent_datetime : absent_datetime
                        }
                    }
                })
            }
        },
        fetchAsset: () => {
            $ajaxSelect2ListData({
                html: maintenanceScheduleCreate.site_asset_uuid,
                url : '/asset/get?site_uuid='+maintenanceScheduleCreate.site_uuid.val(),
            },
            (dt) => {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            })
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
            maintenanceScheduleCreate.complaint_image_list.append(html)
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

    maintenanceScheduleCreate.onMaintenanceTypeChange()

    maintenanceScheduleCreate.maintenance_type_id.on('change', function (e) {
        e.preventDefault();
        if (this.value == 2) {
            absent_datetime = calibrateUnix((new Date().valueOf()/1000).toFixed(0))
            maintenanceScheduleCreate.complaint_report.removeClass('display-none')
        } else {
            absent_datetime = ''
            maintenanceScheduleCreate.complaint_report.addClass('display-none')
        }
        maintenanceScheduleCreate.fetchTechnician()
    })
    maintenanceScheduleCreate.site_uuid.on('change', function () {
        maintenanceScheduleCreate.fetchAsset()
        maintenanceScheduleCreate.fetchTechnician()
    })


    maintenanceScheduleCreate.add_complaint_image.on('click', function (e) {
        e.preventDefault()
        maintenanceScheduleCreate.renderComplaintImageForm()
    })

    maintenanceScheduleCreate.complaint_image_list.on('change','.upload-image', function (e) {
        e.preventDefault()
        maintenanceScheduleCreate.preUploadFile(this, $(this).parent('div').parent('div').siblings('.preview-image'), $(this).parent('div').parent('div').siblings('.image-uuid'), $(this).parent('div').parent('div').siblings('.image-url'));
    });


    maintenanceScheduleCreate.complaint_image_list.on('click','.remove-complaint-image', function (e) {
        e.preventDefault()
        maintenanceScheduleCreate.removeComplaintImage(this)
    });
})


