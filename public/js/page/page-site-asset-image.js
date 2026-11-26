$(function () {
    'use strict';

    //init variable
    const datatable = $('#datatable')
    const assign_handling  = $('#assign-handling')
    const asset_uuid = $('#asset_uuid')
    const preview_image = $('#preview-image')
    const upload_image = $('#upload-image')
    const loading_upload = $('#loading-upload')

    upload_image.on('change', function (e) {
        readURL(this)
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                preview_image.attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    fetchData()

    assign_handling.on('click', (e) => {
        loading_upload.removeClass('d-none')
        var formData = new FormData();
        formData.append('upload_image', upload_image[0].files[0]);
        e.preventDefault()
        $ajaxStore({
            url: '/asset/' + asset_uuid.val() + '/site-asset-image',
            data: formData,
            callBack : (data) => {
                loading_upload.addClass('d-none')
                refreshDataTable('datatable')
                Swal.fire('Success', data.message ,'success')

            },
            errorCallBack : (data) => {
                var errors = data.responseJSON;
                if (!errors.success && errors.message) {
                    validateForm(errors, [
                        upload_image.attr('id'),
                    ])
                }
            },
            type: 'fo'
        })
    })

    function fetchData () {
        datatableHandleFetchData({
            html: datatable,
            url: '/asset/' + asset_uuid.val() + '/site-asset-image/grid',
            column : [
                { width: "45%", title: "Gambar", data: 'image_preview' },
            ],
            searching: false
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset/' + asset_uuid.val() + '/site-asset-image/'
    })
})

