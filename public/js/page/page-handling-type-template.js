$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const site_filter = $('#site-filter')
    const asset_category_filter = $('#asset-category-filter')
    const asset_sub_category_filter = $('#asset-sub-category-filter')

    fetchData()

    site_filter.on('change', function () {
        fetchData()
    })

    asset_category_filter.on('change', function () {
        fetchData()
    })

    asset_sub_category_filter.on('change', function () {
        fetchData()
    })
    function fetchData () {
        let query = new URLSearchParams({
            'site_uuid' : site_filter.val(),
            'asset_category_uuid' : asset_category_filter.val(),
            'asset_sub_category_uuid' : asset_sub_category_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/handling-type-template/grid?' + query,
            column : [
                { title: "Name Template", data: 'name',defaultContent: "" },
                { title: "Site", data: 'site.name',defaultContent: "" },
                { title: "Category", data: 'asset_category.name',defaultContent: "" },
                { title: "Sub Category", data: 'asset_sub_category.name',defaultContent: "" },
                { title: "Kode", data: 'code' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/handling-type-template/'
    })
})
