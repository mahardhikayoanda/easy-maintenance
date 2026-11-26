$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const asset_category_filter = $('#asset-category-filter')

    fetchData()

    asset_category_filter.on('change', function () {
        fetchData()
    })


    function fetchData () {

        let query = new URLSearchParams({
            'asset_category_uuid' : asset_category_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/asset-sub-category/grid?'+query,
            column : [
                { title: "Sub Kategori", data: 'name' },
                { title: "kategori", data: 'asset_category.name' },
                { title: "Kode", data: 'code' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset-sub-category/'
    })
})
