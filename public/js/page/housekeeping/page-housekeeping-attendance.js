$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const attendance_date_filter = $('#attendance-date-filter')
    const group_filter = $('.group-filter')
    const modal_detail_attendance = $('.modal-detail-attendance')
    const download_excel = $('#download-excel')
    const housekeeping_filter = $('#housekeeping-filter')
    const site_filter = $('#site-filter')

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
    group_filter.on('change', function () {
        fetchData()
    });

    download_excel.on('click', (e) => {
        let query = new URLSearchParams({
            filter_type : filter_type.val(),
            attendance_date_range : calibrateUnix(attendance_date_filter.val()),
            month : month_filter.val(),
            year : year_filter.val(),
            housekeeping_uuid : housekeeping_filter.val()
        }).toString()
        location.href = '/housekeeping/attendance-report/download-report?' + query
    })

    datatable.on('click', 'tbody .attendance-detail', function (e) {
        e.preventDefault();
        ajaxJsonGet({
            url: "/housekeeping/attendance-report/"+this.value+"/detail",
            data: {},
            callback: function (res) {
                $('#schedule-detail').text("Housekeeping: " + res.housekeeping.name)

                $('#checkin-time').text(res.created_at && res.type.value === 'check_in' ? moment.unix(res.created_at).format("DD/MM/YYYY HH:mm:ss") : '-')
                $('#checkin-detail').text( "lat:"+res.latitude+",lng:"+res.longitude )
                $('#checkin-location').text( res.location || '-' )
                $('#img-checkin').attr('src', null)
                if (res.housekeeping && res.housekeeping.photo) {
                    $('#img-checkin').attr('src', res.housekeeping.photo.url)
                }
                
                // For check out, we need to find the corresponding checkout record
                $('#checkout-time').text('-')
                $('#checkout-detail').text('-')
                $('#checkout-location').text('-')
                $('#img-checkout').attr('src', '/img/no_picture.png')
                
                modal_detail_attendance.modal('show')
            }
        })
    })

    function fetchData () {

        let query = new URLSearchParams({
            housekeeping_uuid : housekeeping_filter.val(),
            filter_type : filter_type.val(),
            attendance_date_range : calibrateUnix(attendance_date_filter.val()),
            month : month_filter.val(),
            year : year_filter.val(),
            site_uuid : site_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/attendance-report/grid?'+query,
            column : [
                { title: "Housekeeping", data: 'housekeeping.name' },
                {
                    title: "Tanggal",
                    data: 'created_at',
                    defaulContent: '-',
                    render: function (data) {
                        if (data!=null && data != '') {
                            return moment(data).format("DD/MM/YYYY")
                        } else {
                            return "-"
                        }
                    }
                },
                {
                    title: "Site",
                    data: 'site_name',
                    defaulContent: '-',
                    render: function (data) {
                        return `
                        <div class="d-flex flex-column">
                            ${data.map(site => `<span>- ${site}</span>`).join('')}
                        </div>
                        `
                    }
                },
                {
                    title: "Absen Masuk",
                    data: 'absent_in',
                    defaulContent: '-',
                    render: function (data, type, row) {
                        if (data!=null && data != '') {
                            return moment(data).format("DD/MM/YYYY HH:mm:ss")
                        } else {
                            return "-"
                        }
                    }
                },
                {
                    title: "Absen Keluar",
                    data: 'absent_out',
                    defaulContent: '-',
                    render: function (data, type, row) {
                        if (data!=null && data != '') {
                            return moment(data).format("DD/MM/YYYY HH:mm:ss")
                        } else {
                            return "-"
                        }
                    }
                },
                { title: "Working Hour", data: 'work_hour' },
            ]
        }, false)
    }

    datatableHandleDelete({
        html: datatable,
        url : '/housekeeping/attendance-report/'
    })

})

