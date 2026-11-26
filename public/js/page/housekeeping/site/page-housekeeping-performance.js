$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const filter_type = $('#filter-type')
    const housekeeping_uuid = $('#housekeeping_uuid')

    const group_filter = $('.group-filter')

    const form_date_filter = $('#form-date-filter')
    const form_month_filter = $('#form-month-filter')
    const form_year_filter = $('#form-year-filter')

    const date_filter = $('#date-filter')
    const month_filter = $('#month-filter')
    const year_filter = $('#year-filter')

    const download_pdf = $('#download-pdf')

    const getDateRange = (val) => {
        const dateRange = calibrateUnix(val).split(' to ')

        dateRange[0] = dayjs.unix(dateRange[0]).startOf('day').unix();
        if (dateRange.length > 1) {
            dateRange[1] = dayjs.unix(dateRange[1]).endOf('day').unix()
            return dateRange[0] + ' to ' + dateRange[1]
        } else {
            return dateRange[0] + ' to ' + dayjs.unix(dateRange[0]).endOf('day').unix()
        }
    }

    fetchData()
    statistic()

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
        statistic()
    })

    download_pdf.on('click', function (e) {
        e.preventDefault()
        let query = new URLSearchParams({
            'housekeeping_uuid' : housekeeping_uuid.val(),
            'filter_type' : filter_type.val(),
            'upkeep_date_range' : getDateRange(date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val()
        }).toString()
        location.href='/housekeeping/site/housekeeping-performance/'+housekeeping_uuid.val()+'/download-pdf?'+query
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

    function fetchData () {
        let query = new URLSearchParams({
            'housekeeping_uuid' : housekeeping_uuid.val(),
            'filter_type' : filter_type.val(),
            'upkeep_date_range' : getDateRange(date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/upkeep-schedule/grid?' + query,
            column : [
                { title: "Site", data: 'site' },
                {
                    title: "Tanggal & Waktu Upkeep",
                    data: 'datetime',
                    defaulContent: '-',
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Jenis Upkeep", data: 'upkeep_type', defaultContent: "-" },
                { title: "Area", data: 'areas', defaultContent: "-" },
                { title: "Housekeeping", data: 'housekeepings', defaultContent: "-" },
                { title: "Status", data: 'status', defaultContent: "-" },
                { title: "Manager", data: 'manager', defaultContent: "-" }, 
            ],
            fnRowCallback : function( row, data, dataIndex){
                if( data.is_date_passed_by == 1){
                    $(row).addClass('bg-danger');
                }
            }
        })
    }

    function parseMinutesToHours (minutes) {
        const hours = Math.floor(minutes / 60);
        const remainingMinutes = minutes % 60;

        if (hours > 0) {
            return `${hours} jam ${remainingMinutes} menit`;
        } else {
            return `${remainingMinutes} menit`;
        }
    }

    function statistic () {
        let query = new URLSearchParams({
            'housekeeping_uuid' : housekeeping_uuid.val(),
            'filter_type' : filter_type.val(),
            'upkeep_date_range' : getDateRange(date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val()
        }).toString()

        ajaxJsonGet({
            url: '/housekeeping/site/housekeeping-performance/'+housekeeping_uuid.val()+'/statistic?'+query,
            data: {},
            callback: function (res) {
                $('#schedule-total-task').text(res.data.schedule.total_task)
                $('#schedule-finished-task').text(res.data.schedule.finished_task)
                $('#schedule-ontime-rate').text(res.data.schedule.ontime_schedule_rate)
                $('#schedule-average-duration').text(parseMinutesToHours(res.data.schedule.average_schedule_duration))

                $('#complaint-total-task').text(res.data.complaint.total_task)
                $('#complaint-finished-task').text(res.data.complaint.finished_task)
            }
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/housekeeping/upkeep-schedule/'
    })

})


