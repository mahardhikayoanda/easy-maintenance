$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const security_filter = $('#security-filter')
    const site_filter = $('#site-filter')
    const assign_security  = $('#assign-security')
    const security_uuid = $('#security_uuid')
    const site_uuid = $('#site_uuid')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    site_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    security_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    assign_security.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/security/site/security',
            data:JSON.stringify({
                'security_uuid' : security_uuid.val(),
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
                        security_uuid.attr('id'),
                        site_uuid.attr('id'),
                    ])
                }
            }
        })
    })

    datatable.on('click', 'tbody .available-status', function (e) {
        ajaxJsonUpdate({
            url : '/security/site/security/toggle-notification',
            data : {
                'site_uuid': $(this).data('site-uuid'),
                'security_uuid': $(this).data('security-uuid'),
            },
        })
    });

    function fetchData () {
        let query = new URLSearchParams({
            security_uuid : security_filter.val(),
            site_uuid : site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/security/site/security/grid?'+query,
            column : [
                { width: "35%", title: "Security", data: 'security_name' },
                { width: "35%",title: "Site", data: 'site_name' },
                { width: "20%",title: "Notification", data: 'on_off' },
            ],
            searching: false,
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/security/site/security/'
    })
})
