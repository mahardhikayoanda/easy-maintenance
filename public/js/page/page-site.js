$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')

    const site_category_filter = $('#site-category-filter')
    fetchData()

    site_category_filter.on('change', function () {
        fetchData()
    })

    function fetchData () {
        let query = new URLSearchParams({
            'site_category_uuid' : site_category_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/site/grid?'+query,
            column : [
                { title: "Foto Site", data: 'profile_picture' },
                { title: "Site", data: 'name' },
                { title: "Alamat", data: 'address' },
                { title: "Kategori Site", data: 'site_category.name' },
                { title: "Kode", data: 'code' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/site/'
    })
})
