const submitHandler = (data) => {
    $ajaxStore({
        url: '/housekeeping/master-data/check-up-template',
        data: JSON.stringify(data),
        callBack: function (res) {
            $("#submit-template").empty().text('Simpan').removeAttr('disabled');
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: res.message,
            }).then(() => {
                window.location.href = '/housekeeping/master-data/check-up-template';
            })
        },
        errorCallBack: function (res) {
            $("#submit-template").empty().text('Simpan').removeAttr('disabled');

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
    
    const templateCreate = {
        form: $('#template-form'),
        checkUpItems: $('#check_up_items'),
    }

    // Initialize Select2 for check up items
    templateCreate.checkUpItems.select2({
        placeholder: "Pilih item pengecekan...",
        allowClear: true,
        width: '100%'
    });
});


