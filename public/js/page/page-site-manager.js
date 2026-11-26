$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const manager_filter = $('#manager-filter')
    const site_filter = $('#site-filter')
    const assign_manager  = $('#assign-manager')
    const manager_uuid = $('#manager_uuid')
    const site_uuid = $('#site_uuid')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    site_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    manager_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    assign_manager.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/site-manager',
            data:JSON.stringify({
                'manager_uuid' : manager_uuid.val(),
                'site_uuid' : site_uuid.val()
            }),
            callBack : (data) => {
                refreshDataTable('datatable')
                Swal.fire('Success', data.message ,'success')
            },
            errorCallBack : (data) => {
                var errors = data.responseJSON;
                if (!errors.success && errors.message) {
                    validateForm(errors, [
                        manager_uuid.attr('id'),
                        site_uuid.attr('id'),
                    ])
                }
            }
        })
    })

    datatableHandleEvent({
        html: datatable,
        onEvent: 'click',
        classEvent: 'tbody .available-status',
        triggerEvent : function (e) {

             ajaxJsonUpdate({
                url : '/site-manager/'+this.value+'/toggle-notification/',
                data : {},
            })
            return true;
        }
    })

    function fetchData () {
        let query = new URLSearchParams({
            manager_uuid : manager_filter.val(),
            site_uuid : site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/site-manager/grid?'+query,
            column : [
                { width: "35%", title: "Manager", data: 'manager_name' },
                { width: "35%",title: "Site", data: 'site_name' },
                { width: "20%",title: "Notification", data: 'on_off' },
            ],
            searching: false,
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/site-manager/'
    })
})
