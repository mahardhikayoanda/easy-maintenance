$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const housekeeping_filter = $('#housekeeping-filter')
    const site_filter = $('#site-filter')
    const assign_housekeeping  = $('#assign-housekeeping')
    const housekeeping_uuid = $('#housekeeping_uuid')
    const site_uuid = $('#site_uuid')

    fetchData()

    $('.select-in-modal').select2({
        dropdownParent: $('#modal-add')
    });

    site_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    housekeeping_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    assign_housekeeping.on('click', (e) => {
        e.preventDefault()

        ajaxJsonUpdate({
            url: '/housekeeping/site/housekeeping/' + site_uuid.val(),
            data: {
                'housekeeping_uuid': housekeeping_uuid.val(),
            },
            callback: (data) => {
                refreshDataTable('datatable')
                Swal.fire('Success', data.message, 'success')

                $('#modal-add').modal('hide')
            },
            errorCallback: (xhr) => {
                const response = xhr.responseJSON
                if (response && response.message) {
                    Swal.fire('Error', response.message, 'error')
                } else {
                    Swal.fire('Error', 'An error occurred while assigning housekeeping', 'error')
                }
            }
        })
    })

    datatable.on('click', 'tbody .available-status', function (e) {
        ajaxJsonUpdate({
            url : '/housekeeping/site/housekeeping/toggle-notification',
            data : {
                'site_uuid': $(this).data('site-uuid'),
                'housekeeping_uuid': $(this).data('housekeeping-uuid'),
            },
        })
    });

    function fetchData () {
        let query = new URLSearchParams({
            housekeeping_uuid : housekeeping_filter.val(),
            site_uuid : site_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/site/housekeeping/grid?'+query,
            column : [
                { width: "35%", title: "Housekeeping", data: 'housekeeping_name' },
                { width: "35%",title: "Site", data: 'site_name' },
                { width: "20%",title: "Notification", data: 'on_off' },
            ],
            searching: false,
        })
    }

    datatableHandleDelete({
        html: datatable,
        requestCallBack: (element) => {
            let site_uuid = $(element).data('site-uuid')
            let housekeeping_uuid = $(element).data('housekeeping-uuid')

            ajaxJsonUpdate({
                url: '/housekeeping/site/housekeeping/remove',
                data: {
                    'housekeeping_uuid': housekeeping_uuid,
                    'site_uuid': site_uuid,
                },
                callback: () => {
                    Swal.fire('Success', 'Data berhasil dihapus','success')
                    datatable.DataTable().ajax.reload(null, false)
                },
            })
        }
    })
})
