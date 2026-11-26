$(function () {
    'use strict';
    //init variable
    const area_uuid = $('#area_uuid')

    const datatable = $('#datatable')
    const site_filter = $('#site-filter')

    const group_filter = $('.group-filter')

    const asset_category_filter = $('#asset-category-filter')
    const asset_sub_category_filter = $('#asset-sub-category-filter')

    const site_asset_uuid = $('#site-asset-uuid')
    const add_area_site_asset = $('#add-area-site-asset')
    const modal_area_site_asset = $('#modal-area-site-asset')
    const submi_area_site_asset = $('#submit-area-site-asset')


    $(document).ready(function () {

        getAvailableAset()
        // site_asset_uuid.select2({
        //     dropdownParent: modal_area_site_asset,
        //     minimumInputLength: 2,
        //     tags: false,
        //     ajax: {
        //         url: '/area/' + area_uuid.val() + '/site-asset/available',
        //         dataType: 'json',
        //         type: "GET",
        //         quietMillis: 1000,
        //         data: function (search_param) {
        //             return {
        //                 search_param: search_param
        //             };
        //         },
        //         processResults: function (data) {
        //             return {
        //                 results: $.map(data.data,   (dt) => {
        //                     return {
        //                         id: dt.uuid,
        //                         text: dt.name
        //                     }
        //                 })
        //             };
        //         }
        //     }
        // });
    });
    fetchData()

    function getAvailableAset () {
        $select2ListData({
            dropdownParent: modal_area_site_asset,
            html: site_asset_uuid,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/area/' + area_uuid.val() + '/site-asset/available',
                queryData: {}
            }
        })
    }

    submi_area_site_asset.on('click', function (e) {
        e.preventDefault()
        $ajaxStore({
            url: '/area/' + area_uuid.val() + '/site-asset',
            data: JSON.stringify({
                'site_asset_uuid' : site_asset_uuid.val(),
            }),
            callBack : (data) => {
                getAvailableAset()
                // site_asset_uuid.val(null).trigger('change');
                refreshDataTable('datatable')
                Swal.fire('Success', data.message ,'success')
            },
        })
    })

    group_filter.on('change', function (e) {
        e.preventDefault()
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
            fetchData: {
                urlString: '/asset-sub-category/get',
                queryData: {
                    asset_category_uuid: this.value
                }
            }
        })
    });

    add_area_site_asset.on('click', function (e) {
        modal_area_site_asset.modal('toggle')
    })


    function fetchData() {
        let query = new URLSearchParams({
            asset_category_uuid: asset_category_filter.val(),
            asset_sub_category_uuid: asset_sub_category_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/area/' + area_uuid.val() + '/site-asset/grid?' + query,
            column: [
                {
                    title: "Asset",
                    data: 'site_asset.name'
                },
                {
                    title: "Category",
                    data: 'site_asset.asset_category.name'
                },
                {
                    title: "Sub Category",
                    data: 'site_asset.asset_sub_category.name'
                },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url: '/area/' + area_uuid.val() + '/site-asset/',
        callBack: function () {
            getAvailableAset()
            // site_asset_uuid.val(null).trigger('change');
        }
    })

})
