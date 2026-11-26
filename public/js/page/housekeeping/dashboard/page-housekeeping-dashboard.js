$(function () {
    'use strict';

    const site_select = $('.site-select')
    const area_location_select = $('.area-location-select')
    const area_select = $('.area-select')

    // Chart 1: Housekeeping Per Upkeep Selesai
    const housekeeping_upkeep_filter = $('#housekeeping-upkeep-filter')
    const housekeeping_upkeep_site_filter = $('#housekeeping-upkeep-site-filter')
    const housekeeping_upkeep_tahun_filter = $('#housekeeping-upkeep-tahun-filter')
    const housekeeping_upkeep_group_filter = $('.housekeeping-upkeep-group-filter')
    const housekeeping_upkeep_date_filter = $('#housekeeping-upkeep-date-filter')
    const display_housekeeping_upkeep_date_filter = $('.display-housekeeping-upkeep-date-filter')
    const housekeeping_upkeep_area_location_filter = $('#housekeeping-upkeep-area-location-filter')
    const housekeeping_upkeep_area_filter = $('#housekeeping-upkeep-area-filter')

    // Chart 3: Total Complaint
    const total_complaint_filter = $('#total-complaint-filter')
    const total_complaint_site_filter = $('#total-complaint-site-filter')
    const total_complaint_tahun_filter = $('#total-complaint-tahun-filter')
    const total_complaint_group_filter = $('.total-complaint-group-filter')
    const total_complaint_date_filter = $('#total-complaint-date-filter')
    const display_total_complaint_date_filter = $('.display-total-complaint-date-filter')
    const total_complaint_area_location_filter = $('#total-complaint-area-location-filter')
    const total_complaint_area_filter = $('#total-complaint-area-filter')

    // Chart 4: Total Check Up
    const total_checkup_filter = $('#total-checkup-filter')
    const total_checkup_site_filter = $('#total-checkup-site-filter')
    const total_checkup_tahun_filter = $('#total-checkup-tahun-filter')
    const total_checkup_group_filter = $('.total-checkup-group-filter')
    const total_checkup_date_filter = $('#total-checkup-date-filter')
    const display_total_checkup_date_filter = $('.display-total-checkup-date-filter')
    const total_checkup_area_location_filter = $('#total-checkup-area-location-filter')
    const total_checkup_area_filter = $('#total-checkup-area-filter')

    // Table: Housekeeping Statistics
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
    housekeeping_upkeep_filter.val('month').trigger('change')
    total_complaint_filter.val('month').trigger('change')
    total_checkup_filter.val('month').trigger('change')

    // Initial load
    housekeepingPerUpkeepSelesai()
    totalComplaint()
    totalCheckUp()
    housekeepingStatistics()
    siteImageSizes()

    // Event listeners for Chart 1
    housekeeping_upkeep_group_filter.on('change', function (e) {
        if (housekeeping_upkeep_filter.val() == 'day')
            display_housekeeping_upkeep_date_filter.removeClass('display-none')
        else
            display_housekeeping_upkeep_date_filter.addClass('display-none')
        housekeepingPerUpkeepSelesai()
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
    total_checkup_group_filter.on('change', function (e) {
        if (total_checkup_filter.val() == 'day')
            display_total_checkup_date_filter.removeClass('display-none')
        else
            display_total_checkup_date_filter.addClass('display-none')
        totalCheckUp()
    })

    // Event listeners for Table: Housekeeping Statistics
    statistic_table_group_filter.on('change', function (e) {
        housekeepingStatistics()
    })

    function housekeepingPerUpkeepSelesai() {
        $('#chart1').empty()
        let query = new URLSearchParams({
            filter_type: housekeeping_upkeep_filter.val(),
            site_uuid: housekeeping_upkeep_site_filter.val(),
            date_range: calibrateUnix(housekeeping_upkeep_date_filter.val()),
            year: housekeeping_upkeep_tahun_filter.val(),
            area_location_uuid: housekeeping_upkeep_area_location_filter.val(),
            area_uuid: housekeeping_upkeep_area_filter.val()
        }).toString()
        $.ajax({
            url: '/housekeeping/dashboard/chart-one?' + query,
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
            url: '/housekeeping/dashboard/chart-two?' + query,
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

    function totalCheckUp() {
        $('#chart3').empty()
        let query = new URLSearchParams({
            filter_type: total_checkup_filter.val(),
            site_uuid: total_checkup_site_filter.val(),
            date_range: calibrateUnix(total_checkup_date_filter.val()),
            year: total_checkup_tahun_filter.val(),
            area_location_uuid: total_checkup_area_location_filter.val(),
            area_uuid: total_checkup_area_filter.val()
        }).toString()
        $.ajax({
            url: '/housekeeping/dashboard/chart-three?' + query,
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

    function housekeepingStatistics() {
        const datatable = $('#datatable-dashboard')

        const query = new URLSearchParams({
            month_int: month_filter.val(),
            filter_type: category_filter.val(),
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/dashboard/statistics?' + query,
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
            url: '/housekeeping/dashboard/site-image-sizes',
            column: [
                { title: "Site Name", data: 'name' },
                { title: "Upkeep Report Image Size", data: 'upkeep_report_image' },
                { title: "Upkeep Complaint Image Size", data: 'upkeep_complaint_image' },
                { title: "Housekeeping Complaint Image Size", data: 'housekeeping_complaint_image' },
                { title: "Housekeeping Incident Image Size", data: 'housekeeping_incident_image' },
            ]
        }, false)
    }

    function getHousekeepingAreaLocation(areaLocationSelect, site_uuid) {
        $select2ListData({
            html: areaLocationSelect,
            rowDataFormat: function (dt) {
                return { id: dt.uuid, text: dt.name };
            },
            fetchData: { urlString: '/housekeeping/master-data/area/location/list', queryData: { site_uuid: site_uuid } }
        })
    }

    function getHousekeepingArea(areaSelect, area_location_uuid) {
        $select2ListData({
            html: areaSelect,
            rowDataFormat: function (dt) {
                return { id: dt.uuid, text: dt.name };
            },
            fetchData: { urlString: '/housekeeping/master-data/area/list', queryData: { area_location_uuid: area_location_uuid } }
        })
    }

    site_select.on('change', function (e) {
        const areaLocationSelect = $(this).closest('.group-filter-container').find('.area-location-select');
        getHousekeepingAreaLocation(areaLocationSelect, $(this).val());
    })

    area_location_select.on('change', function (e) {
        const areaSelect = $(this).closest('.group-filter-container').find('.area-select');
        getHousekeepingArea(areaSelect, $(this).val());
    })
})
