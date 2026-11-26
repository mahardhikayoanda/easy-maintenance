$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const group_filter = $('.group-filter')
    const site_filter = $('#site-filter')
    const maintenance_type_filter = $('#maintenance-type-filter')
    const maintenance_date_filter = $('#maintenance-date-filter')
    const asset_category_filter = $('#asset-category-filter')
    const maintenance_status_filter = $('#maintenance-status-filter')
    const is_ganti_sparepart_filter = $('#is-ganti-sparepart-filter')
    const download_pdf = $('#download-pdf')

    const filter_type = $('#filter-type')

    const form_date_filter = $('#form-date-filter')
    const form_month_filter = $('#form-month-filter')
    const form_year_filter = $('#form-year-filter')

    const month_filter = $('#month-filter')
    const year_filter = $('#year-filter')

    const delete_by_date_range = $('#delete-by-date-range')
    const delete_by_date_range_confirm = $('#delete-by-date-range-confirm')
    const preview_delete_count = $('#preview-delete-count')
    const maintenance_delete_date_range = $('#maintenance-delete-date-range')
    const delete_site_filter = $('#delete-site-filter')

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
            'maintenance_type_uuid' : maintenance_type_filter.val(),
            'filter_type' : filter_type.val(),
            'maintenance_date_range' : calibrateUnix(maintenance_date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val(),
        }).toString()
        // location.href = '/maintenance-schedule/download-pdf?' + query
        location.href = '/maintenance-schedule/download-list-maintenance-pdf?' + query
    })

    function fetchData () {

        let query = new URLSearchParams({
            'site_uuid' : site_filter.val(),
            'maintenance_type_uuid' : maintenance_type_filter.val(),
            'filter_type' : filter_type.val(),
            'maintenance_date_range' : calibrateUnix(maintenance_date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val(),
            'asset_category_uuid' : asset_category_filter.val(),
            'status' : maintenance_status_filter.val(),
            'is_ganti_sparepart' : is_ganti_sparepart_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/maintenance-schedule/grid?' + query,
            moreOptions: {
                order: [[7, 'desc']],
            },
            column : [
                { title: "Site", data: 'site.name' },
                {
                    title: "Tanggal & Waktu Maintenance",
                    data: 'datetime',
                    defaulContent: '-',
                    render: function (data) {
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                    }
                },
                { title: "Jenis Maintenance", data: 'maintenance_type.name' },
                { title: "Aset", data: 'assets' },
                { title: "Teknisi", data: 'technicians', defaultContent: "-" },
                { title: "Manager", data: 'manager' },
                { title: "Status", data: 'maintenance_status' },
                { title: "Created At", data: 'created_at' },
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
        url : '/maintenance-schedule/'
    })

    delete_by_date_range.on('click', (e) => {
        e.preventDefault()
        $('#delete-by-date-range-modal').modal('show')
    })

    preview_delete_count.on('click', (e) => {
        e.preventDefault()

        const dateRange = maintenance_delete_date_range.val().split(' to ');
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
            url: '/maintenance-schedule/get-delete-count-by-date-range',
            data: {
                start_datetime: dayjs.unix(dateRange[0]).startOf('day').unix(),
                end_datetime: dayjs.unix(dateRange[1]).endOf('day').unix(),
                sites : [site]
            },
            callback: function(data) {
                if (data.success) {
                    const { schedules_count, titles_count, total_count } = data.data;
                    Swal.fire({
                        icon: 'info',
                        title: 'Preview Delete Count',
                        html: `
                            <div class="text-left">
                                <p><strong>Records to be deleted:</strong></p>
                                <ul>
                                    <li>Maintenance Schedules: <strong>${schedules_count}</strong></li>
                                    <li>Maintenance Titles: <strong>${titles_count}</strong></li>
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

        const dateRange = maintenance_delete_date_range.val().split(' to ');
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
            url : '/maintenance-schedule/delete-by-date-range',
            data : {
                start_datetime : dayjs.unix(dateRange[0]).startOf('day').unix(),
                end_datetime : dayjs.unix(dateRange[1]).endOf('day').unix(),
                sites : [site]
            },
            callback : function(data) {
                if (data.success) {
                    $('#delete-by-date-range-modal').modal('hide')
                    
                    // Show detailed success message with counts
                    let message = data.message;
                    if (data.data && data.data.total_deleted !== undefined) {
                        const { deleted_schedules_count, deleted_titles_count, total_deleted } = data.data;
                        message = `Successfully deleted ${deleted_schedules_count} maintenance schedules and ${deleted_titles_count} maintenance titles.\nTotal deleted: ${total_deleted} records`;
                    }
                    
                    // Show success alert with detailed information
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
