$(function () {
    'use strict';
    //init variable
    const activities_datatable = $('#activities-datatable')
    const upkeep_area_uuid = $('#upkeep-area-uuid').val()
    const download_pdf = $("#download-pdf");
    const download_excel = $("#download-excel");

    const path = window.location.pathname;
    const parts = path.split('/');
    const upkeep_schedule_uuid = parts[3];

    if (upkeep_area_uuid && upkeep_area_uuid !== '') {
        fetchActivitiesData()
    }

    download_pdf.on('click', function (e) {
        e.preventDefault()
        location.href=`housekeeping/upkeep-schedule/${upkeep_schedule_uuid}/upkeep-area-detail/${upkeep_area_uuid}/download-pdf`
    })

    download_excel.on('click', function (e) {
        e.preventDefault()
        location.href=`housekeeping/upkeep-schedule/${upkeep_schedule_uuid}/upkeep-area-detail/${upkeep_area_uuid}/download-excel`
    })

    function fetchActivitiesData () {
        datatableHandleFetchData({
            html: activities_datatable,
            url: '/api/housekeeping/upkeep-area-detail/' + upkeep_area_uuid + '/activities',
            serverSide: false,
            searching: false,
            moreOptions: {
                order: [[1, 'desc']],
            },
            column : [
                { title: "Activity", data: 'activity_name' },
                {
                    title: "Time",
                    data: 'activity_time',
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Status", data: 'status' },
                { title: "Notes", data: 'notes', defaultContent: "-" },
            ]
        })
    }
})
