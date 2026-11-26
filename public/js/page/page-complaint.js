$(function () {
    'use strict';
    //init variable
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

    function fetchData () {
        let query = new URLSearchParams({
            'complaint_date_range': calibrateUnix(complaint_date_filter.val()),
            'filter_type' : filter_type.val(),
            'month' : month_filter.val(),
            'year' : year_filter.val(),
            'site_uuid': site_filter.val(),
            'status' : status_filter.val(),
            'source' : source_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/complaint/grid?'+query,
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
                { title: "Asset", data: 'site_asset.name' },
                { title: "Applicant Info", data: 'applicant_info' },
                { title: "Problem Detail", data: 'problem_detail' },
                { title: "Manager", data: 'manager_name', defaulContent: "-" },
                { title: "Source", data: 'source_name', defaulContent: "-" },
                { title: "Status", data: 'status_name' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/complaint/'
    })

})
