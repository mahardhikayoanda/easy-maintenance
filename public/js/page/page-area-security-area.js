$(function () {
    'use strict';
    //init variable
    const area_uuid = $('#area-uuid')

    const datatable = $('#datatable')

    const group_filter = $('.group-filter')

    const asset_category_filter = $('#asset-category-filter')
    const asset_sub_category_filter = $('#asset-sub-category-filter')

    const security_area_uuid = $('#security-area-uuid')
    const add_area_security_area = $('#add-area-security-area')
    const modal_area_security_area = $('#modal-area-security-area')
    const submit_area_security_area = $('#submit-area-security-area')

    $(document).ready(function () {
        getAvailableAset()
    });

    fetchData()

    function getAvailableAset () {
        $select2ListData({
            dropdownParent: modal_area_security_area,
            html: security_area_uuid,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/area/' + area_uuid.val() + '/security-area/available',
                queryData: {}
            }
        })
    }

    submit_area_security_area.on('click', function (e) {
        e.preventDefault()
        $ajaxStore({
            url: '/area/' + area_uuid.val() + '/security-area',
            data: JSON.stringify({
                'security_area_uuid' : security_area_uuid.val(),
            }),
            callBack : (data) => {
                getAvailableAset()
                // security_area_uuid.val(null).trigger('change');
                refreshDataTable('datatable')
                Swal.fire('Success', data.message ,'success').then(() => {
                    modal_area_security_area.modal('toggle')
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

    add_area_security_area.on('click', function (e) {
        modal_area_security_area.modal('toggle')
    })


    function fetchData() {
        let query = new URLSearchParams({
            // asset_category_uuid: asset_category_filter.val(),
            // asset_sub_category_uuid: asset_sub_category_filter.val(),
        }).toString()
        datatableHandleFetchData({
            html: datatable,
            url: '/area/' + area_uuid.val() + '/security-area/grid?' + query,
            column: [
                {
                    title: "Area",
                    data: 'security_area.name'
                },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url: '/area/' + area_uuid.val() + '/security-area/',
        callBack: function () {
            getAvailableAset()
            // security_area_uuid.val(null).trigger('change');
        }
    })

})
