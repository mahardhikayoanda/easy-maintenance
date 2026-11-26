$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    // const download_pdf = $('#download-pdf')

    fetchData()

    // download_pdf.on('click', (e) => {
    //     let query = new URLSearchParams({
    //         'site_uuid' : site_filter.val(),
    //         'maintenance_type_uuid' : maintenance_type_filter.val(),
    //         'filter_type' : filter_type.val(),
    //         'maintenance_date_range' : calibrateUnix(maintenance_date_filter.val()),
    //         'month' : month_filter.val(),
    //         'year' : year_filter.val(),
    //     }).toString()
    //     // location.href = '/maintenance-schedule/download-pdf?' + query
    //     location.href = '/maintenance-schedule/download-list-maintenance-pdf?' + query
    // })

    function fetchData () {

        let query = new URLSearchParams({
            'maintenance_schedule_uuid' : maintenance_schedule_uuid,
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/maintenance-schedule/' + maintenance_schedule_uuid + '/maintenance-asset-detail/grid?' + query,
            column : [
                { title: "Aset", data: 'site_asset.name' },
                {
                    title: "Tanggal & Waktu Maintenance",
                    data: 'start_at',
                    defaulContent: '-',
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Status", data: 'maintenance_asset_status' },
            ],
            fnRowCallback : function( row, data, dataIndex){
                if( data.is_date_passed_by == 1){
                    $(row).addClass('bg-danger');
                }
            }
        })
    }

    // datatableHandleDelete({
    //     html: datatable,
    //     url : '/maintenance-schedule/'
    // })
})
