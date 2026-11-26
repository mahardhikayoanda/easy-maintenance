$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const technician_filter = $('#technician-filter')
    const site_filter = $('#site-filter')
    const assign_technician  = $('#assign-technician')
    const technician_uuid = $('#technician_uuid')
    const site_uuid = $('#site_uuid')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    site_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    technician_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    assign_technician.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/site-technician',
            data:JSON.stringify({
                'technician_uuid' : technician_uuid.val(),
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
                        technician_uuid.attr('id'),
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
                url : '/site-technician/'+this.value+'/toggle-notification/',
                data : {},
            })
            return true;
        }
    })

    function fetchData () {
        let query = new URLSearchParams({
            technician_uuid : technician_filter.val(),
            site_uuid : site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/site-technician/grid?'+query,
            column : [
                { width: "35%", title: "Techinician", data: 'technician_name' },
                { width: "35%",title: "Site", data: 'site_name' },
                { width: "20%",title: "Notification", data: 'on_off' },
            ],
            searching: false,
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/site-technician/'
    })
})
