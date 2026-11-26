/**
 * Alternative method to serialize a form with disabled inputs
 */
$.fn.serializeIncludeDisabled = function () {
    let disabled = this.find(":input:disabled").removeAttr("disabled");
    let serialized = this.serializeArray();
    disabled.attr("disabled", "disabled");
    return serialized;
};

$(function () {
    'use strict';

    const UPKEEP_SCHEDULE_FORM = {
        form: $('#upkeep-schedule-form'),
        upkeep_type_id: $('#upkeep_type_id'),
        area_locations_contianer: $('#area_locations_container'),
        cycle_type: $('#cycle-type'),
        
        upkeep_schedule_form_container: $('#upkeep-schedule-form-container'),
        upkeep_complaint_form_container: $('#upkeep-complaint-form-container'),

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

        validateAreaLocations: function() {
            const areaLocationsIndex = UPKEEP_SCHEDULE_FORM.area_locations_contianer.children().map(function() {
                return $(this).attr('data-index');
            }).get();

            return areaLocationsIndex.flatMap(function(index) {
                return [
                    {
                        name: `area_locations[${index}][location_uuid]`,
                        message: 'Area Location harus dipilih'
                    },
                    ...$(`#area_technician_container_${index}`).children().get().flatMap(function(elm) {
                        const techIndex = $(elm).attr('data-tech-index');

                        return [
                            {
                                name: `area_locations[${index}][area_technicians][${techIndex}][area_uuid]`,
                                message: 'Area harus dipilih'
                            },
                            {
                                name: `area_locations[${index}][area_technicians][${techIndex}][technicians[]]`,
                                message: 'Housekeeping harus dipilih'
                            }
                        ]
                    })
                ]
            });
        },

        validateForm: function() {
            const upkeepScheduleValidationOptions = [
                {
                    name: 'upkeep_type_id',
                    message: 'Tipe Upkeep harus dipilih'
                },
                {
                    name: 'title',
                    message: 'Judul Siklus Upkeep harus diisi'
                },
                {
                    name: 'site_uuid',
                    message: 'Site harus dipilih'
                },
                ...(IS_MASTER_ADMIN ? [
                    {
                        name: 'site_manager_uuid',
                        message: 'Site Manager harus dipilih'
                    }
                ] : []),
                ...UPKEEP_SCHEDULE_FORM.validateAreaLocations()
            ];

            const upkeepComplaintValidationOptions = [
                {
                    name: 'problem_detail',
                    message: 'Masalah harus diisi'
                },
                {
                    name: 'complaint_site_uuid',
                    message: 'Site harus dipilih'
                },
                {
                    name: 'complaint_area_location_uuid',
                    message: 'Area Location harus dipilih'
                },
                {
                    name: 'complaint_area_uuid',
                    message: 'Area harus dipilih'
                },
                {
                    name: 'complaint_housekeeping_uuid',
                    message: 'Housekeeping harus dipilih'
                },
                {
                    name: 'datetime',
                    message: 'Tanggal dan waktu harus diisi'
                }
            ]

            return validateFormWithOptions(UPKEEP_SCHEDULE_FORM.upkeep_type_id.val() == 1 ? upkeepScheduleValidationOptions : upkeepComplaintValidationOptions);
        },

        handleSubmit: function(e) {
            e.preventDefault();

            if (UPKEEP_SCHEDULE_FORM.upkeep_type_id.val() == 2) return;
            
            var formData = $(this).serializeIncludeDisabled();
            var jsonData = handleArrayData(formData);

            let isValid = UPKEEP_SCHEDULE_FORM.validateForm().isValid;

            // Daily Schedule
            if (UPKEEP_SCHEDULE_FORM.upkeep_type_id.val() == 1 && UPKEEP_SCHEDULE_FORM.cycle_type.val() == 'daily') {
                isValid = UPKEEP_SCHEDULE_FORM.validateDailySchedule().isValid;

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
            if (UPKEEP_SCHEDULE_FORM.upkeep_type_id.val() == 1 && UPKEEP_SCHEDULE_FORM.cycle_type.val() == 'weekly') {
                isValid = UPKEEP_SCHEDULE_FORM.validateWeeklySchedule().isValid;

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
            if (UPKEEP_SCHEDULE_FORM.upkeep_type_id.val() == 1 && UPKEEP_SCHEDULE_FORM.cycle_type.val() == 'monthly') {
                isValid = UPKEEP_SCHEDULE_FORM.validateMonthlySchedule().isValid;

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
            if (UPKEEP_SCHEDULE_FORM.upkeep_type_id.val() == 1 && UPKEEP_SCHEDULE_FORM.cycle_type.val() == 'yearly') {
                isValid = UPKEEP_SCHEDULE_FORM.validateYearlySchedule().isValid;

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

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            submitHandler({
                ...jsonData,
                ...(!INITIAL_UPKEEP_SCHEDULE ? {upkeep_recurrence_type_uuid: UPKEEP_RECURRENCE_TYPE.find(
                    (item) => item.name.toLowerCase() == UPKEEP_SCHEDULE_FORM.cycle_type.val().toLowerCase()
                )?.uuid} : {}),
                area_locations: jsonData.area_locations.map((item) => ({
                    uuid: item.location_uuid,
                    area_housekeeping: item.area_technicians.map((tech) => {
                        return {
                            uuid: tech.uuid,
                            area_uuid: tech.area_uuid,
                            housekeepings: Array.isArray(tech.technicians) ? tech.technicians.join(',') : tech.technicians
                        }
                    })
                })),
            });
        }
    };

    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    UPKEEP_SCHEDULE_FORM.form.on('submit', UPKEEP_SCHEDULE_FORM.handleSubmit);

    UPKEEP_SCHEDULE_FORM.upkeep_type_id.on('change', function () {
        if (UPKEEP_SCHEDULE_FORM.upkeep_type_id.val() == 1) {
            UPKEEP_SCHEDULE_FORM.upkeep_schedule_form_container.show();
            UPKEEP_SCHEDULE_FORM.upkeep_complaint_form_container.hide();
        } else {
            UPKEEP_SCHEDULE_FORM.upkeep_schedule_form_container.hide();
            UPKEEP_SCHEDULE_FORM.upkeep_complaint_form_container.show();
            
            // Fix Select2 layout issue by triggering resize after container is shown
            setTimeout(function() {
                // Trigger Select2 to recalculate its dimensions
                $('#complaint_site_uuid, #complaint_area_location_uuid, #complaint_area_uuid, #complaint_housekeeping_uuid').each(function() {
                    if ($(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2('destroy');
                        $(this).select2({
                            width: '100%'
                        });
                    }
                });
            }, 100);
        }
    });
});
