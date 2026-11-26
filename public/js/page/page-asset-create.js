     const asset_category_uuid = $('#asset-category-uuid')
        const asset_sub_category_uuid = $('#asset-sub-category-uuid')
        asset_category_uuid.on('change', function (e) {
            e.preventDefault()
            let data = $select2ListData({
                html: asset_sub_category_uuid,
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
