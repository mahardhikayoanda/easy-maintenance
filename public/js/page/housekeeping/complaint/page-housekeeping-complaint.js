$(function () {
    'use strict';

    // init variable (follow shared table pattern)
    const datatable = $('#datatable')
    const group_filter = $('.group-filter')
    const site_filter = $('#site-filter')
    const complaint_date_filter = $('#complaint-date-filter')
    const status_filter = $('#status-filter')
    const source_filter = $('#source-filter')

    const filter_type = $('#filter-type')

    const form_date_filter = $('#form-date-filter')
    const form_month_filter = $('#form-month-filter')
    const form_year_filter = $('#form-year-filter')

    const month_filter = $('#month-filter')
    const year_filter = $('#year-filter')

    filter_type.on('change', function (e) {
        e.preventDefault()
        form_date_filter.addClass('display-none')
        form_month_filter.addClass('display-none')
        form_year_filter.addClass('display-none')
        if (this.value == 'day') {
            form_date_filter.removeClass('display-none')
        } else {
            form_year_filter.removeClass('display-none')
            if (this.value == 'month') {
                form_month_filter.removeClass('display-none')
            }
        }
    })

    fetchData()

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    // ensure individual filters trigger fetch without button
    site_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })
    status_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })
    source_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })
    complaint_date_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })
    month_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })
    year_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    function fetchData () {
        const filterTypeVal = filter_type.val() || ''
        const monthVal = month_filter.val() || ''
        const yearVal = year_filter.val() || ''
        const siteVal = site_filter.val() || ''
        const statusVal = status_filter.val() || ''
        const sourceVal = source_filter.val() || ''
        const dateRangeVal = calibrateUnix(complaint_date_filter.val() || '')

        let query = new URLSearchParams({
            'complaint_date_range': dateRangeVal,
            'filter_type' : filterTypeVal,
            'month' : monthVal,
            'year' : yearVal,
            'site_uuid': siteVal,
            'status' : statusVal,
            'source' : sourceVal
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/complaint/grid?'+query,
            column : [
                {
                    title: "Complaint Date",
                    data: 'datetime',
                    defaulContent: '-',
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Complaint Number", data: 'complaint_number' },
                { title: "Area", data: 'area.name' },
                { title: "Applicant Info", data: 'applicant_info' },
                { title: "Problem Detail", data: 'problem_detail' },
                { title: "Manager", data: 'manager_name', defaulContent: "-" },
                { title: "Source", data: 'source_name', defaulContent: "-" },
                { 
                    title: "Status",
                    data: 'status_name',
                    render:  function (data) {
                        return `<b>${data}</b>`
                    }
                },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/housekeeping/complaint/'
    })

})
