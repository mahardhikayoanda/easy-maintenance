$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const attendance_date_filter = $('#attendance-date-filter')
    const group_filter = $('.group-filter')
    const modal_detail_attendance = $('.modal-detail-attendance')
    const download_excel = $('#download-excel')
    const technician_filter = $('#technician-filter')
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
            user_uuid : technician_filter.val()
        }).toString()
        location.href = '/attendance/download-report?' + query
    })

    datatable.on('click', 'tbody .attendance-detail', function (e) {
        e.preventDefault();
        ajaxJsonGet({
            url: "/attendance/"+this.value+"/detail",
            data: {},
            callback: function (res) {
                console.log("🚀 ~ res:", res)
                $('#schedule-detail').text("Schedule: "+ moment.unix(res.absent_schedule).format("DD/MM/YYYY") + ", " + res.work_hour + " working hour")

                $('#checkin-time').text(res.absent_in ? moment.unix(res.absent_in).format("DD/MM/YYYY HH:mm:ss") : '-')
                $('#checkin-detail').text( "lat:"+res.latitude_in+",lng:"+res.longitude_in+",timezone:"+res.timezone_in )
                $('#checkin-location').text( res.current_location_in )
                $('#img-checkin').attr('src', null)
                if (res.selfie_in && res.selfie_in.url) {
                    $('#img-checkin').attr('src', res.selfie_in.url)
                }
                $('#checkout-time').text( res.absent_out ? moment.unix(res.absent_out).format("DD/MM/YYYY HH:mm:ss") : '-')
                $('#checkout-detail').text( "lat:"+res.latitude_out+",lng:"+res.longitude_out+",timezone:"+res.timezone_out )
                $('#checkout-location').text( res.current_location_out )
                $('#img-checkout').attr('src', null)
                if (res.selfie_out && res.selfie_out.url) {
                    $('#img-checkout').attr('src', res.selfie_out.url)
                }
                modal_detail_attendance.modal('show')
            }
        })
    })

    function fetchData () {

        let query = new URLSearchParams({
            user_uuid : technician_filter.val(),
            filter_type : filter_type.val(),
            attendance_date_range : calibrateUnix(attendance_date_filter.val()),
            month : month_filter.val(),
            year : year_filter.val(),
            site_uuid : site_filter.val()
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/attendance/grid?'+query,
            column : [
                { title: "User", data: 'user.name' },
                {
                    title: "Tanggal",
                    data: 'absent_schedule',
                    defaulContent: '-',
                    render: function (data) {
                        if (data!=null)
                        return moment.unix(data).format("DD/MM/YYYY")
                        else
                        return "-"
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
                    render: function (data) {
                        if (data!=null)
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                        else
                        return "-"
                    }
                },

                {
                    title: "Absen Keluar",
                    data: 'absent_out',
                    defaulContent: '-',
                    render: function (data) {
                        if (data!=null)
                        return moment.unix(data).format("DD/MM/YYYY HH:mm:ss")
                        else
                        return "-"
                    }
                },
                { title: "Working Hour", data: 'work_hour' },
                // {
                //     title: "Status",
                //     data: 'status',
                //     defaulContent: '-',
                //     fnRowCallback : function( row, data, dataIndex){
                //         if( data.status === "Belum absen"){
                //             $(row).addClass('bg-danger');
                //         }
                //     }
                // },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset-brand/'
    })

})
