$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const status_filter = $('#status-filter')

    const group_filter = $('.grou-fiilter')

    fetchData()

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    function fetchData () {
        let query = new URLSearchParams({
            status : status_filter.val(),
        }).toString()
        
        datatableHandleFetchData({
            html: datatable,
            url: '/security/master-data/check-up-item/grid?'+query,
            column : [
                { title: "Title", data: 'title', defaultContent: "-" },
                { title: "Kode", data: 'code', defaultContent: "-" },
                { 
                    title: "Keterangan", 
                    data: 'description',
                    defaultContent: "-"
                },
                {
                    title: "Kondisi",
                    data: 'check_up_item_conditions',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row) {
                        return data.map(condition => `<span class="badge badge-light border">${condition.condition}</span>`).join(' ');
                    }
                },
                { 
                    title: "Status", 
                    data: 'status',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row) {
                        if (data === 'active') {
                            return '<span class="badge badge-primary">Active</span>';
                        } else if (data === 'inactive') {
                            return '<span class="badge badge-secondary">Inactive</span>';
                        }
                        return '<span class="badge badge-secondary">Unknown</span>';
                    }
                },
                // { data: 'action', name: 'action', title: 'Action', orderable: false, searchable: false }
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/security/master-data/check-up-item/'
    })

});

