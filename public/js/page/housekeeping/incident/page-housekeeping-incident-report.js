$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const incident_report_date_filter = $('#incident-report-date-filter')
    const site_filter = $('#site-filter')
    const area_location_filter = $('#area-location-filter')
    const area_filter = $('#area-filter')
    const group_filter = $('.group-filter')

    fetchData()

    site_filter.on('change', function (e) {
    area_location_filter.val(null).trigger('change');
    area_filter.val(null).trigger('change');

        if ($(this).val() != '') {
            getHousekeepingAreaLocation($(this).val());
        }
    })

    area_location_filter.on('change', function(e) {
        area_filter.val(null).trigger('change'); 

        if ($(this).val() != '') {
            getHousekeepingArea($(this).val());
        }
    });

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    function fetchData () {
        let query = new URLSearchParams({
            incident_report_date_range : calibrateUnix(incident_report_date_filter.val()),
            site_uuid : site_filter.val(),
            area_location_uuid : area_location_filter.val(),
            area_uuid : area_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/incident-report/grid?'+query,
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
                    title: "Incident Location",
                    data: "incident_location"
                },
                {
                    title: "Housekeeper",
                    data: "housekeeper.name"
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

    function getHousekeepingAreaLocation (site_uuid) {
        $select2ListData({
            html: area_location_filter,
            rowDataFormat:function (dt) {
                return {
                    id: dt.uuid,
                    text:dt.name
                }
            },
            fetchData : {
                urlString: '/housekeeping/incident-report/get-area-location',
                queryData: {
                    site_uuid: site_uuid
                }
            }
        })
    }

    function getHousekeepingArea (area_location_uuid) {
        $select2ListData({
            html: area_filter,
            rowDataFormat:function (dt) {
                return {
                    id: dt.uuid,
                    text:dt.name
                }
            },
            fetchData : {
                urlString: '/housekeeping/incident-report/get-area',
                queryData: {
                    area_location_uuid: area_location_uuid
                }
            }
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
        url : '/housekeeping/incident-report/'
    })

})
