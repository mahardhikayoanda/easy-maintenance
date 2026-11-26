$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const patrol_schedule_uuid = window.location.pathname.split('/')[3]

    fetchData()

    function fetchData () {
        datatableHandleFetchData({
            html: datatable,
            url: '/security/patrol-schedule/' + patrol_schedule_uuid + '/patrol-area-detail/grid',
            moreOptions: {
                order: [[0, 'desc']],
            },
            column : [
                { title: "Area", data: 'area' },
                {
                    title: "Tanggal & Waktu Patroli",
                    data: 'datetime',
                    defaultContent: "-",
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Status", data: 'patrol_status' },
            ],
            fnRowCallback : function( row, data, dataIndex){
                if( data.is_date_passed_by == 1){
                    $(row).addClass('bg-danger');
                }
            }
        })
    }
})
