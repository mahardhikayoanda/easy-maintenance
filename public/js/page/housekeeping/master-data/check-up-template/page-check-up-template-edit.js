const submitHandler = (data) => {
    $ajaxStore({
        url: '/housekeeping/master-data/check-up-template/' + data.check_up_template_uuid,
        method: 'PUT',
        data: JSON.stringify(data),
        callBack: function (res) {
            $("#submit-template").empty().text('Update').removeAttr('disabled');
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: res.message,
            }).then(() => {
                window.location.href = '/housekeeping/master-data/check-up-template';
            })
        },
        errorCallBack: function (res) {
            $("#submit-template").empty().text('Update').removeAttr('disabled');
            let messageData = res.responseJSON.message;
            let errorText = '';

            if (typeof messageData === 'object' && messageData !== null) {
                errorText = Object.values(messageData)[0][0]; 
            } else {
                errorText = messageData;
            }

            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: errorText,
            })
        },
        headers: {
            'Content-Type': 'application/json; charset=utf-8',
            'Accept': 'application/json'
        }
    })
}

$(function () {
    'use strict';
    //init variable
    
    const templateEdit = {
        form: $('#template-form'),
        checkUpItems: $('#check_up_items'),
    }

    // Initialize Select2 for check up items
    templateEdit.checkUpItems.select2({
        placeholder: "Pilih item pengecekan...",
        allowClear: true,
        width: '100%'
    });
});


