const fetchAsset = (html, site_uuid) => {
    if (site_uuid == '') {
        $(html).empty().append('<option value="">Pilih Site Terlebih Dahulu</option>');
        return;
    }

    
    $ajaxSelect2ListData({
        html: html,
        url : '/asset/get?site_uuid='+site_uuid,
    },
    (dt) => {
        return {
            id: dt.uuid,
            text: dt.name
        }
    })
};

const fetchTechnician = (html, site_uuid, site_asset_uuid, absent_datetime="", selected_technician=[]) => {
    if (site_uuid == '') {
        $(html).empty().append('<option value="">Pilih Site Terlebih Dahulu</option>');
        return;
    }

    $select2ListData({
        html: html,
        rowDataFormat: function (dt) {
            return {
                id: dt.uuid,
                text: dt.name,
                selected: selected_technician.includes(dt.uuid)
            }
        },
        fetchData : {
            urlString: '/user/get-technician',
            queryData: {
                site_uuid: site_uuid,
                site_asset_uuid: site_asset_uuid,
                absent_datetime : absent_datetime
            }
        }
    })
};

$(function () {
    'use strict';
    //init variable

    const maintenanceScheduleCreate = {
        technician: $('#technician'),
        maintenance_type_id: $('#maintenance-type-id'),
        complaint_form: $('#complaint-form'),
        schedule_form: $('#schedule-form'),
        multiple_assets_form: $('#multiple-assets-container'),
        cycle_type: $('#cycle-type'),

        complaint_date_container: $('#maintenance-complaint-date-container'),

        schedule_title_container: $('#maintenance-title-container'),
        schedule_assets_container: $('#schedule-assets-container'),

        form: $('#maintenance-schedule-form'),

        daily_schedule: $('#daily-schedule'),
        weekly_schedule: $('#weekly-schedule'),
        monthly_schedule: $('#monthly-schedule'),
        yearly_schedule: $('#yearly-schedule'),
        
        daily_start_date: $('#daily-start-date'),
        daily_end_date: $('#daily-end-date'),
        daily_time: $('#daily-time'),

        weekly_days: $('#weekly-days'),
        weekly_start_date: $('#weekly-start-date'),
        weekly_end_date: $('#weekly-end-date'),
        weekly_time: $('#weekly-time'),

        monthly_months: $('#monthly-months'),
        monthly_start_date: $('#monthly-start-date'),
        monthly_end_date: $('#monthly-end-date'),
        monthly_time: $('#monthly-time'),

        yearly_years: $('#yearly-years'),
        yearly_select_start: $('#yearly-select-start'),
        yearly_select_end: $('#yearly-select-end'),
        yearly_time: $('#yearly-time'),

        onMaintenanceTypeChange: () => {
            if (maintenanceScheduleCreate.maintenance_type_id.val() == 2) { // complaint
                maintenanceScheduleCreate.complaint_form.removeClass('display-none')
                maintenanceScheduleCreate.schedule_form.addClass('display-none')
                maintenanceScheduleCreate.schedule_title_container.addClass('display-none')
                maintenanceScheduleCreate.complaint_date_container.removeClass('display-none')
                maintenanceScheduleCreate.multiple_assets_form.addClass('display-none')
            } else { // schedule
                maintenanceScheduleCreate.complaint_form.addClass('display-none')
                maintenanceScheduleCreate.schedule_form.removeClass('display-none')
                maintenanceScheduleCreate.schedule_title_container.removeClass('display-none')
                maintenanceScheduleCreate.complaint_date_container.addClass('display-none')
                maintenanceScheduleCreate.multiple_assets_form.removeClass('display-none')
            }
        },

        validateDailySchedule: () => {
            const validationOptions = [
                {
                    name: 'daily_start_date', 
                    message: 'Tanggal Mulai harus diisi' 
                },
                {
                    name: 'daily_end_date', 
                    message: 'Tanggal Selesai harus lebih besar dari Tanggal Mulai'
                },
                {
                    name: 'daily_time',
                    message: 'Waktu harus diisi'
                }
            ];
            return validateFormWithOptions(validationOptions);
        },
        validateWeeklySchedule: () => {
            const validationOptions = [
                {
                    name: 'weekly_days',
                    message: 'Hari harus dipilih'
                },
                {
                    name: 'weekly_start_date',
                    message: 'Tanggal Mulai harus diisi'
                },                
                {
                    name: 'weekly_end_date',
                    message: 'Tanggal Selesai harus lebih besar dari Tanggal Mulai'
                },
                {
                    name: 'weekly_time',
                    message: 'Waktu harus diisi'
                }
            ];
            return validateFormWithOptions(validationOptions);
        },
        validateMonthlySchedule: () => {
            const moenthsValidation = maintenanceScheduleCreate.monthly_months.find('input[type="text"]').map(function (index, element) {
                return {
                    name: `monthly_dates[${index}]`,
                    message: 'Tanggal harus diisi'
                }
            }).get();

            const validationOptions = [
                {
                    name: 'monthly_start_date',
                    message: 'Bulan Mulai harus diisi'
                },
                {
                    name: 'monthly_end_date',
                    message: 'Bulan Selesai harus lebih besar dari Bulan Mulai'
                },
                {
                    name: 'monthly_time',
                    message: 'Waktu harus diisi'
                },
                ...moenthsValidation
            ];
            return validateFormWithOptions(validationOptions);
        },
        validateYearlySchedule: () => {
            const yearlyDatesValidation = maintenanceScheduleCreate.yearly_years.find('input[type="text"]').map(function (index, element) {
                return {
                    name: `yearly_dates[${index}]`,
                    message: 'Tanggal harus diisi'
                }
            }).get();

            const validationOptions = [
                {
                    name: 'yearly_start',
                    message: 'Tahun Mulai harus diisi'
                },
                {
                    name: 'yearly_end',
                    message: 'Tahun Selesai harus lebih besar dari Tahun Mulai'
                },
                {
                    name: 'yearly_time',
                    message: 'Waktu harus diisi'
                },
                ...yearlyDatesValidation
            ];
            return validateFormWithOptions(validationOptions);
        },

        validateMaintenanceSchedule: () => {
            const validationOptions = [
                {
                    name: 'maintenance_type_id',
                    message: 'Jenis Maintenance harus dipilih'
                }
            ];
            return validateFormWithOptions(validationOptions);
        },
        validateForm: () => {
            const scheduleAssets = maintenanceScheduleCreate.schedule_assets_container.children().map(function (_, element) {
                const index = $(element).data('index');
                return [
                    {
                        name: `site_assets[${index}][site_asset_uuid]`,
                        message: 'Aset harus dipilih'
                    },
                    {
                        name: `site_assets[${index}][technicians[]]`,
                        message: 'Teknisi harus dipilih'
                    }
                ]
            }).get();

            const validationOptions = [
                {
                    name: 'maintenance_type_id',
                    message: 'Jenis Maintenance harus dipilih'
                },
                {
                    name: 'site_uuid',
                    message: 'Site harus dipilih'
                },
                ...(maintenanceScheduleCreate.maintenance_type_id.val() == 1 ? [ // if maintenance_type_id Schedule
                    {
                        name: 'title',
                        message: 'Title harus diisi'
                    },
                    ...scheduleAssets.flatMap(item => item),
                ] : []),
                ...(maintenanceScheduleCreate.maintenance_type_id.val() == 2 ? [ // if maintenance_type_id complaint
                    {
                        name: 'datetime',
                        message: 'Tanggal dan waktu harus diisi'
                    },
                ] : [])
            ];
            return validateFormWithOptions(validationOptions);
        },

        submitMaintenance: (jsonData) => {
            $ajaxStore({
                url: '/recurring-maintenance',
                data: JSON.stringify(jsonData),
                callBack: function (res) {
                    $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                    }).then(() => {
                        window.location.href = '/maintenance-schedule'; 
                    })
                },
                errorCallBack: function (res) {
                    $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: res.responseJSON.message,
                    })
                },
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
        },

        submitComplaint: (jsonData) => {
            $ajaxStore({
                url: '/maintenance-complaint',
                data: JSON.stringify({
                    ...jsonData,
                    datetime: $('#complaint-date').val(),
                    site_assets: COMPLAINTS.map((d) => ({
                        uuid: d.asset,
                        problem_note: d.problem_note,
                        other_information: d.other_information,
                        photo: d.images.map((d) => d.uuid).join(','),
                        technicians: d.technicians?.join(',')
                    })),
                }),
                callBack: function (res) {
                    $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                    }).then(() => {
                        window.location.href = '/maintenance-schedule'; 
                    })
                },
                errorCallBack: function (res) {
                    $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: res.responseJSON.message,
                    })
                },
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
        }
    }
    maintenanceScheduleCreate.onMaintenanceTypeChange()

    maintenanceScheduleCreate.maintenance_type_id.on('change', function (e) {
        e.preventDefault();
        maintenanceScheduleCreate.onMaintenanceTypeChange()
    })

    maintenanceScheduleCreate.form.on('submit', function (e) {
        e.preventDefault();
        let isValid = false;

        var formData = $(this).serializeArray();
        var jsonData = handleArrayData(formData);

        isValid = maintenanceScheduleCreate.validateForm().isValid;

        const maintenanceType = maintenanceScheduleCreate.maintenance_type_id.val();

        // Daily Schedule
        if (maintenanceScheduleCreate.cycle_type.val() == 'daily' && maintenanceType == 1) {
            isValid = maintenanceScheduleCreate.validateDailySchedule().isValid;

            const generateDates = () => {
                const dates = createDaysRange(Number(jsonData.daily_start_date) * 1000, Number(jsonData.daily_end_date) * 1000);
                const times = jsonData.daily_time?.split(':');

                return dates.map((d) => d.set('hour', times[0]).set('minute', times[1]).unix());
            }

            jsonData = {
                ...jsonData,
                datetimes: generateDates(),
                start_date: dayjs(Number(jsonData.daily_start_date) * 1000).format("YYYY-MM-DD"),
                end_date: dayjs(Number(jsonData.daily_end_date) * 1000).format("YYYY-MM-DD"),
                time: jsonData.daily_time,
            }
        }

        // Weekly Schedule
        if (maintenanceScheduleCreate.cycle_type.val() == 'weekly' && maintenanceType == 1) {
            isValid = maintenanceScheduleCreate.validateWeeklySchedule().isValid;

            const generateDates = () => {
                const dates = createDaysRange(Number(jsonData.weekly_start_date) * 1000, Number(jsonData.weekly_end_date) * 1000);
                const times = jsonData.weekly_time?.split(':');

                return dates.filter((d) => d.day() == jsonData.weekly_days)
                    .map((d) => d.set('hour', times[0]).set('minute', times[1]).unix());
            }

            jsonData = {
                ...jsonData,
                datetimes: generateDates(),
                weekly_recurrence_type: `every_${DAYS_ENG[jsonData.weekly_days]?.toLocaleLowerCase()}`,
                start_date: dayjs(Number(jsonData.weekly_start_date) * 1000).format("YYYY-MM-DD"),
                end_date: dayjs(Number(jsonData.weekly_end_date) * 1000).format("YYYY-MM-DD"),
                time: jsonData.weekly_time,
            }
        }

        // Monthly Schedule
        if (maintenanceScheduleCreate.cycle_type.val() == 'monthly' && maintenanceType == 1) {
            isValid = maintenanceScheduleCreate.validateMonthlySchedule().isValid;

            const generateDates = () => {
                if (!jsonData.monthly_dates || !jsonData.monthly_dates.length) {
                    return [];
                }
                const dates = jsonData.monthly_dates.map((d) => dayjs(Number(d) * 1000));
                const times = jsonData.monthly_time?.split(':');

                return dates.map((d) => d.set('hour', times[0]).set('minute', times[1]).unix());
            }

            jsonData = {
                ...jsonData,
                datetimes: generateDates(),
                start_date: dayjs(Number(jsonData.monthly_start_date) * 1000).format("YYYY-MM-01"),
                end_date: dayjs(Number(jsonData.monthly_start_date) * 1000).endOf('month').format("YYYY-MM-DD"),
                time: jsonData.monthly_time,
            }
        }

        // Yearly Schedule
        if (maintenanceScheduleCreate.cycle_type.val() == 'yearly' && maintenanceType == 1) {
            isValid = maintenanceScheduleCreate.validateYearlySchedule().isValid;

            const generateDates = () => {
                if (!jsonData.yearly_dates || !jsonData.yearly_dates.length) {
                    return [];
                }
                const dates = jsonData.yearly_dates.map((d) => dayjs(Number(d) * 1000));
                const times = jsonData.yearly_time?.split(':');

                return dates.map((d) => d.set('hour', times[0]).set('minute', times[1]).unix());
            }

            jsonData = {
                ...jsonData,
                datetimes: generateDates(),
                start_date: `${jsonData.yearly_select_start}-01-01`,
                end_date: `${jsonData.yearly_select_end}-12-31`,
                time: jsonData.yearly_time,
            }
        }

        if (!isValid || (maintenanceType == 2 && !COMPLAINTS.length)) return;

        jsonData = {
            ...jsonData,
            // MAINTENANCE_RECURRENCE_TYPE from form blade
            maintenance_recurrence_type_uuid: MAINTENANCE_RECURRENCE_TYPE.find(item => item.name.toLowerCase() == maintenanceScheduleCreate.cycle_type.val().toLowerCase())?.uuid,
            site_assets: jsonData?.site_assets?.map((item) => ({
                uuid: item?.site_asset_uuid,
                technicians: item?.technicians?.join(',')
            }))
        }

        $("#submit-schedule").empty().append('<i class="fas fa-circle-notch fa-spin"></i> Loading...').attr('disabled', 'disabled');

        if (maintenanceScheduleCreate.maintenance_type_id.val() == 1) {
            maintenanceScheduleCreate.submitMaintenance(jsonData);
        } else {
            maintenanceScheduleCreate.submitComplaint(jsonData);
        }
    })
})
