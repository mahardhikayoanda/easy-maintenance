$(function () {
    'use strict';
    //init variable
    const activities_datatable = $('#activities-datatable')
    const patrol_area_uuid = $('#patrol-area-uuid').val()
    const download_pdf = $('#download-pdf')
    const download_excel = $('#download-excel')

    const path = window.location.pathname;
    const parts = path.split('/');
    const patrol_schedule_uuid = parts[3];

    if (patrol_area_uuid && patrol_area_uuid !== '') {
        fetchActivitiesData()
    }

    download_pdf.on('click', function (e) {
        e.preventDefault()
        location.href="/security/patrol-schedule/"+patrol_schedule_uuid+"/patrol-area-detail/"+patrol_area_uuid+"/download-pdf"
    })

    download_excel.on('click', function (e) {
        e.preventDefault()
        location.href="/security/patrol-schedule/"+patrol_schedule_uuid+"/patrol-area-detail/"+patrol_area_uuid+"/download-excel"
    })

    function fetchActivitiesData () {
        datatableHandleFetchData({
            html: activities_datatable,
            url: '/security/patrol-area-detail/' + patrol_area_uuid + '/activities',
            serverSide: false,
            searching: false,
            moreOptions: {
                order: [[1, 'desc']],
            },
            column : [
                { title: "Activity", data: 'activity_name', width: '40%' },
                {
                    title: "Time",
                    data: 'activity_time',
                    render: function (data) {
                        return moment(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { 
                    title: "Status",
                    data: 'status',
                    render: function (data) {
                        const color = data == 'Completed' ? 'success' : 'warning';
                        return `<div class="badge bg-${color}">${data}</div>`
                    }
                 },
                { title: "Notes", data: 'notes', defaultContent: "-", width: '30%' },
            ]
        }, false)
    }
})
