$(function () {
    'use strict';
    const scheduleUuid = typeof upkeep_schedule_uuid !== 'undefined' ? upkeep_schedule_uuid : window.location.pathname.split('/')[3]
    const rejectModal = $('#reject-modal')
    const submitReject = $('#submit-reject')

    $('#approve-multiple-upkeep-schedule').on('click', function(e) {
        e.preventDefault()
        Swal.fire({
            title: 'Approve Upkeep Schedule',
            text: 'Semua area pada jadwal ini akan disetujui. Lanjutkan?',
            icon: 'warning',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const btn = $('#approve-multiple-upkeep-schedule')
                const originalHtml = btn.html()
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...')
                ajaxJsonUpdate({
                    url: '/housekeeping/upkeep-schedule/' + scheduleUuid + '/upkeep-area-detail/approve-multiple',
                    data: {},
                    callback: function () {
                        btn.prop('disabled', false).html(originalHtml)
                        location.reload();
                    }
                })
            }
        })
    })

    $('#reject-multiple-upkeep-schedule').on('click', function(e) {
        e.preventDefault()
        loadAreasForReject()
        rejectModal.modal('show')
    })

    function loadAreasForReject() {
        $('#upkeep-areas-list').html('<div>Mengambil data...</div>')
        ajaxJsonGet({
            url: '/housekeeping/upkeep-schedule/' + scheduleUuid + '/upkeep-area-detail/list',
            callback: function (resp) {
                const areasList = $('#upkeep-areas-list')
                areasList.empty()
                
                if (resp.data && resp.data.length > 0) {
                    resp.data.forEach(function(area) {
                        const isDisabled = area.status == "Approval" ? '' : 'disabled'

                        const areaHtml = `
                            <div class="border py-2 px-3 mb-2 rounded reject-item">
                                <input type="hidden" name="version" value="${area.version}">
                                <div class="form-check">
                                    <input class="form-check-input area-checkbox" type="checkbox" 
                                        value="${area.uuid}" id="area-${area.uuid}" ${isDisabled}>
                                    <label class="form-check-label d-flex justify-content-between ${isDisabled}" for="area-${area.uuid}">
                                        <div>
                                            <strong>${area.area?.name ?? '-'}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Housekeeping: ${area.housekeeping?.map(item => item.name).join(', ') ?? '-'}
                                            </small>
                                        </div>

                                        <small class="text-muted text-end">
                                            Status: ${area.status ?? '-'}
                                        </small>
                                    </label>
                                </div>
                                <div class="mt-2 reject-remark-container" style="display: none;">
                                    <label class="form-label">Reject Remark:</label>
                                    <textarea class="form-control reject-remark" 
                                            placeholder="Masukkan alasan penolakan untuk ${area.area?.name ?? 'area ini'}"
                                            rows="3"></textarea>
                                </div>
                            </div>
                        `
                        areasList.append(areaHtml)
                    })
                    
                    // Add event listeners for checkboxes
                    $('.area-checkbox').on('change', function() {
                        const container = $(this).closest('.reject-item').find('.reject-remark-container')
                        if ($(this).is(':checked')) {
                            container.show()
                        } else {
                            container.hide()
                            container.find('.reject-remark').val('')
                        }
                    })
                } else {
                    areasList.html('<p class="text-muted">Tidak ada upkeep area yang tersedia.</p>')
                }
            }
        })
    }

    submitReject.on('click', function(e) {
        e.preventDefault()
        const selectedAreas = []
        $('.area-checkbox:checked').each(function() {
            const areaUuid = $(this).val()
            const rejectRemark = $(this).closest('.reject-item').find('.reject-remark').val()
            const version = $(this).closest('.reject-item').find('input[name="version"]').val()
            if (!rejectRemark.trim()) {
                Swal.fire({ title: 'Error', text: 'Alasan reject wajib diisi.', icon: 'error' })
                return false
            }
            selectedAreas.push({ uuid: areaUuid, reject_remark: rejectRemark, version: version })
        })

        if (selectedAreas.length === 0) {
            Swal.fire({ title: 'Error', text: 'Pilih minimal satu area.', icon: 'error' })
            return
        }

        Swal.fire({
            title: 'Reject Upkeep Areas',
            text: `Yakin reject ${selectedAreas.length} area terpilih?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
        }).then((result) => {
            if (result.isConfirmed) {
                const originalHtml = submitReject.html()
                submitReject.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...')
                ajaxJsonUpdate({
                    url: '/housekeeping/upkeep-schedule/' + scheduleUuid + '/upkeep-area-detail/reject-multiple',
                    data: { upkeep_schedule_area_reject: selectedAreas },
                    callback: function () {
                        submitReject.prop('disabled', false).html(originalHtml)
                        rejectModal.modal('hide')
                        location.reload();
                    }
                })
            }
        })
    })
})


