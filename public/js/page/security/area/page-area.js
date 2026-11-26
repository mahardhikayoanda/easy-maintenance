$(function () {
    'use strict';

    const datatable = $('#datatable')
    const area_location_filter = $('#area-location-filter')

    fetchData()

    area_location_filter.on('change', function () {
        fetchData()
    })

    function fetchData() {
        let query = new URLSearchParams({
            area_location_uuid : area_location_filter.val(),
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/security/master-data/area/grid?'+query,
            column: [
                { title: "Area Name", data: 'name' },
                { title: "Area Location", data: 'area_location_name', defaultContent: "-" },
                { title: "Code", data: 'code' },
                { title: "Description", data: 'description', defaultContent: "-" },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url: '/security/master-data/area/'
    })
});