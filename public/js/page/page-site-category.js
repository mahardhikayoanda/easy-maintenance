$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')

    fetchData()

    function fetchData () {
        let query = new URLSearchParams({
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/site-category/grid?'+query,
            column : [
                { title: "Kategori", data: 'name' },
                { title: "Kode", data: 'code' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/site-category/'
    })
})
