$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')

    const site_filter = $('#site-filter')
    const asset_category_filter = $('#asset-category-filter')
    const asset_sub_category_filter = $('#asset-sub-category-filter')
    const asset_brand_filter = $('#asset-brand-filter')
    const export_asset = $('#export_asset')
    const group_filter = $('.group-filter')
    fetchData()

    group_filter.on('change', function () {
        fetchData()
    })



    asset_category_filter.on('change', function (e) {
        e.preventDefault()
        let data = $select2ListData({
            html: asset_sub_category_filter,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData : {
                urlString: '/asset-sub-category/get',
                queryData: {
                    asset_category_uuid: this.value
                }
            }
        })
    });

    export_asset.on('click', function () {
        const isHadValue = !!site_filter.val() || !!asset_category_filter.val() || !!asset_sub_category_filter.val() || !!asset_brand_filter.val();

        const isValid = validateFormWithOptions([
            { name: 'site_uuid', message: "Salah satu filter harus diisi", validate: () => isHadValue },
            { name: 'asset_category_uuid', message: "Salah satu filter harus diisi", validate: () => isHadValue },
            { name: 'asset_sub_category_uuid', message: "Salah satu filter harus diisi", validate: () => isHadValue },
            { name: 'asset_brand_uuid', message: "Salah satu filter harus diisi", validate: () => isHadValue }
        ])

        if (!isValid.isValid) {
            return;
        }

        let query = new URLSearchParams({
            'site_uuid' : site_filter.val(),
            'asset_category_uuid' : asset_category_filter.val(),
            'asset_sub_category_uuid' : asset_sub_category_filter.val(),
            'asset_brand_uuid' : asset_brand_filter.val()
        }).toString()
        location.href = "/asset/export?"+query
        let timerInterval
    })


    function fetchData () {
        let query = new URLSearchParams({
            'site_uuid' : site_filter.val(),
            'asset_category_uuid' : asset_category_filter.val(),
            'asset_sub_category_uuid' : asset_sub_category_filter.val(),
            'asset_brand_uuid' : asset_brand_filter.val()
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/asset/grid?'+query,
            column : [
                { title: "Nama", data: 'name' },
                { title: "Tipe", data: 'asset_type' },
                { title: "Lokasi", data: 'asset_location' },
                { title: "Site", data: 'site.name' },
                { title: "Kategori", data: 'asset_category_name' },
                { title: "Sub Kategori", data: 'asset_sub_category_name' },
                { title: "Merk", data: 'asset_brand_name' },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset/'
    })
})
