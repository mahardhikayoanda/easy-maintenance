$(document).ready(function() {
    // Load area locations when site is selected
    $('#site-uuid').on('change', function() {
        var siteUuid = $(this).val();

        $select2ListData({
            html: $('#area-location-uuid'),
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/security/master-data/area/location/get',
                queryData: {
                    site_uuid: siteUuid
                },
            },
        });
    });
});
