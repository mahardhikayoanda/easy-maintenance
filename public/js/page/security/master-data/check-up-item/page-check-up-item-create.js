$(function () {
    'use strict';
    //init variable
    
    const itemCheckingCreate = {
        site_uuid: $('#site_uuid'),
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
    itemCheckingCreate.site_uuid.on('change', function () {
        itemCheckingCreate.fetchAsset();
    });

    itemCheckingCreate.form.on('submit', function (e) {
        e.preventDefault();
        
        let isValid = itemCheckingCreate.validateForm().isValid;
        
        if (!isValid) {
            return false;
        }

        // Submit form normally if validation passes
        this.submit();
    });

    // Set default datetime to current
    const now = new Date();
    const currentDateTime = now.getFullYear() + '-' + 
                           String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                           String(now.getDate()).padStart(2, '0') + 'T' + 
                           String(now.getHours()).padStart(2, '0') + ':' + 
                           String(now.getMinutes()).padStart(2, '0');
    $('#checking_date').val(currentDateTime);

});

