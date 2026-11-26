$(function () {
    'use strict';

    const approve_multiple_patrol_schedule = $('#approve-multiple-patrol-schedule')
    const reject_multiple_patrol_schedule = $('#reject-multiple-patrol-schedule')
    const reject_modal = $('#reject-modal')
    const submit_reject = $('#submit-reject')

    approve_multiple_patrol_schedule.on('click', function (e) {
        e.preventDefault()
        Swal.fire({
            title: 'Approve Patrol Schedule',
            text: 'Apakah Anda yakin ingin approve patrol schedule ini? Semua area yang ada akan diapprove secara bersamaan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
        })
        .then((result) => {
            if (result.isConfirmed) {
                const originalHtml = approve_multiple_patrol_schedule.html()
                approve_multiple_patrol_schedule.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...')
                ajaxJsonUpdate({
                    url: '/security/patrol-schedule/' + patrol_schedule_uuid + '/patrol-area-detail/approve-multiple',
                    data: {
                        patrol_schedule_uuid: patrol_schedule_uuid
                    },
                    callback: function (response) {
                        approve_multiple_patrol_schedule.prop('disabled', false).html(originalHtml)
                        location.reload();
                    }
                })
            }
        })
    })

    reject_multiple_patrol_schedule.on('click', function (e) {
        e.preventDefault()
        loadPatrolAreasForReject()
        reject_modal.modal('show')
    })

    function loadPatrolAreasForReject() {
        ajaxJsonGet({
            url: '/security/patrol-schedule/' + patrol_schedule_uuid + '/patrol-area-detail/list',
            data: {
                patrol_schedule_uuid: patrol_schedule_uuid,
            },
            callback: function (response) {
                const areasList = $('#patrol-areas-list')
                areasList.empty()
                
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(area) {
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
                                                Security: ${area.securities?.map(item => item.name).join(', ') ?? '-'}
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
                    areasList.html('<p class="text-muted">Tidak ada patrol area yang tersedia.</p>')
                }
            }
        })
    }

    submit_reject.on('click', function(e) {
        e.preventDefault()
        
        const selectedAreas = []
        $('.area-checkbox:checked').each(function() {
            const areaUuid = $(this).val()
            const rejectRemark = $(this).closest('.reject-item').find('.reject-remark').val()
            const version = $(this).closest('.reject-item').find('input[name="version"]').val()
            if (!rejectRemark.trim()) {
                Swal.fire({
                    title: 'Error',
                    text: 'Reject remark harus diisi untuk semua area yang dipilih.',
                    icon: 'error'
                })
                return false
            }
            
            selectedAreas.push({
                patrol_schedule_area_uuid: areaUuid,
                reject_remark: rejectRemark,
                version: version
            })
        })
        
        if (selectedAreas.length === 0) {
            Swal.fire({
                title: 'Error',
                text: 'Pilih minimal satu patrol area untuk di-reject.',
                icon: 'error'
            })
            return
        }
        
        Swal.fire({
            title: 'Reject Patrol Areas',
            text: `Apakah Anda yakin ingin reject ${selectedAreas.length} patrol area yang dipilih?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
        })
        .then((result) => {
            if (result.isConfirmed) {
                const originalHtml = submit_reject.html()
                submit_reject.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...')
                ajaxJsonUpdate({
                    url: '/security/patrol-schedule/' + patrol_schedule_uuid + '/patrol-area-detail/reject-multiple',
                    data: {
                        patrol_schedule_uuid: patrol_schedule_uuid,
                        rejected_areas: selectedAreas
                    },
                    callback: function (response) {
                        submit_reject.prop('disabled', false).html(originalHtml)
                        reject_modal.modal('hide')
                        location.reload();
                    }
                })
            }
        })
    })
})
