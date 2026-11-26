$(function () {
    'use strict';
    const datatable = $('#datatable')
    const scheduleUuid = typeof upkeep_schedule_uuid !== 'undefined' ? upkeep_schedule_uuid : window.location.pathname.split('/')[3]

    fetchData()

    function fetchData () {
        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/upkeep-schedule/' + scheduleUuid + '/upkeep-area-detail/grid',
            moreOptions: {
                order: [[0, 'desc']],
            },
            column : [
                { title: "Area", data: 'area' },
                {
                    title: "Tanggal & Waktu Upkeep",
                    data: 'datetime',
                    defaultContent: "-",
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Status", data: 'upkeep_status' },
            ],
            fnRowCallback : function( row, data, dataIndex){
                if( data.is_date_passed_by == 1){
                    $(row).addClass('bg-danger');
                }
            }
        })
    }
})

$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const upkeep_schedule_uuid = window.location.pathname.split('/')[3]

    fetchData()

    function fetchData () {
        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/upkeep-schedule/' + upkeep_schedule_uuid + '/upkeep-area-detail/grid',
            moreOptions: {
                order: [[0, 'desc']],
            },
            column : [
                { title: "Area", data: 'area' },
                {
                    title: "Tanggal & Waktu Upkeepi",
                    data: 'datetime',
                    defaultContent: "-",
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Status", data: 'upkeep_status' },
            ],
            fnRowCallback : function( row, data, dataIndex){
                if( data.is_date_passed_by == 1){
                    $(row).addClass('bg-danger');
                }
            }
        })
    }
})
