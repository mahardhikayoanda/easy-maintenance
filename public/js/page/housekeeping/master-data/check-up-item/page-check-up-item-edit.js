$(function () {
    'use strict';
    const itemCheckingEdit = {
        form: $('#item-checking-form'),
        validateForm: () => {
            const validationOptions = [
                { name: 'title', message: 'Title harus diisi' },
                { name: 'code', message: 'Kode harus diisi' },
                { name: 'status', message: 'Status harus dipilih' },
            ];
            return validateFormWithOptions(validationOptions);
        }
    }

    itemCheckingEdit.form.on('submit', function (e) {
        e.preventDefault();
        const isValid = itemCheckingEdit.validateForm().isValid;
        if (!isValid) return false;
        this.submit();
    });
});


