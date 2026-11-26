$(document).ready(function() {
    // Load area locations when site is selected
    $('#site-uuid').on('change', function() {
        var siteUuid = $(this).val();
        $('#area-location-uuid').html('<option value="">--Choose Area Location--</option>');

        if (siteUuid) {
            $.ajax({
                url: get_route + '/housekeeping/master-data/area/location/get',
                type: 'GET',
                data: {
                    site_uuid: siteUuid
                },
                success: function(response) {
                    if (response.success && response.data) {
                        $.each(response.data, function(index, item) {
                            $('#area-location-uuid').append('<option value="' +
                                item.uuid + '">' + item.name + '</option>');
                        });
                    }
                },
                error: function(xhr) {
                    console.log('Error loading area locations');
                }
            });
        }
    });
});
