$(document).ready(function() {
    $('#site-uuid').on('change', function() {
        var siteUuid = $(this).val();
        $ajaxFetch({
            url: get_route + '/security/master-data/area/location/get',
            type: 'GET',
            data: {
                site_uuid: siteUuid
            },
        });
    });
});
