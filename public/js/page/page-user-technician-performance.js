$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const filter_type = $('#filter-type')
    const technician_uuid = $('#technician_uuid')

    const group_filter = $('.group-filter')

    const form_date_filter = $('#form-date-filter')
    const form_month_filter = $('#form-month-filter')
    const form_year_filter = $('#form-year-filter')

    const date_filter = $('#date-filter')
    const month_filter = $('#month-filter')
    const year_filter = $('#year-filter')

    const download_pdf = $('#download-pdf')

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
            'technician_uuid' : technician_uuid.val(),
            'filter_type' : filter_type.val(),
            'maintenance_date_range' : calibrateUnix(date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val()
        }).toString()
        location.href='/user/'+technician_uuid.val()+'/technician-performance/download-pdf?'+query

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
            'technician_uuid' : technician_uuid.val(),
            'filter_type' : filter_type.val(),
            'maintenance_date_range' : calibrateUnix(date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/maintenance-schedule/grid?' + query,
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
            'technician_uuid' : technician_uuid.val(),
            'filter_type' : filter_type.val(),
            'maintenance_date_range' : calibrateUnix(date_filter.val()),
            'month' : month_filter.val(),
            'year' : year_filter.val()
        }).toString()

        const test = 68;

        ajaxJsonGet({
            url: '/user/'+technician_uuid.val()+'/technician-performance/statistic?'+query,
            data: {},
            callback: function (res) {
                $('#schedule-new').text(res.data.schedule.baru)
                $('#schedule-ongoing').text(res.data.schedule.berjalan)
                $('#schedule-approval').text(res.data.schedule.approval)
                $('#schedule-pending').text(res.data.schedule.tunda)
                $('#schedule-done').text(res.data.schedule.selesai)
                $('#schedule-total').text(res.data.schedule.total)
                $('#schedule-total-lama-pengerjaan').text(parseMinutesToHours(res.data.schedule.total_lama_pengerjaan))

                $('#complaint-new').text(res.data.complaint.baru)
                $('#complaint-ongoing').text(res.data.complaint.berjalan)
                $('#complaint-approval').text(res.data.complaint.approval)
                $('#complaint-pending').text(res.data.complaint.tunda)
                $('#complaint-done').text(res.data.complaint.selesai)
                $('#complaint-total').text(res.data.complaint.total)
                $('#complaint-total-lama-pengerjaan').text(parseMinutesToHours(res.data.complaint.total_lama_pengerjaan))
            }
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/user/'
    })

})
