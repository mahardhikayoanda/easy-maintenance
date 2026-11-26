
function $ajaxStore ({
    url,
    data,
    callBack = null,
    errorCallBack = null,
    headers,
}) {
    $.ajax({
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content'),
            ...(headers || {})
        },
        url: url,
        data: data,
        dataType:'json',
        async:true,
        type:'post',
        processData: false,
        contentType: false,
        success: callBack,
        statusCode: {
            500: function(data) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: data.responseJSON.message,
                })
            },
            400: function(data) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: data.responseJSON.message,
                })
            },
            401: function() {
                location.reload();
            },
            422: errorCallBack,
            419: function() {
                location.reload();
            },
            403: function(){
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Access Denied!',
                })
            }
        },
    });
}

function ajaxJsonGet ({
    url,
    data,
    callback = null
}) {
    $.ajax({
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        url: url,
        data: data,
        dataType:'json',
        async:true,
        type:'get',
        success: callback,
        statusCode: {
            500: function(data) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: data.responseJSON.errors,
                })
            },
            400: function(data) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: data.responseJSON.errors,
                })
            },
            401: function() {
                location.reload();
            },
            419: function() {
                location.reload();
            },
            403: function(){
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Access Denied!',
                })
            }
        },
    });
}

function ajaxJsonUpdate ({
    url,
    data,
    callback = null,
    errorCallback = null
}) {
    $.ajax({
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        url: url,
        data: JSON.stringify(data),
        dataType:'json',
        async:true,
        type:'put',
        processData: false,
        contentType: 'application/json',
        success: callback,
        statusCode: {
            500: function(data) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: data.responseJSON.errors,
                })
            },
            400: function(data) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: data.responseJSON.errors || data.responseJSON.message,
                })
            },
            422: errorCallback || function(data) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: data.responseJSON.message || 'Validation failed',
                })
            },
            401: function() {
                location.reload();
            },
            419: function() {
                location.reload();
            },
            403: function(){
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Access Denied!',
                })
            }
        },
    });
}



function $ajaxJsonDelete ({
    url,
    data,
    callback = null
}) {
    $.ajax({
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        url: url,
        data: data,
        dataType:'json',
        async:true,
        type:'delete',
        success: callback,
        statusCode: {
            500: function(data) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: data.responseJSON.errors || data.responseJSON.message,
                })
            },
            400: function(data) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: data.responseJSON.errors,
                })
            },
            401: function() {
                location.reload();
            },
            419: function() {
                location.reload();
            },
            403: function(){
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Access Denied!',
                })
            }
        },
    })
}

function handleArrayData (data) {
    var returnArray = {};

    for (var i = 0; i < data.length; i++) {
        // A super-simple parser, robust solutions would use regex
        var name = data[i]['name'];
        var value = data[i]['value'];
        var nameParts = name.replace(/\]/g, '').split('['); // e.g., "schedule[0][technician[]]" -> ["schedule", "0", "technician", ""]

        var current = returnArray;
        for(var j = 0; j < nameParts.length; j++) {
            var part = nameParts[j];
            if (j < nameParts.length - 1) { // It's a parent key
                if (!current[part]) {
                    // If next part is empty string (from []), it's an array
                    current[part] = (nameParts[j+1] === '') ? [] : {};
                }
                current = current[part];
            } else { // It's the final value
                if(Array.isArray(current)) {
                    current.push(value);
                } else {
                    current[part] = value;
                }
            }
        }
    }

    const parseIfObjectIsArray = (item) => {
        // regex to check if the key is a all number
        const objectMustArray = typeof item === 'object' ? Object.keys(item).filter((d) => d.match(/\d+/)) : [];
        
        if (objectMustArray.length > 0) {
            return objectMustArray.map(k => parseIfObjectIsArray(item[k]));
        }

        if (typeof item === 'object'){
            Object.keys(item).forEach(key => {

                if (typeof item[key] === 'object') {
                    item[key] = parseIfObjectIsArray(item[key]);
                }

                if (Array.isArray(item[key])) {
                    item[key] = item[key].map(item => parseIfObjectIsArray(item));
                }
            });
        } 

        return item;
    }

    return parseIfObjectIsArray(returnArray);
}