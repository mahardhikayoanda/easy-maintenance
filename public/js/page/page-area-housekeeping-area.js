$(function () {
    'use strict';
    //init variable
    const area_uuid = $('#area-uuid')

    const datatable = $('#datatable')

    const group_filter = $('.group-filter')

    const asset_category_filter = $('#asset-category-filter')
    const asset_sub_category_filter = $('#asset-sub-category-filter')

    const housekeeping_area_uuid = $('#housekeeping-area-uuid')
    const add_area_housekeeping_area = $('#add-area-housekeeping-area')
    const modal_area_housekeeping_area = $('#modal-area-housekeeping-area')
    const submit_area_housekeeping_area = $('#submit-area-housekeeping-area')

    $(document).ready(function () {
        getAvailableAset()
    });

    fetchData()

    function getAvailableAset () {
        $select2ListData({
            dropdownParent: modal_area_housekeeping_area,
            html: housekeeping_area_uuid,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/area/' + area_uuid.val() + '/housekeeping-area/available',
                queryData: {}
            }
        })
    }

    submit_area_housekeeping_area.on('click', function (e) {
        e.preventDefault()
        $ajaxStore({
            url: '/area/' + area_uuid.val() + '/housekeeping-area',
            data: JSON.stringify({
                'housekeeping_area_uuid' : housekeeping_area_uuid.val(),
            }),
            callBack : (data) => {
                getAvailableAset()
                // housekeeping_area_uuid.val(null).trigger('change');
                refreshDataTable('datatable')
                Swal.fire('Success', data.message ,'success').then(() => {
                    modal_area_housekeeping_area.modal('toggle')
                })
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

    add_area_housekeeping_area.on('click', function (e) {
        modal_area_housekeeping_area.modal('toggle')
    })


    function fetchData() {
        let query = new URLSearchParams({
            // asset_category_uuid: asset_category_filter.val(),
            // asset_sub_category_uuid: asset_sub_category_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/area/' + area_uuid.val() + '/housekeeping-area/grid?' + query,
            column: [
                {
                    title: "Area",
                    data: 'housekeeping_area.name'
                },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url: '/area/' + area_uuid.val() + '/housekeeping-area/',
        callBack: function () {
            getAvailableAset()
            // housekeeping_area_uuid.val(null).trigger('change');
        }
    })

})
