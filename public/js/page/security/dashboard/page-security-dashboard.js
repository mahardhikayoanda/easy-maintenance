$(function () {
    'use strict';

    const site_select = $('.site-select')
    const area_location_select = $('.area-location-select')
    const area_select = $('.area-select')

    // Chart 1: Security Per Patrol Selesai
    const security_patrol_filter = $('#security-patrol-filter')
    const security_patrol_site_filter = $('#security-patrol-site-filter')
    const security_patrol_tahun_filter = $('#security-patrol-tahun-filter')
    const security_patrol_group_filter = $('.security-patrol-group-filter')
    const security_patrol_date_filter = $('#security-patrol-date-filter')
    const display_security_patrol_date_filter = $('.display-security-patrol-date-filter')
    const security_patrol_area_location_filter = $('#security-patrol-area-location-filter')
    const security_patrol_area_filter = $('#security-patrol-area-filter')

    // // Chart 2: Total Patrol Schedule
    // const total_patrol_filter = $('#total-patrol-filter')
    // const total_patrol_site_filter = $('#total-patrol-site-filter')
    // const total_patrol_tahun_filter = $('#total-patrol-tahun-filter')
    // const total_patrol_group_filter = $('.total-patrol-group-filter')
    // const total_patrol_date_filter = $('#total-patrol-date-filter')
    // const display_total_patrol_date_filter = $('.display-total-patrol-date-filter')
    // const total_patrol_area_location_filter = $('#total-patrol-area-location-filter')
    // const total_patrol_area_filter = $('#total-patrol-area-filter')

    // Chart 2: Total Complaint
    const total_complaint_filter = $('#total-complaint-filter')
    const total_complaint_site_filter = $('#total-complaint-site-filter')
    const total_complaint_tahun_filter = $('#total-complaint-tahun-filter')
    const total_complaint_group_filter = $('.total-complaint-group-filter')
    const total_complaint_date_filter = $('#total-complaint-date-filter')
    const display_total_complaint_date_filter = $('.display-total-complaint-date-filter')
    const total_complaint_area_location_filter = $('#total-complaint-area-location-filter')
    const total_complaint_area_filter = $('#total-complaint-area-filter')

    // Chart 3: Total Visitor
    const total_visitor_filter = $('#total-visitor-filter')
    const total_visitor_site_filter = $('#total-visitor-site-filter')
    const total_visitor_tahun_filter = $('#total-visitor-tahun-filter')
    const total_visitor_group_filter = $('.total-visitor-group-filter')
    const total_visitor_date_filter = $('#total-visitor-date-filter')
    const display_total_visitor_date_filter = $('.display-total-visitor-date-filter')
    const total_visitor_area_location_filter = $('#total-visitor-area-location-filter')
    const total_visitor_area_filter = $('#total-visitor-area-filter')

    // Table: Security Statistics
    const month_filter = $('#month-filter')
    const category_filter = $('#category-filter')
    const statistic_table_group_filter = $('.statistic-table-group-filter')

    var first_load_chart_one = 0
    var chart1
    var first_load_chart_two = 0
    var chart2
    var first_load_chart_three = 0
    var chart3

    // Set default values
    security_patrol_filter.val('month').trigger('change')
    total_complaint_filter.val('month').trigger('change')
    total_visitor_filter.val('month').trigger('change')

    // Initial load
    securityPerPatrolSelesai()
    totalComplaint()
    totalVisitor()
    securityStatistics()
    siteImageSizes()

    // Event listeners for Chart 1
    security_patrol_group_filter.on('change', function (e) {
        if (security_patrol_filter.val() == 'day')
            display_security_patrol_date_filter.removeClass('display-none')
        else
            display_security_patrol_date_filter.addClass('display-none')
        securityPerPatrolSelesai()
    })

    // Event listeners for Chart 3
    total_complaint_group_filter.on('change', function (e) {
        if (total_complaint_filter.val() == 'day')
            display_total_complaint_date_filter.removeClass('display-none')
        else
            display_total_complaint_date_filter.addClass('display-none')
        totalComplaint()
    })

    // Event listeners for Chart 4
    total_visitor_group_filter.on('change', function (e) {
        if (total_visitor_filter.val() == 'day')
            display_total_visitor_date_filter.removeClass('display-none')
        else
            display_total_visitor_date_filter.addClass('display-none')
        totalVisitor()
    })

    // Event listeners for Table: Security Statistics
    statistic_table_group_filter.on('change', function (e) {
        securityStatistics()
    })

    function securityPerPatrolSelesai() {
        $('#chart1').empty()
        let query = new URLSearchParams({
            filter_type: security_patrol_filter.val(),
            site_uuid: security_patrol_site_filter.val(),
            date_range: calibrateUnix(security_patrol_date_filter.val()),
            year: security_patrol_tahun_filter.val(),
            area_location_uuid: security_patrol_area_location_filter.val(),
            area_uuid: security_patrol_area_filter.val()
        }).toString()
        $.ajax({
            url: '/security/dashboard/chart-one?' + query,
            dataType: 'json',
            async: true,
            type: 'get',
            processData: false,
            contentType: false,
            success: function (res) {
                res = res.data
                var options = {
                    chart: {
                        type: 'bar',
                        height: '400',
                        stacked: true
                    },
                    colors: ["#D90429", "#F79F1F", "#FFC300", "#4CAF50", "#00A6FB", "#2F52E0", "#7209B7"],
                    series: res.series,
                    xaxis: {
                        categories: res.categories
                    }
                }
                if (first_load_chart_one == 0) {
                    chart1 = new ApexCharts(document.querySelector("#chart1"), options);
                    chart1.render();
                    first_load_chart_one++
                } else {
                    chart1.updateOptions({
                        xaxis: options.xaxis,
                    })
                    chart1.updateSeries(options.series)
                }
            },
        });
    }

    function totalComplaint() {
        $('#chart2').empty()
        let query = new URLSearchParams({
            filter_type: total_complaint_filter.val(),
            site_uuid: total_complaint_site_filter.val(),
            date_range: calibrateUnix(total_complaint_date_filter.val()),
            year: total_complaint_tahun_filter.val(),
            area_location_uuid: total_complaint_area_location_filter.val(),
            area_uuid: total_complaint_area_filter.val()
        }).toString()
        $.ajax({
            url: '/security/dashboard/chart-two?' + query,
            dataType: 'json',
            async: true,
            type: 'get',
            processData: false,
            contentType: false,
            success: function (res) {
                res = res.data
                var options = {
                    chart: {
                        type: 'line',
                        height: '400'
                    },
                    colors: ['#0a6ebd', '#4CAF50', '#D90429', '#F79F1F'],
                    series: res.series,
                    xaxis: {
                        categories: res.categories
                    }
                }
                if (first_load_chart_two == 0) {
                    chart2 = new ApexCharts(document.querySelector("#chart2"), options);
                    chart2.render();
                    first_load_chart_two++
                } else {
                    chart2.updateOptions({
                        xaxis: options.xaxis,
                    })
                    chart2.updateSeries(options.series)
                }
            },
        });
    }

    function totalVisitor() {
        $('#chart3').empty()
        let query = new URLSearchParams({
            filter_type: total_visitor_filter.val(),
            site_uuid: total_visitor_site_filter.val(),
            date_range: calibrateUnix(total_visitor_date_filter.val()),
            year: total_visitor_tahun_filter.val(),
            area_location_uuid: total_visitor_area_location_filter.val(),
            area_uuid: total_visitor_area_filter.val()
        }).toString()
        $.ajax({
            url: '/security/dashboard/chart-three?' + query,
            dataType: 'json',
            async: true,
            type: 'get',
            processData: false,
            contentType: false,
            success: function (res) {
                res = res.data
                var options = {
                    chart: {
                        type: 'line',
                        height: '400'
                    },
                    colors: ['#0a6ebd', '#4CAF50'],
                    series: res.series,
                    xaxis: {
                        categories: res.categories
                    }
                }
                if (first_load_chart_three == 0) {
                    chart3 = new ApexCharts(document.querySelector("#chart3"), options);
                    chart3.render();
                    first_load_chart_three++
                } else {
                    chart3.updateOptions({
                        xaxis: options.xaxis,
                    })
                    chart3.updateSeries(options.series)
                }
            },
        });
    }

    function securityStatistics() {
        const datatable = $('#datatable-dashboard')

        const query = new URLSearchParams({
            month_int: month_filter.val(),
            filter_type: category_filter.val(),
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/security/dashboard/statistics?' + query,
            serverSide: false,
            column: [
                { title: "Name", data: 'name' },
                { title: "Category", data: 'category' },
                { title: "Jumlah", data: 'count' }
            ]
        }, false)
    }

    function siteImageSizes() {
        const table = $('#site-image-size-table');

        datatableHandleFetchData({
            html: table,
            serverSide: false,
            url: '/security/dashboard/site-image-sizes',
            column: [
                { title: "Site Name", data: 'name' },
                { title: "Patrol Report Image Size", data: 'patrol_report_image' },
                { title: "Patrol Complaint Image Size", data: 'patrol_complaint_image' },
                { title: "Security Complaint Image Size", data: 'security_complaint_image' },
                { title: "Security Incident Image Size", data: 'security_incident_image' },
                { title: "Visitor Image Size", data: 'visitor_image' },
            ]
        }, false)
    }

    function getSecurityAreaLocation(areaLocationSelect, site_uuid) {
        $select2ListData({
            html: areaLocationSelect,
            rowDataFormat: function (dt) {
                return { id: dt.uuid, text: dt.name };
            },
            fetchData: { urlString: '/security/master-data/area/location/list', queryData: { site_uuid: site_uuid } }
        })
    }

    function getSecurityArea(areaSelect, area_location_uuid) {
        $select2ListData({
            html: areaSelect,
            rowDataFormat: function (dt) {
                return { id: dt.uuid, text: dt.name };
            },
            fetchData: { urlString: '/security/master-data/area/list', queryData: { area_location_uuid: area_location_uuid } }
        })
    }

    site_select.on('change', function (e) {
        const areaLocationSelect = $(this).closest('.group-filter-container').find('.area-location-select');
        getSecurityAreaLocation(areaLocationSelect, $(this).val());
    })

    area_location_select.on('change', function (e) {
        const areaSelect = $(this).closest('.group-filter-container').find('.area-select');
        getSecurityArea(areaSelect, $(this).val());
    })
})
