$(function () {
    'use strict';
    //init variable
    
    const itemCheckingEdit = {
        site_uuid: $('#site_uuid'),
        asset_uuid: $('#asset_uuid'),
        form: $('#item-checking-form'),
        
        fetchAsset: () => {
            const siteUuid = itemCheckingEdit.site_uuid.val();
            if (siteUuid) {
                $ajaxSelect2ListData({
                    html: itemCheckingEdit.asset_uuid,
                    url : '/asset/get?site_uuid=' + siteUuid,
                },
                (dt) => {
                    return {
                        id: dt.uuid,
                        text: dt.name
                    }
                })
            } else {
                itemCheckingEdit.asset_uuid.empty().append('<option value="">Pilih Asset</option>');
            }
        },
        
        validateForm: () => {
            const validationOptions = [
                {
                    name: 'site_uuid',
                    message: 'Site harus dipilih'
                },
                {
                    name: 'asset_uuid', 
                    message: 'Asset harus dipilih'
                },
                {
                    name: 'checker_name',
                    message: 'Nama pemeriksa harus diisi'
                },
                {
                    name: 'checking_date',
                    message: 'Tanggal pengecekan harus diisi'
                },
                {
                    name: 'items_to_check',
                    message: 'Item yang diperiksa harus diisi'
                },
                {
                    name: 'status',
                    message: 'Status harus dipilih'
                }
            ];
            return validateFormWithOptions(validationOptions);
        }
    }

    // Event handlers
    itemCheckingEdit.site_uuid.on('change', function () {
        itemCheckingEdit.fetchAsset();
    });

    itemCheckingEdit.form.on('submit', function (e) {
        e.preventDefault();
        
        let isValid = itemCheckingEdit.validateForm().isValid;
        
        if (!isValid) {
            return false;
        }

        // Submit form normally if validation passes
        this.submit();
    });

    // Load assets for current site on page load
    if (itemCheckingEdit.site_uuid.val()) {
        itemCheckingEdit.fetchAsset();
    }

});

