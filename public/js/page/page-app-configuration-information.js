$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')

    datatableHandleFetchData({
        html: datatable,
        url: '/app-config/grid',
        column : [
            { title: "Name", data: 'name' },
            ]
    })

})
