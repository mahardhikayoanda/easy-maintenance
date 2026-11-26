$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const admin_filter = $('#admin-filter')
    const site_filter = $('#site-filter')
    const assign_admin  = $('#assign-admin')
    const admin_uuid = $('#admin_uuid')
    const site_uuid = $('#site_uuid')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    site_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    admin_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    assign_admin.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/site-admin',
            data:JSON.stringify({
                'admin_uuid' : admin_uuid.val(),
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
                        admin_uuid.attr('id'),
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
                url : '/site-admin/'+this.value+'/toggle-notification/',
                data : {},
            })
            return true;
        }
    })

    function fetchData () {
        let query = new URLSearchParams({
            admin_uuid : admin_filter.val(),
            site_uuid : site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/site-admin/grid?'+query,
            column : [
                { width: "35%", title: "Manager", data: 'admin_name' },
                { width: "35%",title: "Site", data: 'site_name' },
                { width: "20%",title: "Notification", data: 'on_off' },
            ],
            searching: false,
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/site-admin/'
    })
})
