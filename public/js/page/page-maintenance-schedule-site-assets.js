$(function () {
    'use strict';
    //init variable

    let schedule_assets_index = 1;

    const maintenanceScheduleSiteAssets = {
        maintenance_type_id: $('#maintenance-type-id'),
        site_uuid: $('#schedule-site-uuid'),

        schedule_assets: $('#schedule-assets-container'),
        add_schedule_asset: $('#add-schedule-asset'),
        select_all_technician: $('.select-all-technician'),

        schedule_asset_trash: $('#schedule-asset-trash'),

        scheduleAssetTemplate: (index) => {
            return `
                <div class="d-flex align-items-start schedule-asset-item" id="schedule-asset-${index}" data-index="${index}">
                    <div class="form-group w-100">
                        <label>Aset</label>
                        <select type="text" class="form-control schedule-site-asset-input" id="schedule-site-asset-uuid-${index}" name="site_assets[${index}][site_asset_uuid]" style="width:100%">
                        </select>
                    </div>

                    <div class="form-group w-100 ml-3">
                        <div class="d-flex justify-content-between">
                            <label>Teknisi</label>
                            <a href="#" id="select-all-technician-${index}" class="alert-link font-weight-light text-primary select-all-technician">
                                Pilih semua teknisi
                            </a>
                        </div>
                        <select type="text" class="form-control schedule-technician-input" id="schedule-technician-${index}" name="site_assets[${index}][technicians[]]" style="width:100%" multiple="multiple">
                        </select>
                    </div>

                    <button class="btn btn-outline-danger ml-3 schedule-asset-trash" style="margin-top: 32px;" data-index="${index}" type="button">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            `
        },

        addScheduleAsset: () => {
            maintenanceScheduleSiteAssets.schedule_assets.append(maintenanceScheduleSiteAssets.scheduleAssetTemplate(schedule_assets_index));

            const siteAssetSelect = $(`#schedule-site-asset-uuid-${schedule_assets_index}`).select2();
            const technicianSelect = $(`#schedule-technician-${schedule_assets_index}`).select2();
            const deleteButton = $(`#schedule-asset-${schedule_assets_index}`).find('.schedule-asset-trash');

            if (maintenanceScheduleSiteAssets.site_uuid.val() != '') {
                fetchAsset(siteAssetSelect, maintenanceScheduleSiteAssets.site_uuid.val());
            }

            maintenanceScheduleSiteAssets.select_all_technician.on('click', function (e) {
                e.preventDefault();
                maintenanceScheduleSiteAssets.selectAllTechnician(schedule_assets_index);
            });

            schedule_assets_index++;

            if (maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-site-asset-input').length > 1) {
                maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-asset-trash').attr('disabled', false);
            } else {
                maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-asset-trash').attr('disabled', true);
            }
        },

        removeScheduleAsset: (index) => {
            $(`#schedule-asset-${index}`).remove();

            if (maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-site-asset-input').length > 1) {
                maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-asset-trash').attr('disabled', false);
            } else {
                maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-asset-trash').attr('disabled', true);
            }
        },

        onSiteAssetChange: (index) => {
            const siteAssetSelect = $(`#schedule-site-asset-uuid-${index}`);
            const technicianSelect = $(`#schedule-technician-${index}`);

            const dateTime = maintenanceScheduleSiteAssets.maintenance_type_id.val() == 1 ? '' : calibrateUnix((new Date().valueOf()/1000).toFixed(0));

            if (siteAssetSelect.val() !== '') {
                fetchTechnician(technicianSelect, maintenanceScheduleSiteAssets.site_uuid.val(), siteAssetSelect.val(), dateTime);
            } else {
                technicianSelect.empty();
            }
        },

        selectAllTechnician: (index) => {
            const technicianSelect = $(`#schedule-technician-${index}`);

            technicianSelect.find('option').filter(function () {
                return $(this).val() != '';
            }).prop('selected', true);
            technicianSelect.trigger('change');
        }
    };

    maintenanceScheduleSiteAssets.site_uuid.on('change', function () {
        if (maintenanceScheduleSiteAssets.site_uuid.val() !== '') {
            fetchAsset(maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-site-asset-input'), maintenanceScheduleSiteAssets.site_uuid.val());
        } else {
            maintenanceScheduleSiteAssets.schedule_assets.find('.schedule-site-asset-input').empty();
        }
    })

    maintenanceScheduleSiteAssets.add_schedule_asset.on('click', function () {
        maintenanceScheduleSiteAssets.addScheduleAsset();
    })

    maintenanceScheduleSiteAssets.schedule_assets.on('click', '.schedule-asset-trash', function () {
        maintenanceScheduleSiteAssets.removeScheduleAsset($(this).data('index'));
    })

    maintenanceScheduleSiteAssets.schedule_assets.on('change', '.schedule-site-asset-input', function () {
        maintenanceScheduleSiteAssets.onSiteAssetChange($(this).closest('.schedule-asset-item').data('index'));
    })

    maintenanceScheduleSiteAssets.schedule_assets.on('click', '.select-all-technician', function (e) {
        e.preventDefault();
        maintenanceScheduleSiteAssets.selectAllTechnician($(this).closest('.schedule-asset-item').data('index'));
    })
})


