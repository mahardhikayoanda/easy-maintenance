$(function () {
    'use strict';

    //init variable
    const datatable = $('#datatable')
    const assign_handling  = $('#assign-handling')
    const maintenance_asset_handling_type_uuid = $('#maintenance_asset_handling_type_uuid')
    const asset_uuid = $('#asset_uuid')

    fetchData()

    assign_handling.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/asset/' + asset_uuid.val() + '/site-asset-handling-type',
            data: JSON.stringify({
                'maintenance_asset_handling_type_uuid' : maintenance_asset_handling_type_uuid.val(),
                'asset_uuid' : asset_uuid.val()
            }),
            callBack : (data) => {
                refreshDataTable('datatable')
                Swal.fire('Success', data.message ,'success')
            },
            errorCallBack : (data) => {
                var errors = data.responseJSON;
                if (!errors.success && errors.message) {
                    validateForm(errors, [
                        maintenance_asset_handling_type_uuid.attr('id'),
                    ])
                }
            }
        })
    })

    function fetchData () {
        datatableHandleFetchData({
            html: datatable,
            url: '/asset/' + asset_uuid.val() + '/site-asset-handling-type/grid',
            column : [
                { width: "45%", title: "Pengecekan", data: 'handling_type_info' },
            ],
            searching: false
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset/' + asset_uuid.val() + '/site-asset-handling-type/'
    })
})

