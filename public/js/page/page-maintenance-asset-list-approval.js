$(function () {
    'use strict';

    const approve_multiple_maintenance_schedule = $('#approve-multiple-maintenance-schedule')
    const reject_multiple_maintenance_schedule = $('#reject-multiple-maintenance-schedule')
    const reject_modal = $('#reject-modal')
    const submit_reject = $('#submit-reject')

    approve_multiple_maintenance_schedule.on('click', function (e) {
        e.preventDefault()
        Swal.fire({
            title: 'Approve Jadwal Pemeliharaan',
            text: 'Apakah Anda yakin ingin approve jadwal pemeliharaan ini? Semua aset yang ada akan diapprove secara bersamaan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
        })
        .then((result) => {
            if (result.isConfirmed) {
                ajaxJsonUpdate({
                    url: '/maintenance-schedule/' + maintenance_schedule_uuid + '/maintenance-asset-detail/approve-multiple',
                    data: {
                        maintenance_schedule_uuid: maintenance_schedule_uuid
                    },
                    callback: function (response) {
                        location.reload();
                    }
                })
            }
        })
    })

    reject_multiple_maintenance_schedule.on('click', function (e) {
        e.preventDefault()
        loadMaintenanceAssetsForReject()
        reject_modal.modal('show')
    })

    function loadMaintenanceAssetsForReject() {
        ajaxJsonGet({
            url: '/maintenance-schedule/' + maintenance_schedule_uuid + '/maintenance-asset-detail/list',
            data: {
                maintenance_schedule_uuid: maintenance_schedule_uuid,
            },
            callback: function (response) {
                const assetsList = $('#maintenance-assets-list')
                assetsList.empty()
                
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(asset) {
                        const isDisabled = asset.maintenance_asset_status?.name == "Approval" ? '' : 'disabled'

                        const assetHtml = `
                            <div class="border py-2 px-3 mb-2 rounded reject-item">
                                <div class="form-check">
                                    <input class="form-check-input asset-checkbox" type="checkbox" 
                                        value="${asset.uuid}" id="asset-${asset.uuid}" ${isDisabled}>
                                    <label class="form-check-label d-flex justify-content-between ${isDisabled}" for="asset-${asset.uuid}">
                                        <div>
                                            <strong>${asset.site_asset.name}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Tanggal: ${moment.unix(asset.start_at).format("DD/MM/YYYY HH:mm:ss")}
                                            </small>
                                        </div>

                                        <small class="text-muted text-end">
                                            Status: ${asset.maintenance_asset_status?.name ?? '-'}
                                        </small>
                                    </label>
                                </div>
                                <div class="mt-2 reject-remark-container" style="display: none;">
                                    <label class="form-label">Reject Remark:</label>
                                    <textarea class="form-control reject-remark" 
                                            placeholder="Masukkan alasan penolakan untuk ${asset.site_asset.name}"
                                            rows="3"></textarea>
                                </div>
                            </div>
                        `
                        assetsList.append(assetHtml)
                    })
                    
                    // Add event listeners for checkboxes
                    $('.asset-checkbox').on('change', function() {
                        const container = $(this).closest('.reject-item').find('.reject-remark-container')
                        if ($(this).is(':checked')) {
                            container.show()
                        } else {
                            container.hide()
                            container.find('.reject-remark').val('')
                        }
                    })
                } else {
                    assetsList.html('<p class="text-muted">Tidak ada maintenance asset yang tersedia.</p>')
                }
            }
        })
    }

    submit_reject.on('click', function(e) {
        e.preventDefault()
        
        const selectedAssets = []
        $('.asset-checkbox:checked').each(function() {
            const assetUuid = $(this).val()
            const rejectRemark = $(this).closest('.reject-item').find('.reject-remark').val()
            
            if (!rejectRemark.trim()) {
                Swal.fire({
                    title: 'Error',
                    text: 'Reject remark harus diisi untuk semua asset yang dipilih.',
                    icon: 'error'
                })
                return false
            }
            
            selectedAssets.push({
                maintenance_asset_uuid: assetUuid,
                reject_remark: rejectRemark
            })
        })
        
        if (selectedAssets.length === 0) {
            Swal.fire({
                title: 'Error',
                text: 'Pilih minimal satu maintenance asset untuk di-reject.',
                icon: 'error'
            })
            return
        }
        
        Swal.fire({
            title: 'Reject Maintenance Assets',
            text: `Apakah Anda yakin ingin reject ${selectedAssets.length} maintenance asset yang dipilih?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
        })
        .then((result) => {
            if (result.isConfirmed) {
                ajaxJsonUpdate({
                    url: '/maintenance-schedule/' + maintenance_schedule_uuid + '/maintenance-asset-detail/reject-multiple',
                    data: {
                        maintenance_schedule_uuid: maintenance_schedule_uuid,
                        rejected_assets: selectedAssets
                    },
                    callback: function (response) {
                        reject_modal.modal('hide')
                        location.reload();
                    }
                })
            }
        })
    })
})
