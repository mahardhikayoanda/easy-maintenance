$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const housekeeping_uuid = $('#housekeeping-uuid')
    const area_uuid = $('#area-uuid')
    const assign_housekeeping = $('#assign-housekeeping')

    const group_filter = $('.grou-fiilter')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    assign_housekeeping.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/housekeeping/master-data/area/' + area_uuid.val() + '/housekeeping',
            data:JSON.stringify({
                'housekeeping_uuid' : housekeeping_uuid.val(),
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
                        housekeeping_uuid.attr('id'),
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
            url: '/housekeeping/master-data/area/' + area_uuid.val() + '/housekeeping/grid?',
            column : [
                { title: "Housekeeping", data: 'housekeeping.name', defaultContent: "-" },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/housekeeping/master-data/area/' + area_uuid.val() + '/housekeeping/'
    })

})
