$(document).ready(function() {
    const preview_image = $('#preview-image');
    const upload_image = $('#upload-image');
    const role_select = $('#role');
    // const area_location_security_select = $('#area-location-security-select');
    // const area_location_housekeeping_select = $('#area-location-housekeeping-select');

    function toggleConditionalForms() {
        const selected_role = parseInt(role_select.find('option:selected').data('id'));

        $('#asset-category-form').hide();
        $('#area-security-form').hide();
        $('#area-housekeeping-form').hide();
        // $('#area-location-security-form').hide();
        // $('#area-location-housekeeping-form').hide();

        switch (selected_role) {
            case 2: // ID untuk Engineering
                $('#asset-category-form').show();
                break;
            case 7: // ID untuk Security
                $('#area-location-security-form').show();
                $('#area-security-form').show();
                break;
            case 8: // ID untuk Housekeeping
                $('#area-location-housekeeping-form').show();
                $('#area-housekeeping-form').show();
                break;
        }
    }

    role_select.on('change', function() {
        toggleConditionalForms();
        // area_location_security_select.val(null).trigger('change');
        // area_location_housekeeping_select.val(null).trigger('change');
        // $('#area-security-select').empty().trigger('change');
        // $('#area-housekeeping-select').empty().trigger('change');
    });

    // area_location_security_select.on('change', function() {
    //     const location_uuid = $(this).val();
    //     const target_area_select = $('#area-security-select');
        
    //     if (!location_uuid) {
    //         // Jangan isi ulang opsi yang sudah dipilih dari Blade
    //         if (!target_area_select.val() || target_area_select.val().length === 0) {
    //              target_area_select.empty().trigger('change');
    //         }
    //         return;
    //     }

    //     $.ajax({
    //         url: `/user/get-security-area/${location_uuid}`,
    //         type: 'GET',
    //         dataType: 'json',
    //         success: function(response) {
    //             const selected_values = target_area_select.val();
    //             target_area_select.empty();

    //             if (response.data && response.data.length > 0) {
    //                 $.each(response.data, function(key, area) {
    //                     const option = new Option(area.name, area.uuid, false, false);
    //                     target_area_select.append(option);
    //                 });
    //             }
    //             target_area_select.val(selected_values);
    //             target_area_select.trigger('change');
    //         },
    //         error: function(xhr, status, error) {
    //             console.error("Error mengambil data area security: ", error);
    //         }
    //     });
    // });

    // area_location_housekeeping_select.on('change', function() {
    //     const location_uuid = $(this).val();
    //     const target_area_select = $('#area-housekeeping-select');
        
    //     if (!location_uuid) {
    //         if (!target_area_select.val() || target_area_select.val().length === 0) {
    //              target_area_select.empty().trigger('change');
    //         }
    //         return;
    //     }

    //     $.ajax({
    //         url: `/user/get-housekeeping-area/${location_uuid}`,
    //         type: 'GET',
    //         dataType: 'json',
    //         success: function(response) {
    //             const selected_values = target_area_select.val();
    //             target_area_select.empty();

    //             if (response.data && response.data.length > 0) {
    //                 $.each(response.data, function(key, area) {
    //                     const option = new Option(area.name, area.uuid, false, false);
    //                     target_area_select.append(option);
    //                 });
    //             }
    //             target_area_select.val(selected_values);
    //             target_area_select.trigger('change');
    //         },
    //         error: function(xhr, status, error) {
    //             console.error("Error mengambil data area housekeeping: ", error);
    //         }
    //     });
    // });

    upload_image.on('change', function(e) {
        readURL(this);
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview_image.attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    toggleConditionalForms();

    // if (area_location_security_select.val()) {
    //     area_location_security_select.trigger('change');
    // }
    // if (area_location_housekeeping_select.val()) {
    //     area_location_housekeeping_select.trigger('change');
    // }
});