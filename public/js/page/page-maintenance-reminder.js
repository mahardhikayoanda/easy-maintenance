$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')

    const group_filter = $('.group-filter')
    const site_filter = $('#site-filter')
    const site_asset_filter = $('#site-asset-filter')
    const reminder_type_filter = $('#reminder-type-filter')
    const reminder_date_filter = $('#reminder-date-filter')

    const filter_type = $('#filter-type')

    const form_date_filter = $('#form-date-filter')
    const form_month_filter = $('#form-month-filter')
    const form_year_filter = $('#form-year-filter')

    const date_filter = $('#date-filter')
    const month_filter = $('#month-filter')
    const year_filter = $('#year-filter')

    fetchData()

    group_filter.on('change', (e) => {
        e.preventDefault()
        fetchData()
    })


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

    reminder_date_filter.on('change', (e) => {
        fetchData()
    })

    site_filter.on('change', function (e) {
        e.preventDefault()
        let data = $select2ListData({
            html: site_asset_filter,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData : {
                urlString: '/asset/get',
                queryData: {
                    site_uuid: this.value
                }
            }
        })
    });

    function fetchData () {
        let query = new URLSearchParams({
            'site_uuid' : site_filter.val(),
            'site_asset_uuid' : site_asset_filter.val(),
            'reminder_type_uuid' : reminder_type_filter.val(),
            'reminder_date_range' : calibrateUnix(reminder_date_filter.val()),
            'filter_type' : filter_type.val(),
            'month' : month_filter.val(),
            'year' : year_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/maintenance-reminder/grid?'+query,
            column : [
                { title: "no", data: 'reminder_no' },
                { title: "Title", data: 'title' },
                {
                    title: "Reminder Date",
                    data: 'reminder_date',
                    defaulContent: '-',
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY")
                    }
                },
                { title: "Reminder Type", data: 'reminder_type.name' },
                { title: "Site", data: 'site.name' },
                { title: "Created By", data: 'created_by' },
                { title: "Asset", data: 'site_asset.name' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/maintenance-reminder/'
    })
})
