$(function() {
    'use strict';
    
    let checkUpItemsIndex = 0;
    let existingItems = [];
    let availableCheckUpItems = [];
    let selectedCheckUpItems = []; // DataTable data source
    let checkUpItemsDataTable; // DataTable instance
    
    const checkUpTemplateItems = {
        form: $('#template-form'),

        container: $('#checkUpItemsTableBody'),
        table: $('#checkUpItemsTable'),
        empty_state: $('#emptyState'),
        add_item_modal: $('#addItemModal'),
        check_up_item_select: $('#checkUpItemSelect'),
        add_selected_items_btn: $('#addSelectedItems'),
        check_up_items_error: $('#check_up_items_error'),

        site_uuid: $('#site_uuid'),
        area_location_uuid: $('#area_location_uuid'),
        area_uuid: $('#area_uuid'),
        
        // Initialize DataTable and load data
        init: function() {         
            INITIAL_CHECK_UP_ITEMS.forEach(function({check_up_item}) {
                checkUpTemplateItems.addItemToData({
                    ...check_up_item,
                    description: check_up_item.title || "-",
                    conditions: check_up_item.check_up_item_conditions.map(condition => condition.condition)
                });
            });
            
            // Initialize DataTable
            this.initDataTable();
            
            // Initialize Select2
            this.initSelect2();
        },
        
        // Initialize DataTable
        initDataTable: function() {
            checkUpItemsDataTable = this.table.DataTable({
                data: selectedCheckUpItems,
                columns: [
                    { 
                        title: 'Number',
                        data: null,
                        render: function(data, type, row, meta) {
                            return String(meta.row + 1).padStart(3, '0');
                        },
                        orderable: false,
                        searchable: false,
                        width: '100px'
                    },
                    { title: 'Kode', data: 'code' },
                    { title: 'pertanyaan?', data: 'description' },
                    { 
                        title: 'Kondisi',
                        data: 'conditions',
                        render: function(data, type, row) {
                            return data.map(condition => `<span class="badge badge-light border">${condition}</span>`).join(' ');
                        },
                        orderable: false,
                        searchable: false,
                    },
                    { 
                        title: 'Aksi',
                        data: null,
                        render: function(data, type, row) {
                            return `<button type="button" class="btn btn-danger btn-sm remove-item" 
                                            data-item-uuid="${row.uuid}"
                                            data-item-title="${row.code}"
                                            data-index="${row.index}">
                                        <i class="fas fa-trash"></i>
                                    </button>`;
                        },
                        orderable: false,
                        searchable: false,
                        width: '50px'
                    }
                ],
                paging: false,
                info: false,
                searching: true,
                ordering: true,
                responsive: true,
            });
            
            // Hide empty state initially if DataTable is shown
            this.empty_state.hide();
        },
        
        // Initialize Select2
        initSelect2: function() {
            this.check_up_item_select.select2({
                placeholder: '-- Pilih Item Pengecekan --',
                allowClear: true,
                dropdownParent: this.add_item_modal
            });
        },
        
        // Redraw DataTable with updated data
        redrawDataTable: function() {
            if (checkUpItemsDataTable) {
                checkUpItemsDataTable.clear();
                checkUpItemsDataTable.rows.add(selectedCheckUpItems);
                checkUpItemsDataTable.draw();
            }
        },
        
        // Filter available items based on existing items
        filterAvailableItems: function() {
            this.check_up_item_select.find('option').each(function() {
                let $option = $(this);
                let itemUuid = $option.val();
                
                if (itemUuid && existingItems.includes(itemUuid)) {
                    $option.prop('disabled', true);
                } else if (itemUuid) {
                    $option.prop('disabled', false);
                }
            });
            
            // Refresh Select2 to show disabled options
            this.check_up_item_select.trigger('change');
        },
        
        // Add item to data array and redraw table
        addItemToData: function(item) {
            // Add to selectedCheckUpItems array
            selectedCheckUpItems.push({
                uuid: item.uuid,
                code: item.code,
                description: item.description,
                conditions: item.conditions,
                index: checkUpItemsIndex
            });
            
            // Add to existing items
            existingItems.push(item.uuid);
            checkUpItemsIndex++;
            
            // Redraw DataTable
            this.redrawDataTable();
        },
        
        // Remove item from data array and redraw table
        removeItemFromData: function(index, itemUuid) {
            // Remove from selectedCheckUpItems array
            selectedCheckUpItems = selectedCheckUpItems.filter(item => item.index !== index);
            
            // Remove from existing items
            existingItems = existingItems.filter(uuid => uuid !== itemUuid);
            
            // Redraw DataTable
            this.redrawDataTable();
        },
        
        validateForm: function() {
            let isValid = true;

            if (selectedCheckUpItems.length === 0) {
                checkUpTemplateItems.check_up_items_error.removeClass('d-none');

                isValid = false;
            } else {
                checkUpTemplateItems.check_up_items_error.addClass('d-none');
            }

            const validationOptions = [
                {
                    name: 'name',
                    message: 'Nama template harus diisi'
                },
                {
                    name: 'code',
                    message: 'Kode harus diisi'
                },
                {
                    name: 'status',
                    message: 'Status harus dipilih'
                },
                {
                    name: 'site_uuid',
                    message: 'Site harus dipilih'
                },
                {
                    name: 'area_location_uuid',
                    message: 'Area location harus dipilih'
                },
                {
                    name: 'area_uuid',
                    message: 'Area harus dipilih'
                },
            ];

            return validateFormWithOptions(validationOptions).isValid && isValid;
        }
    };
    
    // Initialize
    checkUpTemplateItems.init();
    
    
    // Modal show event
    checkUpTemplateItems.add_item_modal.on('show.bs.modal', function() {
        checkUpTemplateItems.filterAvailableItems();
        checkUpTemplateItems.check_up_item_select.val(null).trigger('change');
    });
    
    // Add selected items
    checkUpTemplateItems.add_selected_items_btn.on('click', function() {
        let selectedValues = checkUpTemplateItems.check_up_item_select.val();
        
        if (!selectedValues || selectedValues.length === 0) {
            Swal.fire({
                title: 'Peringatan!',
                text: 'Pilih minimal satu item untuk ditambahkan.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        let itemsToAdd = [];
        selectedValues.forEach(function(uuid) {
            let $option = checkUpTemplateItems.check_up_item_select.find(`option[value="${uuid}"]`);
            itemsToAdd.push({
                uuid: uuid,
                code: $option.data('code'),
                description: $option.data('description'),
                conditions: $option.data('conditions').split(','),
            });
        });
        
        // Add items to the data array and redraw table
        itemsToAdd.forEach(function(item) {
            checkUpTemplateItems.addItemToData(item);
        });
        
        // Close modal
        checkUpTemplateItems.add_item_modal.modal('hide');
        
        // Show success message
        Swal.fire({
            title: 'Berhasil!',
            text: `${itemsToAdd.length} item berhasil ditambahkan.`,
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    });
    
    // Remove item (using event delegation for DataTable)
    $(document).on('click', '.remove-item', function() {
        let button = $(this);
        let itemUuid = button.data('item-uuid');
        let itemTitle = button.data('item-title');
        let index = button.data('index');
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: `Apakah Anda yakin ingin menghapus item "${itemTitle}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                checkUpTemplateItems.removeItemFromData(index, itemUuid);
                
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Item berhasil dihapus.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    });
    
    // Site and Area Logic (if exists from original file)
    checkUpTemplateItems.site_uuid.on('change', function() {
        let siteUuid = $(this).val();

        $select2ListData({
            html: checkUpTemplateItems.area_location_uuid,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/security/master-data/area/location/list',
                queryData: { site_uuid: siteUuid }
            }
        });
    });
    
    checkUpTemplateItems.area_location_uuid.on('change', function() {
        let areaLocationUuid = $(this).val();

        $select2ListData({
            html: checkUpTemplateItems.area_uuid,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/security/master-data/area/list',
                queryData: { area_location_uuid: areaLocationUuid }
            }
        });
    });

    checkUpTemplateItems.area_uuid.on('change', function() {
        let areaUuid = $(this).val();

        $select2ListData({
            html: checkUpTemplateItems.check_up_item_select,
            rowDataFormat: function (dt) {
                return {
                    id: dt.uuid,
                    text: dt.title
                }
            },
            fetchData: {
                urlString: '/security/master-data/check-up-item/list',
                queryData: { area_uuid: areaUuid }
            },
            disabledEmpty: true
        });
    })

    checkUpTemplateItems.form.on('submit', function(e) {
        e.preventDefault();

        let isValid = checkUpTemplateItems.validateForm();
        
        if (!isValid) {
            e.preventDefault();
            return false;
        }

        var formData = $(this).serializeArray();
        var jsonData = handleArrayData(formData);

        $("#submit-template").empty().append('<i class="fas fa-circle-notch fa-spin"></i> Loading...').attr('disabled', 'disabled');
        submitHandler({...jsonData, check_up_items: selectedCheckUpItems.map(item => item.uuid)});
    });
});