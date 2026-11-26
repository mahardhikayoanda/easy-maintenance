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

        ajaxJsonUpdate({
            url: '/housekeeping/site/manager/' + site_uuid.val(),
            data: {
                'manager_uuid': manager_uuid.val(),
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
                    Swal.fire('Error', 'An error occurred while assigning manager', 'error')
                }
            }
        })
    })

    datatable.on('click', 'tbody .available-status', function (e) {
        ajaxJsonUpdate({
            url : '/housekeeping/site/manager/toggle-notification',
            data : {
                'site_uuid': $(this).data('site-uuid'),
                'manager_uuid': $(this).data('manager-uuid'),
            },
        })
    });

    function fetchData () {
        let query = new URLSearchParams({
            manager_uuid : manager_filter.val(),
            site_uuid : site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/site/manager/grid?'+query,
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
        requestCallBack: (element) => {
            let site_uuid = $(element).data('site-uuid')
            let manager_uuid = $(element).data('manager-uuid')

            $ajaxJsonDelete({
                url: '/housekeeping/site/manager/remove',
                data: {
                    'manager_uuid': manager_uuid,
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
