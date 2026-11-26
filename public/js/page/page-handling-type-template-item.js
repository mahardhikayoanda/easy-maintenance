$(function () {
    'use strict';

    //init variable
    const datatable = $('#datatable')
    const assign_handling = $('#assign-handling')
    const asset_category_uuid = $('#asset_category_uuid')
    const asset_sub_category_uuid = $('#asset_sub_category_uuid')
    const maintenance_asset_handling_type_uuid = $('#maintenance_asset_handling_type_uuid')
    const handling_type_template_uuid = $('#handling_type_template_uuid')
    const list_handling_type_item = $('#list-handling-type-item')
    var datatable_handle_type_item
    fetchData()
    list_handling_type_item.sortable()


    datatable_handle_type_item.on('row-reorder', function (e, diff, edit) {
        setTimeout(function (e) {
            $ajaxStore({
                url: '/handling-type-template/' + handling_type_template_uuid.val() + '/item/re-order',
                data: JSON.stringify(datatable_handle_type_item.data().toArray()),
                callBack: (data) => {
                },
                errorCallBack: (data) => {}

            });
        }, 500)

    });

    asset_category_uuid.on('change', function (e) {
        e.preventDefault()
        $select2ListData({
            html: asset_sub_category_uuid,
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

    asset_sub_category_uuid.on('change', function (e) {
        e.preventDefault()
        $select2ListData({
            html: maintenance_asset_handling_type_uuid,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/handling-type-template/' + handling_type_template_uuid.val() + '/item/get-available',
                queryData: {
                    asset_sub_category_uuid: this.value,
                }
            }
        })
    });

    assign_handling.on('click', (e) => {
        e.preventDefault()
        $ajaxStore({
            url: '/handling-type-template/' + handling_type_template_uuid.val() + '/item',
            data: JSON.stringify({
                'maintenance_asset_handling_type_uuid': maintenance_asset_handling_type_uuid.val(),
                'handling_type_template_uuid': handling_type_template_uuid.val()
            }),
            callBack: (data) => {
                setTimeout(function () {
                    location.reload()
                },500)
                asset_sub_category_uuid.trigger('change')
                Swal.fire('Success', data.message, 'success')
            },
            errorCallBack: (data) => {
                var errors = data.responseJSON;
                if (!errors.success && errors.message) {
                    validateForm(errors, [
                        maintenance_asset_handling_type_uuid.attr('id'),
                    ])
                }
            }
        })
    })

    function fetchData() {
        datatable_handle_type_item = datatable.DataTable({
            rowReorder: true,
            responsive: true,
            paginate: false,
        })

        datatable_handle_type_item.column(1).visible(false);

    }



    serverSideDatatableHandleDelete({
        html: datatable,
        url: '/handling-type-template/' + handling_type_template_uuid.val() + '/item/',
        callback: function () {
            setTimeout(function (e) {
                $ajaxStore({
                    url: '/handling-type-template/' + handling_type_template_uuid.val() + '/item/re-order',
                    data: JSON.stringify(datatable_handle_type_item.data().toArray()),
                    callBack: (data) => {},
                    errorCallBack: (data) => {}

                });
                location.reload()
            }, 500)
        }
    })

})
