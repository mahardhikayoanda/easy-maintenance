$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const security_uuid = $('#security-uuid')
    const area_uuid = $('#area-uuid')
    const assign_security = $('#assign-security')

    const group_filter = $('.grou-fiilter')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    assign_security.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/security/master-data/area/' + area_uuid.val() + '/security',
            data:JSON.stringify({
                'security_uuid' : security_uuid.val(),
                'area_uuid' : area_uuid.val()
            }),
            callBack : (data) => {
                refreshDataTable('datatable')
                Swal.fire('Success', data.message ,'success')
            },
            errorCallBack : (data) => {
                var errors = data.responseJSON;
                if (!errors.success && errors.message) {
                    validateForm(errors, [
                        security_uuid.attr('id'),
                        area_uuid.attr('id'),
                    ])
                }
            }
        })
    })

    function fetchData () {
        let query = new URLSearchParams({
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/security/master-data/area/' + area_uuid.val() + '/security/grid?',
            column : [
                { title: "Security", data: 'security.name', defaultContent: "-" },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/security/master-data/area/' + area_uuid.val() + '/security/'
    })

})
