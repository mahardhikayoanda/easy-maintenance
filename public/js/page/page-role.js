$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')

    datatableHandleFetchData({
        html: datatable,
        url: '/role/grid',
        column : [
            { title: "Role", data: 'name' },
            { title: "Kode", data: 'code' },
            { title: "Deskripsi", data: 'description' },
            ]
    })

    datatableHandleDelete({
        html: datatable,
        url : '/role/'
    })
})
