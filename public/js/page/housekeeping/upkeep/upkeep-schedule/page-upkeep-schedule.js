$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const group_filter = $('.group-filter')
    const site_filter = $('#site-filter')
    const upkeep_type_filter = $('#upkeep-type-filter')
    const upkeep_date_filter = $('#upkeep-date-filter')
    const upkeep_status_filter = $('#upkeep-status-filter')

    const filter_type = $('#filter-type')

    const form_date_filter = $('#form-date-filter')
    const form_month_filter = $('#form-month-filter')
    const form_year_filter = $('#form-year-filter')

    const month_filter = $('#month-filter')
    const year_filter = $('#year-filter')

    const delete_by_date_range = $('#delete-by-date-range')
    const delete_by_date_range_confirm = $('#delete-by-date-range-confirm')
    const preview_delete_count = $('#preview-delete-count')
    const upkeep_schedule_delete_date_range = $('#upkeep-schedule-delete-date-range')
    const download_pdf = $('#download-pdf')
    const delete_site_filter = $('#delete-site-filter')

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


    download_pdf.on('click', (e) => {
        let query = new URLSearchParams({
            'site_uuid' : site_filter.val(),
            'upkeep_type_uuid' : upkeep_type_filter.val(),
            'filter_type' : filter_type.val(),
            'upkeep_date_range' : calibrateUnix(upkeep_date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val(),
        }).toString()
        // location.href = '/upkeep-schedule/download-pdf?' + query
        location.href = '/housekeeping/upkeep-schedule/download-list-upkeep-pdf?' + query
    })

    function fetchData () {
        let query = new URLSearchParams({
            'site_uuid' : site_filter.val(),
            'upkeep_type_uuid' : upkeep_type_filter.val(),
            'filter_type' : filter_type.val(),
            'upkeep_date_range' : getDateRange(upkeep_date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val(),
            'status' : upkeep_status_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/upkeep-schedule/grid?' + query,
            moreOptions: {
                order: [[7, 'desc']],
            },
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
                {
                    title: "Created At",
                    data: 'created_at',
                    defaultContent: "-",
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
            ],
            fnRowCallback : function( row, data, dataIndex){
                if( data.is_date_passed_by == 1){
                    $(row).addClass('bg-danger');
                }
            }
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/housekeeping/upkeep-schedule/'
    })

    delete_by_date_range.on('click', (e) => {
        e.preventDefault()
        $('#delete-by-date-range-modal').modal('show')
    })

    preview_delete_count.on('click', (e) => {
        e.preventDefault()

        const dateRange = upkeep_schedule_delete_date_range.val().split(' to ');
        const site = delete_site_filter.val()

        if (!dateRange[0] || !site) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please select a date range and site first',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (dateRange.length == 1) {
            dateRange.push(dateRange[0]);
        }

        ajaxJsonGet({
            url: '/housekeeping/upkeep-schedule/get-delete-count-by-date-range',
            data: {
                start_datetime: dayjs.unix(dateRange[0]).startOf('day').unix(),
                end_datetime: dayjs.unix(dateRange[1]).endOf('day').unix(),
                sites : [site]
            },
            callback: function(data) {
                if (data.success) {
                    const { schedules_count, total_count, titles_count } = data.data;
                    Swal.fire({
                        icon: 'info',
                        title: 'Preview Delete Count',
                        html: `
                            <div class="text-left">
                                <p><strong>Records to be deleted:</strong></p>
                                <ul>
                                    <li>Upkeep Titles: <strong>${titles_count}</strong></li>
                                </ul>
                                <ul>
                                    <li>Upkeep Schedules: <strong>${schedules_count}</strong></li>
                                </ul>
                                <p><strong>Total: ${total_count} records</strong></p>
                            </div>
                        `,
                        confirmButtonText: 'OK'
                    });
                }
            }
        })
    })

    delete_by_date_range_confirm.on('click', (e) => {
        e.preventDefault()

        const dateRange = upkeep_schedule_delete_date_range.val().split(' to ');
        const site = delete_site_filter.val()

        if (!dateRange[0] || !site) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please select a date range and site first',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (dateRange.length == 1) {
            dateRange.push(dateRange[0]);
        }

        $ajaxJsonDelete({
            url : '/housekeeping/upkeep-schedule/delete-by-date-range',
            data : {
                start_datetime : dayjs.unix(dateRange[0]).startOf('day').unix(),
                end_datetime : dayjs.unix(dateRange[1]).endOf('day').unix(),
                sites : [site]
            },
            callback : function(data) {
                if (data.success) {
                    $('#delete-by-date-range-modal').modal('hide')
                    
                    let message = data.message;
                    if (data.data && data.data.total_deleted !== undefined) {
                        const { deleted_schedules_count, total_deleted, deleted_titles_count } = data.data;
                        message = `Successfully deleted ${deleted_titles_count} upkeep titles. \n ${deleted_schedules_count} upkeep schedules.\nTotal deleted: ${total_deleted} records`;
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Deletion Complete',
                        text: message,
                        confirmButtonText: 'OK'
                    });
                    
                    fetchData()
                }
            }
        })
    })
})
