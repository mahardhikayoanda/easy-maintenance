$(function () {
    'use strict';

    //init variable
    const datatable = $('#datatable')
    const assign_handling  = $('#assign-handling')
    const asset_uuid = $('#asset_uuid')
    const upload_file = $('#upload-file')
    const loading_upload = $('#loading-upload')

    upload_file.on('change', function (e) {
        readURL(this)
    });


    fetchData()

    assign_handling.on('click', (e) => {
        loading_upload.removeClass('d-none')
        var formData = new FormData();
        formData.append('upload_file', upload_file[0].files[0]);
        e.preventDefault()
        $ajaxStore({
            url: '/asset/' + asset_uuid.val() + '/site-asset-file',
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
                        upload_file.attr('id'),
                    ])
                }
            },
            type: 'fo'
        })
    })

    function fetchData () {
        datatableHandleFetchData({
            html: datatable,
            url: '/asset/' + asset_uuid.val() + '/site-asset-file/grid',
            column : [
                { width: "45%", title: "File", data: 'file_preview' },
            ],
            searching: false
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset/' + asset_uuid.val() + '/site-asset-file/'
    })
})

