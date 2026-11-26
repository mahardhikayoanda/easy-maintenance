$(function () {
    'use strict';
    const jumlah_merk = $('#jumlah_merk')
    const jumlah_aset = $('#jumlah_aset')
    const teknisi_maintenance_selesai_filter = $('#teknisi-maintenance-selesai-filter')
    const teknisi_maintenance_selesai_site_filter = $('#teknisi-maintenance-selesai-site-filter')
    const teknisi_maintenance_selesai_tahun_filter = $('#teknisi-maintenance-selesai-tahun-filter')
    const teknisi_maintenance_selesai_group_filter = $('.teknisi-maintenance-selesai-group-filter')
    const teknisi_maintenance_selesai_date_filter = $('#teknisi-maintenance-selesai-date-filter')
    const teknisi_maintenance_selesai_asset_category_filter= $('#teknisi-maintenance-selesai-asset-category-filter')
    const display_teknisi_maintenance_selesai_date_filter = $('.display-teknisi-maintenance-selesai-date-filter')

    const total_jadwal_kerja_site_filter = $('#total-jadwal-kerja-site-filter')
    const total_jadwal_kerja_filter = $('#total-jadwal-kerja-filter')
    const total_jadwal_kerja_tahun_filter = $('#total-jadwal-kerja-tahun-filter')
    const total_jadwal_kerja_group_filter = $('.total-jadwal-kerja-group-filter')
    const total_jadwal_kerja_date_filter = $('#total-jadwal-kerja-date-filter')
    const display_total_jadwal_kerja_date_filter = $('.display-total-jadwal-kerja-date-filter')

    const total_komplain_site_filter = $('#total-komplain-site-filter')
    const total_komplain_filter = $('#total-komplain-filter')
    const total_komplain_tahun_filter = $('#total-komplain-tahun-filter')
    const total_komplain_group_filter = $('.total-komplain-group-filter')
    const total_komplain_date_filter = $('#total-komplain-date-filter')
    const display_total_komplain_date_filter = $('.display-total-komplain-date-filter')

    const jumlah_aset_site_filter = $('#jumlah-aset-site-filter')
    const jumlah_merk_site_filter = $('#jumlah-merk-site-filter')

    var first_load_chart_one = 0
    var chart1
    var first_load_chart_two = 0
    var chart2
    var first_load_chart_three = 0
    var chart3

    teknisi_maintenance_selesai_filter.val('month').trigger('change')
    total_jadwal_kerja_filter.val('month').trigger('change')
    total_komplain_filter.val('month').trigger('change')

    totalMerk()
    totalASet()
    teknisiMaintenanceSelesaiFilter()
    totalJadwalKerja()
    totalKomplain()

    jumlah_aset_site_filter.on('change', function (e) {
        totalASet()
    })

    jumlah_merk_site_filter.on('change', function (e) {
        totalMerk()
    })

    teknisi_maintenance_selesai_group_filter.on('change', function (e) {
        if (teknisi_maintenance_selesai_filter.val() == 'day')
        display_teknisi_maintenance_selesai_date_filter.removeClass('display-none')
        else
        display_teknisi_maintenance_selesai_date_filter.addClass('display-none')
        teknisiMaintenanceSelesaiFilter()
    })

    total_jadwal_kerja_group_filter.on('change', function (e) {
        if (total_jadwal_kerja_filter.val() == 'day')
        display_total_jadwal_kerja_date_filter.removeClass('display-none')
        else
        display_total_jadwal_kerja_date_filter.addClass('display-none')
        totalJadwalKerja()

    })

    total_komplain_group_filter.on('change', function (e) {

        if (total_komplain_filter.val() == 'day')
        display_total_komplain_date_filter.removeClass('display-none')
        else
        display_total_komplain_date_filter.addClass('display-none')
        totalKomplain()
     });

    function teknisiMaintenanceSelesaiFilter () {
        $('#chart1').empty()
        let query = new URLSearchParams({
            filter_type: teknisi_maintenance_selesai_filter.val(),
            site_uuid: teknisi_maintenance_selesai_site_filter.val(),
            date_range : calibrateUnix(teknisi_maintenance_selesai_date_filter.val()),
            year: teknisi_maintenance_selesai_tahun_filter.val(),
            asset_category_uuid: teknisi_maintenance_selesai_asset_category_filter.val()
        }).toString()
        $.ajax({
            url: '/dashboard/chart-one?'+query,
            dataType:'json',
            async:true,
            type:'get',
            processData: false,
            contentType: false,
            success: function( res ) {
                res = res.data
                var options = {
                    chart: {
                        type: 'bar',
                        height: '400',
                        stacked: true,
                        events: {
                          click: function(event, chartContext, config) {
                           location.href="/maintenance-schedule"
                            // The last parameter config contains additional information like `seriesIndex` and `dataPointIndex` for cartesian charts
                          }
                        }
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
                }else {
                    chart1.updateOptions({
                        xaxis: options.xaxis,
                    })
                    chart1.updateSeries(options.series)
                }
            },
        });
    }

    function totalJadwalKerja () {
        $('#chart2').empty()
        let query = new URLSearchParams({
            filter_type: total_jadwal_kerja_filter.val(),
            site_uuid: total_jadwal_kerja_site_filter.val(),
            date_range : calibrateUnix(total_jadwal_kerja_date_filter.val()),
            year: total_jadwal_kerja_tahun_filter.val(),
        }).toString()
        $.ajax({
            url: '/dashboard/chart-two?'+query,
            dataType:'json',
            async:true,
            type:'get',
            processData: false,
            contentType: false,
            success: function( res ) {
                res = res.data
                var options = {
                    chart: {
                        type: 'line',
                        height: '400',
                        events: {
                          click: function(event, chartContext, config) {
                           location.href="/maintenance-schedule"
                            // The last parameter config contains additional information like `seriesIndex` and `dataPointIndex` for cartesian charts
                          }
                        }
                    },
                    colors: ['#0a6ebd'],
                    series: res.series,
                    xaxis: {
                        categories: res.categories
                    }
                }
                if (first_load_chart_two == 0) {
                    chart2 = new ApexCharts(document.querySelector("#chart2"), options);
                    chart2.render();
                    first_load_chart_two++
                }else {
                    chart2.updateOptions({
                        xaxis: options.xaxis,
                    })
                    chart2.updateSeries(options.series)
                }

            },
        });
    }

    function totalKomplain () {
        $('#chart3').empty()
        let query = new URLSearchParams({
            filter_type: total_komplain_filter.val(),
            site_uuid: total_komplain_site_filter.val(),
            date_range : calibrateUnix(total_komplain_date_filter.val()),
            year: total_komplain_tahun_filter.val(),
        }).toString()

        $.ajax({
            url: '/dashboard/chart-three?'+query,
            dataType:'json',
            async:true,
            type:'get',
            processData: false,
            contentType: false,
            success: function( res ) {
                res = res.data
                var options = {
                    chart: {
                        type: 'line',
                        height: '400',
                        events: {
                          click: function(event, chartContext, config) {
                           location.href="/maintenance-schedule"
                            // The last parameter config contains additional information like `seriesIndex` and `dataPointIndex` for cartesian charts
                          }
                        }
                    },
                    colors: ['#0a6ebd'],
                    series: res.series,
                    xaxis: {
                        categories: res.categories
                    }
                }
                if (first_load_chart_three == 0) {
                    chart3 = new ApexCharts(document.querySelector("#chart3"), options);
                    chart3.render();
                    first_load_chart_three++
                }else {
                    chart3.updateOptions({
                        xaxis: options.xaxis,
                    })
                    chart3.updateSeries(options.series)
                }

            },
        });
    }

    function totalMerk () {
        let query = new URLSearchParams({
            site_uuid:jumlah_merk_site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: jumlah_merk,
            url: '/dashboard/total-merk?'+query,
            column : [
            { title: "Nama", data: 'name' },
            { title: "Jumlah", data: 'count' },
            ],
            serverSide :false
        },false)
    }

    function totalASet () {
        let query = new URLSearchParams({
            site_uuid:jumlah_aset_site_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: jumlah_aset,
            url: '/dashboard/total-aset?'+query,
            column : [
            { title: "Nama", data: 'name' },
            { title: "Jumlah", data: 'count' },
            ],
            serverSide :false
        },false)
    }

})
