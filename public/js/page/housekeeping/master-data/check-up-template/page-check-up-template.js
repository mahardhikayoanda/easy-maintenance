$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')
    const status_filter = $('#status-filter')
    const site_uuid_filter = $('#site-uuid-filter')
    const area_location_uuid_filter = $('#area-location-uuid-filter')
    const area_uuid_filter = $('#area-uuid-filter')

    const group_filter = $('.group-filter')

    fetchData()

    group_filter.on('change', function (e) {
        e.preventDefault()
        fetchData()
    })

    site_uuid_filter.on('change', function (e) {
        console.log("🚀 ~ e:", e)
        $select2ListData({
            html: area_location_uuid_filter,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData : {
                urlString: '/housekeeping/master-data/area/location/list',
                queryData: { site_uuid: this.value }
            }
        })
    })

    area_location_uuid_filter.on('change', function (e) {
        $select2ListData({
            html: area_uuid_filter,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData : {
                urlString: '/housekeeping/master-data/area/list',
                queryData: { area_location_uuid: this.value }
            }
        })
    })

    function fetchData () {
        let query = new URLSearchParams({
            status : status_filter.val(),
            site_uuid : site_uuid_filter.val(),
            area_location_uuid : area_location_uuid_filter.val(),
            area_uuid : area_uuid_filter.val(),
        }).toString()
        
        datatableHandleFetchData({
            html: datatable,
            url: '/housekeeping/master-data/check-up-template/grid?'+query,
            column : [
                { title: "Kode", data: 'code', defaultContent: "-" },
                { title: "Nama Template", data: 'name', defaultContent: "-" },
                { title: "Site", data: 'site_name', defaultContent: "-" },
                { title: "Area Location", data: 'area_location_name', defaultContent: "-" },
                { title: "Area", data: 'area_name', defaultContent: "-" },
                { 
                    title: "Status", 
                    data: 'status',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row) {
                        if (data === 'active') {
                            return '<span class="badge badge-primary">Active</span>';
                        } else if (data === 'inactive') {
                            return '<span class="badge badge-secondary">Inactive</span>';
                        }
                        return '<span class="badge badge-secondary">Unknown</span>';
                    }
                },
            ]
        })
    }

    datatableHandleDelete({
        html: datatable,
        url : '/housekeeping/master-data/check-up-template/'
    })

});


