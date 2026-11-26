$(function () {
    'use strict';

    const datatable = $('#datatable')
    const site_filter = $('#site-filter')

    fetchData()

    site_filter.on('change', function () {
        fetchData()
    })

    function fetchData() {
        let query = new URLSearchParams({
            site_uuid : site_filter.val(),
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/security/guest-book/visitor-card/grid?'+query,
            column: [
                { title: "Site", data: 'site.name' },
                { title: "Card Type", data: 'card_type' },
                { title: "Card Number", data: 'card_number' },
                { title: "Download Count", data: 'download_count' },
            ]
        })
    }

    $(document).on('click', '.btn-download-refresh', function() {
        setTimeout(function() {
            location.reload();
        }, 500); 
    });



    datatableHandleDelete({
        html: datatable,
        url: '/security/guest-book/visitor-card/'
    })
});