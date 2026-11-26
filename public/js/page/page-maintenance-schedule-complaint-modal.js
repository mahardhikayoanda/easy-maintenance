let COMPLAINTS = [];

$(function () {
    'use strict';

    // add indexing id to complaint modal
    let complaintIndex = 0;

    const complaintModal = {
        modal: $('#complaintModal'),
        site_uuid: $('#schedule-site-uuid'),

        asset_select: $('#complaint-asset'),
        technicians_select: $('#complaint-technician'),
        select_all_technician: $('#complaint-select-all-technician'),
        problem_note: $('textarea[name="problem_note"]'),
        other_information: $('textarea[name="other_information"]'),

        save_btn: $('#saveComplaintBtn'),
        complaints_table_body: $('#complaintsTableBody'),
        no_complaints_message: $('#noComplaintsMessage'),
        image_list: $('#complaint_image_list'),
        
        init: () => {
            complaintModal.initSelect2();
            complaintModal.bindEvents();
        },
        
        initSelect2: () => {
            if (complaintModal.site_uuid.val() !== '') {
                fetchAsset(complaintModal.asset_select, complaintModal.site_uuid.val());
            }
            if (complaintModal.asset_select.val() !== '') {
                fetchTechnician(complaintModal.technicians_select, complaintModal.site_uuid.val(), complaintModal.asset_select.val(), '', []);
            }
        },
        
        bindEvents: () => {
            // Save/Update complaint button
            complaintModal.save_btn.on('click', complaintModal.handleSaveComplaint);
            
            // Delete complaint
            $(document).on('click', '.delete-complaint', complaintModal.handleDeleteComplaint);
            
            // Edit complaint
            $(document).on('click', '.edit-complaint', complaintModal.handleEditComplaint);
            
            // Reset modal when opening for new complaint
            complaintModal.modal.on('show.bs.modal', complaintModal.handleModalShow);
            
            // Add complaint image button
            $(document).on('click', '#add-complaint-image', function(e) {
                e.preventDefault();
                complaintModal.renderImageElement();
            });
            
            // Remove complaint image button - delegate to existing handler from page-maintenance-schedule-complaint.js
            // The existing JS already handles this with Swal confirmation
            
            // Image upload change handler - delegate to existing handler
            // The existing JS already handles this through the preUploadFile function
        },
        
        validateComplaint: () => {
            const validationOptions = [
                {
                    name: 'complaint_asset',
                    validate: (val) => complaintModal.asset_select.val() && complaintModal.asset_select.val().length > 0,
                    message: 'Please select at least one asset'
                },
                {
                    name: 'complaint_technicians[]',
                    validate: (val) => complaintModal.technicians_select.val() && complaintModal.technicians_select.val().length > 0,
                    message: 'Please select at least one technician'
                },
                {
                    name: 'problem_note',
                    validate: (val) => val && val.trim().length > 0,
                    message: 'Please enter the problem description'
                }
            ];
            
            return validateFormWithOptions(validationOptions);
        },
        
        handleSaveComplaint: () => {
            const validation = complaintModal.validateComplaint();
            
            if (!validation.isValid) {
                return;
            }
            
            const isEditing = !!complaintModal.save_btn.data('editing');
            const selectedAsset = complaintModal.asset_select.val();
            const selectedTechnicians = complaintModal.technicians_select.val();
            const problem_note = complaintModal.problem_note.val();
            const other_information = complaintModal.other_information.val();
            
            // Collect image data
            const imageData = complaintModal.collectImageData();
            const imageCount = imageData.length;
            
            // Get selected asset and technician names
            const assetNames = complaintModal.asset_select.find('option:selected').map(function() {
                return $(this).text();
            }).get();
            
            const technicianNames = complaintModal.technicians_select.find('option:selected').map(function() {
                return $(this).text();
            }).get();
            
            if (isEditing) {
                const currentComplaintIndex = complaintModal.modal.attr('data-complaint-index');
                const maintenanceAssetUuid = complaintModal.save_btn.data('maintenance-asset-uuid');

                if (maintenanceAssetUuid) {
                    // Update complaint in COMPLAINTS array (from database)
                    const complaintIndex = COMPLAINTS.findIndex(c => c.uuid === maintenanceAssetUuid);
                    if (complaintIndex !== -1) {
                        COMPLAINTS[complaintIndex] = {
                            ...COMPLAINTS[complaintIndex],
                            asset: selectedAsset,
                            asset_name: assetNames,
                            technicians: selectedTechnicians,
                            technician_names: technicianNames,
                            problem_note: problem_note,
                            other_information: other_information,
                            images: imageData,
                            image_count: imageCount
                        };
                        
                        // Update the table row
                        const row = $(`button[data-maintenance-asset-uuid="${maintenanceAssetUuid}"]`).closest('tr');
                        row.find('td').eq(1).text(technicianNames.join(', '));
                        row.find('td').eq(2).text(problem_note);
                        row.find('td').eq(3).text(other_information);
                    }
                } else {
                    // Handle updating complaint in memory
                    complaintModal.updateExistingComplaint(currentComplaintIndex, {
                        id: Number(currentComplaintIndex),
                        asset: selectedAsset,
                        asset_name: assetNames,
                        technicians: selectedTechnicians,
                        technician_names: technicianNames,
                        problem_note: problem_note,
                        other_information: other_information,
                        images: imageData,
                        image_count: imageCount
                    });
                }
            } else {
                const complaint = {
                    id: complaintIndex,
                    asset: selectedAsset,
                    asset_name: assetNames,
                    technicians: selectedTechnicians,
                    technician_names: technicianNames,
                    problem_note: problem_note,
                    other_information: other_information,
                    images: imageData,
                    image_count: imageCount
                };
                
                COMPLAINTS.push(complaint);
                complaintModal.addComplaintToTable(complaint);
            }
            
            complaintModal.clearForm();
            complaintModal.no_complaints_message.hide();
            complaintModal.modal.modal('hide');
        },
        
        handleDeleteComplaint: function() {
            Swal.fire({
                title: 'Hapus Data?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const row = $(this).closest('tr');
                    const complaintUuid = row.data('complaint-uuid');
                    const complaintIndex = row.data('complaint-index');
                    
                    // Remove from complaints array
                    COMPLAINTS = COMPLAINTS.filter(c => c.id !== complaintIndex);
                    
                    // Remove row
                    row.remove();
                    
                    // Update row numbers
                    complaintModal.updateRowNumbers();
                    
                    // Show no complaints message if table is empty
                    if (complaintModal.complaints_table_body.find('tr').length === 0) {
                        complaintModal.no_complaints_message.show();
                    }
                }
            });
        },
        
        handleEditComplaint: function() {
            const button = $(this);
            const row = button.closest('tr');
            const complaintIndex = row.data('complaint-index');
            const complaint = COMPLAINTS.find(c => c.id == complaintIndex || c.uuid === button.data('maintenance-asset-uuid'));

            complaintModal.modal.attr('data-complaint-index', complaintIndex);
            
            if (complaint) {
                // Set asset and technician selections
                complaintModal.asset_select.val(complaint.asset).trigger('change');
                complaintModal.technicians_select.val(complaint.technicians).trigger('change');
                
                complaintModal.problem_note.val(complaint.problem_note);
                complaintModal.other_information.val(complaint.other_information);
                
                // Load existing images
                complaintModal.loadExistingImages(complaint.images || []);
                
                // Change save button to update
                complaintModal.save_btn.text('Update Complaint').data('editing', true);
            } else {
                // Fallback: Handle editing existing complaint from database (not in COMPLAINTS array)
                const maintenanceAssetUuid = button.data('maintenance-asset-uuid');
                const technicianUuids = button.data('technician-uuids');
                const technicianNames = button.data('technician-names');
                const problemNote = button.data('problem-note');
                const otherInformation = button.data('other-information');
                
                // Create a new complaint object and add it to COMPLAINTS array
                const newComplaint = {
                    id: complaintIndex,
                    uuid: maintenanceAssetUuid, // Use maintenance asset UUID as identifier
                    asset: '', // Will be set when form is submitted
                    asset_name: row.find('td').eq(0).text(), // Get asset name from table
                    technicians: technicianUuids ? technicianUuids.split(',') : [],
                    technician_names: technicianNames ? technicianNames.split(',') : [],
                    problem_note: problemNote || '',
                    other_information: otherInformation || '',
                    images: [], // Will be populated when form is submitted
                    image_count: 0,
                    is_from_database: true // Flag to indicate this came from database
                };
                
                // Add to COMPLAINTS array if not already there
                const existingIndex = COMPLAINTS.findIndex(c => c.uuid === maintenanceAssetUuid);
                if (existingIndex === -1) {
                    COMPLAINTS.push(newComplaint);
                } else {
                    COMPLAINTS[existingIndex] = newComplaint;
                }
                
                // Set the form values
                if (technicianUuids) {
                    const technicianArray = technicianUuids.split(',');
                    complaintModal.technicians_select.val(technicianArray).trigger('change');
                }
                
                complaintModal.problem_note.val(problemNote || '');
                complaintModal.other_information.val(otherInformation || '');
                
                // Change save button to update
                complaintModal.save_btn.text('Update Complaint').data('editing', true);
                complaintModal.save_btn.data('maintenance-asset-uuid', maintenanceAssetUuid);
            }
        },
        
        handleModalShow: function() {
            if (!complaintModal.save_btn.data('editing')) {
                complaintModal.clearForm();
                complaintModal.save_btn.text('Tambah Complaint').removeData('editing');
            }
        },
        
        updateExistingComplaint: (complaintIndex, updatedData) => {
            const index = COMPLAINTS.findIndex(c => c.id == complaintIndex);
            if (index !== -1) {
                COMPLAINTS[index] = { ...COMPLAINTS[index], ...updatedData };
                
                // Update table row
                const row = $(`tr[data-complaint-index="${complaintIndex}"]`);
                complaintModal.updateTableRow(row, COMPLAINTS[index]);
            }
        },
        
        addComplaintToTable: (complaint) => {
            const imagesBadge = complaint.image_count > 0 ?
                `<span class="badge badge-info">${complaint.image_count} images</span>` :
                `<span class="badge badge-secondary">No images</span>`;
            
            
            const row = `
                <tr data-complaint-uuid="${complaint.uuid}" data-complaint-index="${complaintIndex}">
                    <td>${complaint.asset_name}</td>
                    <td>${complaint.technician_names?.join(', ') ?? ''}</td>
                    <td>${complaint.problem_note}</td>
                    <td>${complaint.other_information}</td>
                    <td>${imagesBadge}</td>
                    <td>
                        <button class="btn btn-sm btn-info edit-complaint" data-toggle="modal" data-target="#complaintModal" data-complaint-uuid="${complaint.uuid}" data-complaint-index="${complaintIndex}" type="button">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-complaint" data-complaint-uuid="${complaint.uuid}" data-complaint-index="${complaintIndex}" type="button">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            
            complaintModal.complaints_table_body.append(row);
            complaintIndex++;
            if (complaintModal.save_btn.data('editing') !== undefined) {
                complaintModal.handleEditComplaint();
            }
        },
        
        updateTableRow: (row, complaint) => {
            const imagesBadge = complaint.image_count > 0 ?
                `<span class="badge badge-info">${complaint.image_count} images</span>` :
                `<span class="badge badge-secondary">No images</span>`;
            
            row.find('td').eq(0).text(complaint.asset_name);
            row.find('td').eq(1).text(complaint.technician_names?.join(', ') ?? '');
            row.find('td').eq(2).text(complaint.problem_note);
            row.find('td').eq(3).text(complaint.other_information);
            row.find('td').eq(4).html(imagesBadge);
        },
        
        clearForm: () => {
            complaintModal.asset_select.val(null).trigger('change');
            complaintModal.technicians_select.val(null).trigger('change');
            complaintModal.problem_note.val('');
            complaintModal.other_information.val('');
            complaintModal.image_list.empty();
            
            // Clear validation errors
            $('.is-invalid').removeClass('is-invalid');
            $('.text-danger').remove();
        },
        
        updateRowNumbers: () => {
            complaintModal.complaints_table_body.find('tr').each(function(index) {
                $(this).find('td:first').text(index + 1);
            });
        },
        
        collectImageData: () => {
            const imageData = [];
            complaintModal.image_list.find('.col-12.col-lg-3.mt-1').each(function() {
                const $container = $(this);
                const uuid = $container.find('.image-uuid').val();
                const url = $container.find('.image-url').val();
                const $img = $container.find('.preview-image');
                const imgSrc = $img.attr('src');
                
                // Only include images that have been uploaded (have UUID and URL or valid image src)
                if ((uuid && url && url !== '') || (imgSrc && imgSrc !== '/img/no_picture.png' && imgSrc !== '')) {
                    imageData.push({
                        uuid: uuid || '',
                        url: url || imgSrc || '',
                        is_new: !uuid // Flag to indicate if this is a newly uploaded image
                    });
                }
            });
            return imageData;
        },
        
        loadExistingImages: (images) => {
            // Clear existing images first
            complaintModal.image_list.empty();
            
            // Load each existing image
            images.forEach(imageData => {
                complaintModal.renderImageElement(imageData);
            });
        },
        
        renderImageElement: (imageData = null) => {
            const uuid = imageData?.uuid || '';
            const url = imageData?.url || '/img/no_picture.png';
            
            const html = `
                <div class="col-12 col-lg-3 mt-1">
                    <div class="row form-group">
                        <div class="col-12 col-lg-10">
                            <input type="file" class="upload-image form-control" />
                        </div>
                        <div class="col-12 col-lg-2">
                            <button class="btn btn-danger btn-md float-right remove-complaint-image" type="button">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="image_uuid[]" value="${uuid}" class="image-uuid" />
                    <input type="hidden" name="url[]" value="${url}" class="image-url" />
                    <img class="preview-image" src="${url}" alt="your image" width="100%" />
                    <hr>
                </div>
            `;
            complaintModal.image_list.append(html);
        },

        selectAllTechnician: () => {
            complaintModal.technicians_select.find('option').filter(function () {
                return $(this).val() != '';
            }).prop('selected', true);
            complaintModal.technicians_select.trigger('change');
        },
        
        initializeExistingComplaints: () => {
            // If COMPLAINTS array has data, render them in the table
            if (COMPLAINTS && COMPLAINTS.length > 0) {
                // Clear existing table content
                complaintModal.complaints_table_body.empty();
                
                // Hide no complaints message
                complaintModal.no_complaints_message.hide();
                
                // Render each complaint in the table
                COMPLAINTS.forEach((complaint, index) => {
                    complaintModal.renderExistingComplaintRow(complaint, index);
                });
                
                // Update complaint index counter
                complaintIndex = COMPLAINTS.length;
            }
        },
        
        renderExistingComplaintRow: (complaint, index) => {
            const imagesBadge = complaint.image_count > 0 ?
                `<span class="badge badge-info">${complaint.image_count} images</span>` :
                `<span class="badge badge-secondary">No images</span>`;
            
            const row = `
                <tr data-complaint-uuid="${complaint.uuid}" data-complaint-index="${index}">
                    <td>${complaint.asset_name}</td>
                    <td>${complaint.technician_names?.join(', ') ?? ''}</td>
                    <td>${complaint.problem_note}</td>
                    <td>${complaint.other_information}</td>
                    <td>${imagesBadge}</td>
                    <td>
                        <button class="btn btn-sm btn-warning edit-complaint" data-toggle="modal" data-target="#complaintModal"
                        data-maintenance-asset-uuid="${complaint.uuid}"
                        data-technician-uuids="${complaint.technicians.join(',')}"
                        data-technician-names="${complaint.technician_names.join(',')}" data-problem-note="${complaint.problem_note}" data-other-information="${complaint.other_information}" data-complaint-index="${index}" type="button">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-complaint" data-maintenance-asset-uuid="${complaint.uuid}" data-complaint-index="${index}" type="button">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            
            complaintModal.complaints_table_body.append(row);
        }
    };
    
    // Initialize the complaint modal
    complaintModal.init();
    
    // Initialize existing complaints in table if COMPLAINTS array is populated
    complaintModal.initializeExistingComplaints();

    complaintModal.site_uuid.on('change', function () {
        if (complaintModal.site_uuid.val() !== '') {
            fetchAsset(complaintModal.asset_select, complaintModal.site_uuid.val());
        } else {
            complaintModal.asset_select.empty();
            complaintModal.technicians_select.empty();
        }
    })

    complaintModal.asset_select.on('change', function () {
        const complaintIndex = complaintModal.modal.attr('data-complaint-index');
        const complaint = COMPLAINTS.find(c => c.id == complaintIndex);

        if (!!complaintModal.asset_select.val()) {
            fetchTechnician(complaintModal.technicians_select, complaintModal.site_uuid.val(), complaintModal.asset_select.val(), calibrateUnix((new Date().valueOf()/1000).toFixed(0)), complaint?.technicians || []);
        } else {
            complaintModal.technicians_select.empty();
        }
    })

    complaintModal.select_all_technician.on('click', function (e) {
        e.preventDefault();
        complaintModal.selectAllTechnician();
    })
});
