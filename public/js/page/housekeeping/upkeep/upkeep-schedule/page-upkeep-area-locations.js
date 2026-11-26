$(function () {
    'use strict';

    const UPKEEP_AREA_LOCAITONS = {
        container: $('#area_locations_container'),
        globalAddBtn: $('button.add-area-location').last(),
        siteSelect: $('#site_uuid'),
        siteManagerSelect: $('#site_manager_uuid'),

        initSiteManagerSelect: function () {
            if (!UPKEEP_AREA_LOCAITONS.siteSelect.val()) {
                UPKEEP_AREA_LOCAITONS.siteManagerSelect.select2();
                return;
            };

            if (INITIAL_UPKEEP_SCHEDULE) return;
            $select2ListData({
                html: UPKEEP_AREA_LOCAITONS.siteManagerSelect,
                rowDataFormat: function (dt) {
                    return { id: dt?.uuid, text: dt?.name };
                },  
                fetchData: {
                    urlString: '/housekeeping/site/manager/list',
                    queryData: { site_uuid: UPKEEP_AREA_LOCAITONS.siteSelect.val() }
                }
            });
        },

        initAreaLocationSelect: function ($el) {
            if (!UPKEEP_AREA_LOCAITONS.siteSelect.val()) {
                $el.select2();
                return;
            };

            if (INITIAL_UPKEEP_SCHEDULE) return;

            $select2ListData({
                html: $el,
                rowDataFormat: function (dt) {
                    return { id: dt.uuid, text: dt.name };
                },
                fetchData: {
                    urlString: '/housekeeping/master-data/area/location/list',
                    queryData: { site_uuid: UPKEEP_AREA_LOCAITONS.siteSelect.val() }
                }
            });
        },

        initAreaSelect: function ($el, area_location_uuid) {
            if (!area_location_uuid) {
                $el.select2();
                return;
            };

            if (INITIAL_UPKEEP_SCHEDULE) return;

            $select2ListData({
                html: $el,
                rowDataFormat: function (dt) {
                    return { id: dt.uuid, text: dt.name };
                },
                fetchData: {
                    urlString: '/housekeeping/master-data/area/list',
                    queryData: { area_location_uuid: area_location_uuid }
                }
            });
        },

        initHousekeepingSelect: function ($el, area_location_uuid) {
            if (!UPKEEP_AREA_LOCAITONS.siteSelect.val() || !area_location_uuid) {
                $el.select2();
                return;
            };

            if (INITIAL_UPKEEP_SCHEDULE) return;

            $select2ListData({
                html: $el,
                rowDataFormat: function (dt) {
                    return { id: dt.uuid, text: dt.name };
                },
                fetchData: {
                    urlString: '/user/get-housekeeping',
                    queryData: {
                        site_uuid: UPKEEP_AREA_LOCAITONS.siteSelect.val(), 
                        site_asset_uuid: '', 
                        area_location_uuid: area_location_uuid 
                    }
                }
            });

            UPKEEP_AREA_LOCAITONS.initSelectAllHousekeepings($el.closest('.area-technician-row').find('.select-all-technician'));
        },

        areaTechnicianRowTemplate: function (areaIndex, techIndex) {
            return (
                '<div class="col-12 mb-2 d-flex align-items-center area-technician-row" data-area-index="' + areaIndex + '" data-tech-index="' + techIndex + '">' +
                    '<div class="form-group w-100">' +
                        '<label>Area <span class="text-danger">*</span></label>' +
                        '<select name="area_locations[' + areaIndex + '][area_technicians][' + techIndex + '][area_uuid]" class="form-control area-select" style="width:100%"></select>' +
                    '</div>' +
                    '<div class="form-group w-100 ml-3">' +
                        '<div class="d-flex justify-content-between">' +
                            '<label>Housekeeping <span class="text-danger">*</span></label>' +
                            '<a href="#" class="alert-link font-weight-light text-primary select-all-technician">Pilih semua Housekeeping</a>' +
                        '</div>' +
                        '<select name="area_locations[' + areaIndex + '][area_technicians][' + techIndex + '][technicians[]]" class="form-control technician-select" style="width:100%" multiple="multiple"></select>' +
                    '</div>' +
                    '<button class="btn btn-outline-danger ml-3 remove-area-technician" type="button" style="margin-top: 16px;">' +
                        '<i class="fa fa-trash"></i>' +
                    '</button>' +
                '</div>'
            );
        },

        areaLocationItemTemplate: function (areaIndex) {
            return (
                '<div class="border rounded p-4 d-flex flex-column area-location-item mb-4" data-index="' + areaIndex + '">' +
                    '<div class="d-flex justify-content-between mb-3">' +
                        '<h5 class="text-primary">Area Location ' + (areaIndex + 1) + '</h5>' +
                        '<button class="btn btn-outline-danger remove-area-location" type="button">' +
                            '<i class="fa fa-trash"></i> Hapus Area Location' +
                        '</button>' +
                    '</div>' +
                    '<div class="form-group">' +
                        '<label>Area Location <span class="text-danger">*</span></label>' +
                        '<select name="area_locations[' + areaIndex + '][area_location_uuid]" class="form-control area-location-select" style="width:100%"></select>' +
                    '</div>' +
                    '<div class="row area-technician-container"></div>' +
                    '<button class="btn btn-outline-primary add-area-technician ml-auto" type="button">' +
                        '<i class="fa fa-plus"></i> Tambah Jadwal' +
                    '</button>' +
                '</div>'
            );
        },

        reindexAll: function () {
            UPKEEP_AREA_LOCAITONS.container.find('.area-location-item').each(function (i, el) {
                const $item = $(el);
                $item.attr('data-index', i);
                $item.find('h5.text-primary').text('Area Location ' + (i + 1));

                const $locationSelect = $item.find('.area-location-select');
                $locationSelect.attr('id', 'area_locations_' + i);
                $locationSelect.attr('name', 'area_locations[' + i + '][location_uuid]');

                const $techContainer = $item.find('.area-technician-container');
                $techContainer.attr('id', 'area_technician_container_' + i);

                $techContainer.find('.area-technician-row').each(function (j, row) {
                    const $row = $(row);
                    $row.attr('data-area-index', i).attr('data-tech-index', j);

                    const $areaSelect = $row.find('.area-select');
                    const $techSelect = $row.find('.technician-select');

                    $areaSelect.attr('id', 'area_uuid_' + i + '_' + j);
                    $areaSelect.attr('name', 'area_locations[' + i + '][area_technicians][' + j + '][area_uuid]');

                    $techSelect.attr('id', 'technician_uuid_' + i + '_' + j);
                    $techSelect.attr('name', 'area_locations[' + i + '][area_technicians][' + j + '][technicians[]]');
                });
            });
        },

        initItemSelects: function ($item) {
            const area_location_select = $item.find('.area-location-select');
            UPKEEP_AREA_LOCAITONS.initAreaLocationSelect(area_location_select);

            const area_select = $item.find('.area-select');
            UPKEEP_AREA_LOCAITONS.initAreaSelect(area_select, area_location_select.val());

            const technician_select = $item.find('.technician-select');
            UPKEEP_AREA_LOCAITONS.initHousekeepingSelect(technician_select, area_location_select.val());

            // area_select.on('change', function () {
                
            // });

            area_location_select.on('change', function () {
                $item.find('.area-technician-row').each(function () {
                    UPKEEP_AREA_LOCAITONS.initAreaSelect(area_select, area_location_select.val());
                    UPKEEP_AREA_LOCAITONS.initHousekeepingSelect(technician_select, area_location_select.val());
                });
            });
        },

        addAreaLocation: function () {
            const index = UPKEEP_AREA_LOCAITONS.container.find('.area-location-item').length;
            UPKEEP_AREA_LOCAITONS.container.append(UPKEEP_AREA_LOCAITONS.areaLocationItemTemplate(index));
            const $newItem = UPKEEP_AREA_LOCAITONS.container.find('.area-location-item').last();

            // add first technician row for this location
            $newItem.find('.area-technician-container').append(UPKEEP_AREA_LOCAITONS.areaTechnicianRowTemplate(index, 0));
            UPKEEP_AREA_LOCAITONS.reindexAll();
            UPKEEP_AREA_LOCAITONS.initItemSelects($newItem);
            UPKEEP_AREA_LOCAITONS.toggleRemoveButtons();
        },

        addTechnicianRow: function ($item) {
            const areaIndex = Number($item.attr('data-index'));
            const $techContainer = $item.find('.area-technician-container');
            const techIndex = $techContainer.find('.area-technician-row').length;
            const areaLocationSelect = $item.find('.area-location-select');
            const areaLocationUuid = areaLocationSelect.val();

            $techContainer.append(UPKEEP_AREA_LOCAITONS.areaTechnicianRowTemplate(areaIndex, techIndex));
            UPKEEP_AREA_LOCAITONS.reindexAll();

            const $lastRow = $techContainer.find('.area-technician-row').last();

            UPKEEP_AREA_LOCAITONS.initAreaSelect($lastRow.find('.area-select'), areaLocationUuid);
            // $lastRow.find('.area-select').on('change', function () {
            //     UPKEEP_AREA_LOCAITONS.initHousekeepingSelect($lastRow.find('.technician-select'), $(this).val());
            // });

            UPKEEP_AREA_LOCAITONS.initHousekeepingSelect($lastRow.find('.technician-select'), areaLocationUuid);
            UPKEEP_AREA_LOCAITONS.toggleRemoveButtons();
        },

        toggleRemoveButtons: function () {
            // area location remove
            const itemCount = UPKEEP_AREA_LOCAITONS.container.find('.area-location-item').length;
            UPKEEP_AREA_LOCAITONS.container.find('.remove-area-location').prop('disabled', itemCount <= 1);

            // technician row remove per item
            UPKEEP_AREA_LOCAITONS.container.find('.area-location-item').each(function () {
                const $rows = $(this).find('.area-technician-row');
                $rows.find('.remove-area-technician').prop('disabled', $rows.length <= 1);
            });
        },

        bootstrapInitialMarkup: function () {
            const $existing = UPKEEP_AREA_LOCAITONS.container.children().first();
            if (!$existing.length) return;

            // normalize classes and structure
            $existing.addClass('area-location-item').attr('data-index', 0);
            $existing.find('#area_locations').addClass('area-location-select');
            $existing.find('#area_technician_container').addClass('area-technician-container');
            $existing.find('.col-12.mb-2.d-flex.align-items-center').addClass('area-technician-row');
            $existing.find('#area_uuid').addClass('area-select');
            $existing.find('#technician_uuid').addClass('technician-select');

            // inner add button should add technician rows
            $existing.find('button.add-area-location').addClass('add-area-technician');

            UPKEEP_AREA_LOCAITONS.reindexAll();
            UPKEEP_AREA_LOCAITONS.initItemSelects($existing);
            UPKEEP_AREA_LOCAITONS.toggleRemoveButtons();
        },

        initSelectAllHousekeepings: function (button) {
            button.on('click', function (e) {
                e.preventDefault();
                UPKEEP_AREA_LOCAITONS.selectAllHousekeepings(button.closest('.area-technician-row').find('.technician-select'));
            });
        },

        selectAllHousekeepings: function ($el) {
            $el.find('option').filter(function () {
                return $(this).val() != '';
            }).prop('selected', true);
            $el.trigger('change');
        },
    }

    // ---------- Events ----------
    // Add new area location (use the last/global add button below the list)
    $(document).on('click', 'button.add-area-location', function (e) {
        e.preventDefault();
        // If clicked inside an item, it should add technician row (kept for backward compatibility)
        const $item = $(this).closest('.area-location-item');
        if ($item.length > 0) {
            UPKEEP_AREA_LOCAITONS.addTechnicianRow($item);
            return;
        }
        UPKEEP_AREA_LOCAITONS.addAreaLocation();
    });

    // Explicit technician add button
    $(document).on('click', 'button.add-area-technician', function (e) {
        e.preventDefault();
        const $item = $(this).closest('.area-location-item');
        UPKEEP_AREA_LOCAITONS.addTechnicianRow($item);
    });

    // Remove area location
    $(document).on('click', 'button.remove-area-location', function (e) {
        e.preventDefault();
        $(this).closest('.area-location-item').remove();
        UPKEEP_AREA_LOCAITONS.reindexAll();
        UPKEEP_AREA_LOCAITONS.toggleRemoveButtons();
    });

    // Remove technician row
    $(document).on('click', 'button.remove-area-technician', function (e) {
        e.preventDefault();
        const $item = $(this).closest('.area-location-item');
        $(this).closest('.area-technician-row').remove();
        UPKEEP_AREA_LOCAITONS.reindexAll();
        UPKEEP_AREA_LOCAITONS.toggleRemoveButtons();
    });

    // Refresh selects when site changes
    UPKEEP_AREA_LOCAITONS.siteSelect.on('change', function () {
        UPKEEP_AREA_LOCAITONS.container.find('.area-location-select').each(function () { UPKEEP_AREA_LOCAITONS.initAreaLocationSelect($(this)); });
        UPKEEP_AREA_LOCAITONS.initSiteManagerSelect();
        // UPKEEP_AREA_LOCAITONS.container.find('.area-select').each(function () { UPKEEP_AREA_LOCAITONS.initAreaSelect($(this)); });
        // UPKEEP_AREA_LOCAITONS.container.find('.technician-select').each(function () { UPKEEP_AREA_LOCAITONS.initHousekeepingSelect($(this)); });
    });

    // ---------- Init ----------
    UPKEEP_AREA_LOCAITONS.bootstrapInitialMarkup();
});


