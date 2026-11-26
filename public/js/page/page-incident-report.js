$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const incidet_report_date_filter = $('#incident-report-date-filter')
    const site_filter = $('#site-filter')
    const site_asset_filter = $('#site-asset-filter')
    const group_filter = $('.group-filter')


    const filter_type = $('#filter-type')

    const form_date_filter = $('#form-date-filter')
    const form_month_filter = $('#form-month-filter')
    const form_year_filter = $('#form-year-filter')

    const month_filter = $('#month-filter')
    const year_filter = $('#year-filter')

    filter_type.on('change', function (e) {
        e.preventDefault()
        form_date_filter.addClass('display-none')
        form_month_filter.addClass('display-none')
        form_year_filter.addClass('display-none')
        if (this.value == 'day') {
            form_date_filter.removeClass('display-none')
        } else {
            form_year_filter.removeClass('display-none')
            if (this.value == 'month') {
                form_month_filter.removeClass('display-none')
            }
        }
    })
    fetchData()

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    // download_pdf.on('click', function (e) {
    //     e.preventDefault()
    //     let query = new URLSearchParams({
    //         'technician_uuid' : technician_uuid.val(),
    //         'filter_type' : filter_type.val(),
    //         'maintenance_date_range' : calibrateUnix(date_filter.val()),
    //         'month' : month_filter.val(),
    //         'year' : year_filter.val()
    //     }).toString()
    //     location.href='/user/'+technician_uuid.val()+'/technician-performance/download-pdf?'+query

    // })

    function fetchData () {
        let query = new URLSearchParams({
            incident_report_date_range : calibrateUnix(incidet_report_date_filter.val()),
            filter_type : filter_type.val(),
            month : month_filter.val(),
            year : year_filter.val(),
            site_uuid : site_filter.val(),
            site_asset_uuid : site_asset_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/incident-report/grid?'+query,
            column : [
                {
                    title: 'Kejadian',
                    data: 'incident'
                },
                {
                    title: "Tanggal",
                    data: 'datetime',
                    defaulContent: '-',
                    render: function (data) {
                        return moment.unix(data).format("dddd DD/MM/YYYY H:m:s")
                    }
                },
                {
                    title: "Aset",
                    data: "site_asset.name"
                },
                {
                    title: "Lokasi",
                    data: "site_asset.site.name"
                },
                {
                    title: "Teknisi",
                    data: "technician.name"
                },
                {
                    title: "Manager",
                    data: "manager_name",
                    defaulContent: "-"
                },
                {
                    title: "Status",
                    data: "status"
                },
            ]
        })
    }

    $('#datatable').on('click', '.approve-btn', function(e) {
        e.preventDefault();

        let url = $(this).data('url');

        if (confirm('Anda yakin ingin approve laporan ini?')) {
            
            $.ajax({
                url: url,
                type: 'PUT',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), 
                    _method: 'PUT'
                },
                success: function(response) {
                    $('#datatable').DataTable().ajax.reload();
                    
                    alert('Laporan berhasil diapprove.');
                },
                error: function(xhr) {
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                    console.error(xhr.responseText);
                }
            });
        }
    });

    datatableHandleDelete({
        html: datatable,
        url : '/incident-report/'
    })

})
