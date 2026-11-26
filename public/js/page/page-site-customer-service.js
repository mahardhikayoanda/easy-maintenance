$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const customer_service_filter = $('#customer-service-filter')
    const site_filter = $('#site-filter')
    const assign_customer_service  = $('#assign-customer-service')
    const customer_service_uuid = $('#customer_service_uuid')
    const site_uuid = $('#site_uuid')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    site_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    customer_service_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    assign_customer_service.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/site-customer-service',
            data:JSON.stringify({
                'customer_service_uuid' : customer_service_uuid.val(),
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
                        customer_service_uuid.attr('id'),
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
                url : '/site-customer-service/'+this.value+'/toggle-notification/',
                data : {},
            })
            return true;
        }
    })

    function fetchData () {
        let query = new URLSearchParams({
            customer_service_uuid : customer_service_filter.val(),
            site_uuid : site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/site-customer-service/grid?'+query,
            column : [
                { width: "35%", title: "Customer Service", data: 'customer_service_name' },
                { width: "35%",title: "Site", data: 'site_name' },
                { width: "20%",title: "Notification", data: 'on_off' },
            ],
            searching: false,
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/site-customer-service/'
    })
})
