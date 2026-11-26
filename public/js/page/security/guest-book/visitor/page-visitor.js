$(function () {
    'use strict';

    const datatable = $('#datatable')
    const visitor_date_filter = $('#visitor-date-filter')
    const site_filter = $('#site-filter')
    const visitor_status_filter = $('#visitor-status-filter')
    const download_visitor_report = $('#download-visitor-report')
    const download_visitor_report_with_image = $('#download-visitor-report-with-image')

    fetchData()

    site_filter.on('change', function () {
        fetchData()
    })

    visitor_date_filter.on('change', function () {
        fetchData()
    })

    visitor_status_filter.on('change', function () {
        fetchData()
    })

    download_visitor_report.on('click', function () {
        let query = new URLSearchParams({
            visitor_date_range : visitor_date_filter.val(),
            site_uuid : site_filter.val(),
            visitor_status : visitor_status_filter.val()
        }).toString()
        window.open("/security/guest-book/visitor/download-visitor-report?"+query)
    })

    download_visitor_report_with_image.on('click', function () {
        let query = new URLSearchParams({
            visitor_date_range : visitor_date_filter.val(),
            site_uuid : site_filter.val(),
            visitor_status : visitor_status_filter.val()
        }).toString()
        window.open("/security/guest-book/visitor/download-visitor-report-with-image?"+query)
    })

    function fetchData() {
        let query = new URLSearchParams({
            visitor_date_range : visitor_date_filter.val(),
            site_uuid : site_filter.val(),
            visitor_status : visitor_status_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/security/guest-book/visitor/grid?'+query,
            column: [
                { title: "Date", data: 'visit_date' },
                { title: "Site", data: 'visitor_card.site.name' },
                { title: "Guest Informations", data: 'guest_informations' },
                { title: "Visit Details", data: 'visit_details' },
                // { title: "Visitor Record", data: 'visit_record'},
                { title: "Status", data: 'status' },
                // { title: "Notes", data: 'notes', defaultContent: '-', className: 'text-wrap width-100' },
            ],
        })
    }
});