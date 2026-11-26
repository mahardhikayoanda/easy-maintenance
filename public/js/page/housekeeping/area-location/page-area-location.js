$(function () {
    'use strict';

    const datatable = $('#datatable')
    const site_filter = $('#site-filter')

    fetchData()

    site_filter.on('change', function () {
        fetchData()
    })

    function fetchData() {
        let query = new URLSearchParams({
            site_uuid : site_filter.val(),
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/master-data/area/location/grid?'+query,
            column: [
                { title: "Site", data: 'site_name', defaultContent: "-" },
                { title: "Area Location Name", data: 'name' },
                { title: "Code", data: 'code' },
                { title: "Description", data: 'description', defaultContent: "-" },
                { title: "Area Count", data: 'areas_count', defaultContent: "0" },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url: '/housekeeping/master-data/area/location/'
    })
});
