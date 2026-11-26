$(document).ready(function() {
    // Store current area location
    var currentAreaLocationUuid = $('#area-location-uuid').data('current-value') || '';
    
    // Load area locations when site is selected
    function loadAreaLocations(siteUuid, selectedAreaLocationUuid = null) {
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
                            var selected = (item.uuid === selectedAreaLocationUuid) ?
                                'selected' : '';
                            $('#area-location-uuid').append('<option value="' + item
                                .uuid + '" ' + selected + '>' + item.name +
                                '</option>');
                        });
                    }
                },
                error: function(xhr) {
                    console.log('Error loading area locations');
                }
            });
        }
    }

    // Load initial area locations if site is already selected
    var initialSiteUuid = $('#site-uuid').val();
    if (initialSiteUuid) {
        loadAreaLocations(initialSiteUuid, currentAreaLocationUuid);
    }

    $('#site-uuid').on('change', function() {
        var siteUuid = $(this).val();
        loadAreaLocations(siteUuid);
    });
});
