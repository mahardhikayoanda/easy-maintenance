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
            url: '/asset-brand/grid?'+query,
            column : [
                { title: "Logo Merk", data: 'profile_picture' },
                { title: "Kategori", data: 'name' },
                { title: "Kode", data: 'code' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset-brand/'
    })

})
