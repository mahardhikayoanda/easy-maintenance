$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const asset_category_filter = $('#asset-category-filter')
    const asset_sub_category_filter = $('#asset-sub-category-filter')

    fetchData()

    asset_category_filter.on('change', function () {
        fetchData()
    })

    asset_sub_category_filter.on('change', function () {
        fetchData()
    })

    function fetchData () {
        let query = new URLSearchParams({
            asset_category_uuid : asset_category_filter.val(),
            asset_sub_category_uuid : asset_sub_category_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/maintenance-asset-handling-type/grid?'+query,
            column : [
                { title: "Nama Penanganan", data: 'name' },
                { title: "UOM", data: 'unit_of_measure' },
                { title: "Kategori", data: 'asset_category.name' },
                { title: "Sub Kategori", data: 'asset_sub_category' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/maintenance-asset-handling-type/'
    })

})
