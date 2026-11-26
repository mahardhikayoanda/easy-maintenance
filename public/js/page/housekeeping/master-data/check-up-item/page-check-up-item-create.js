$(function () {
    'use strict';
    
    const itemCheckingCreate = {
        site_uuid: $('#site-uuid'),
        asset_uuid: $('#asset_uuid'),
        form: $('#item-checking-form'),
        
        fetchAsset: () => {
            const siteUuid = itemCheckingCreate.site_uuid.val();
            if (siteUuid) {
                $ajaxSelect2ListData({
                    html: itemCheckingCreate.asset_uuid,
                    url : '/asset/get?site_uuid=' + siteUuid,
                },
                (dt) => {
                    return {
                        id: dt.uuid,
                        text: dt.name
                    }
                })
            } else {
                itemCheckingCreate.asset_uuid.empty().append('<option value="">Pilih Asset</option>');
            }
        },
        
        validateForm: () => {
            const validationOptions = [
                { name: 'title', message: 'Title harus diisi' },
                { name: 'code', message: 'Kode harus diisi' },
                { name: 'status', message: 'Status harus dipilih' },
            ];
            return validateFormWithOptions(validationOptions);
        }
    }

    itemCheckingCreate.form.on('submit', function (e) {
        e.preventDefault();
        const isValid = itemCheckingCreate.validateForm().isValid;
        if (!isValid) return false;
        this.submit();
    });
});


