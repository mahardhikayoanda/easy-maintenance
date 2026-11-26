$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const maintenance_type_filter = $('#maintenance-type-filter')
    const maintenance_date_filter = $('#maintenance-date-filter')
    const group_filter = $('.group-filter')
    const site_asset_uuid = $('#site_asset_uuid')
    const download_pdf = $('#download-pdf')

    fetchData()

    group_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })

    maintenance_date_filter.on('change', (e) => {
        fetchData()
    })

    download_pdf.on('click', (e) => {
        let query = new URLSearchParams({
            'site_asset_uuid' : site_asset_uuid.val(),
            'maintenance_type_uuid' : maintenance_type_filter.val(),
            'maintenance_date_range' : maintenance_date_filter.val()
        }).toString()
        location.href = '/maintenance-schedule/download-pdf?' + query
    })

    function fetchData () {
        let query = new URLSearchParams({
            'maintenance_type_uuid' : maintenance_type_filter.val(),
            'maintenance_date_range' : maintenance_date_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/asset/'+site_asset_uuid.val()+'/history/grid?' + query,
            column : [
                { title: "Site", data: 'site.name' },
                {
                    title: "Tanggal & Waktu Maintenance",
                    data: 'datetime',
                    defaulContent: '-',
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Jenis Maintenance", data: 'maintenance_type.name' },
                { title: "Aset", data: 'assets' },
                { title: "Teknisi", data: 'technicians', defaultContent: "-" },
                { title: "Manager", data: 'manager' },
                { title: "Status", data: 'maintenance_status' },
            ],
            fnRowCallback : function( row, data, dataIndex){
                if( data.is_date_passed_by == 1){
                    $(row).addClass('bg-danger');
                }
            }
        })
    }
})
