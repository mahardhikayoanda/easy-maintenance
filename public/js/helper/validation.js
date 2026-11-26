
function displayInputErrorMessage (errors, param_name)
{

    $('#'+param_name+'-error').remove()
    $('#'+param_name).removeClass('is-invalid')

    if ( errors.message && errors.message[param_name] != null ) {
        $('#'+param_name).addClass('is-invalid')

        $( '#'+param_name ).after(function() {
            return '<span id="'+param_name+'-error" class="text-danger">'
            +errors.message[param_name]+
            '</span>';
        });

    }
}

function validateForm (errors, document_ids) {
    for (let index in document_ids) {
        displayInputErrorMessage (errors, document_ids[index])
    }
}

/**
 * Custom form validation function with array of validation options
 * @param {Array} validationOptions - Array of validation objects
 * @param {string} validationOptions[].name - Field name/key
 * @param {Function} validationOptions[].validate - Validation function that returns boolean, the function will be passed the field value
 * @param {string} validationOptions[].message - Error message to display
 * @returns {Object} - Object with isValid boolean and errors object
 */
function validateFormWithOptions(validationOptions) {
    let isValid = true;
    let errors = { message: {} };
    
    // Clear previous error messages and get element references
    validationOptions = validationOptions.map(option => {
        const elm = $(`[name="${option.name}"]`);

        elm.removeClass('is-invalid');
        elm.parent().find('.text-danger').remove(); // remove all error messages

        return {...option, elm}
    });
    
    // Run validation for each option
    validationOptions.forEach(option => {
        if (option.validate ? 
            !option.validate(option.elm.val()) 
            : (option.elm.val() === '' || option.elm.val() === null || option.elm.val()?.length === 0)
        ) {
            isValid = false;
            errors.message[option.name] = option.message;
            
            // Display error message
            option.elm.addClass('is-invalid');
            option.elm.parent().append(function() {
                return `<span id="${option.name}-error" class="text-danger">${option.message}</span>`;
            });
        }
    });
    
    return {
        isValid: isValid,
        errors: errors
    };
}


$('#submit-data').on('click',function (e) {
    e.preventDefault()
    $(this).text("");
    $(this).append('<i class="fas fa-circle-notch fa-spin"></i> Loading...')
    $(this).attr('disabled','disabled');
    setTimeout(function () {
        $('form').submit()
    },500)
});

