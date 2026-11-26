$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const role_filter = $('#role-filter')


    fetchData()

    role_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    function fetchData () {
        let query = new URLSearchParams({
            role_uuid : role_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/user/grid?'+query,
            column : [
                { width: "15%",title: "Foto Profil", data: 'profile_picture' },
                { title: "Nama", data: 'name' },
                { title: "Jabatan", data: 'position' },
                { title: "Email", data: 'email' },
                { title: "Nomor HP", data: 'phone_number' },
                { title: "Role", data: 'user_role.role.name' , defaultContent: '-' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/user/'
    })

})
