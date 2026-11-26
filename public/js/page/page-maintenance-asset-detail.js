$(function () {
    'use strict';
    //init variable
    const asset_filter = $('#asset-filter')
    const maintenance_schedule_uuid = $('#maintenance-schedule-uuid')
    const download_pdf = $('#download-pdf')
    const download_excel = $('#download-excel')
    const maintenance_asset_uuid = $('#maintenance-asset-uuid')

    asset_filter.on('change', function (e) {
        e.preventDefault()
        location.href="/maintenance-schedule/"+maintenance_schedule_uuid.val()+"/maintenance-asset-detail/"+maintenance_asset_uuid.val()
    })

    download_pdf.on('click', function (e) {
        e.preventDefault()
        location.href="/maintenance-schedule/"+maintenance_schedule_uuid.val()+"/maintenance-asset-detail/"+maintenance_asset_uuid.val()+"/download-pdf"
    })

    download_excel.on('click', function (e) {
        e.preventDefault()
        location.href="/maintenance-schedule/"+maintenance_schedule_uuid.val()+"/maintenance-asset-detail/"+maintenance_asset_uuid.val()+"/download-excel"
    })

})
