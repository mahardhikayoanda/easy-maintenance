$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const site_filter = $('#site-filter')

    const group_filter = $('.grou-fiilter')

    fetchData()

    site_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    function fetchData () {
        let query = new URLSearchParams({
            site_uuid : site_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/area/grid?'+query,
            column : [
                { title: "Site", data: 'site.name', defaultContent: "-" },
                { title: "Area", data: 'name' },
                { title: "Code", data: 'code' },
                { title: "Detail", data: 'detail_location' },
                { title: "Jumlah Asset", data: 'count_asset' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/area/'
    })

})
