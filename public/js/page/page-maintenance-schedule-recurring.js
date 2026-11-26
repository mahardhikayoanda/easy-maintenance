const createDaysRange = (startDate, endDate) => {
    if (!startDate || !endDate) return [];

    let startDateObj = dayjs(startDate);
    let endDateObj = dayjs(endDate);
    let dateRange = [];

    while (startDateObj.isBefore(endDateObj)) {
        dateRange.push(startDateObj);
        startDateObj = startDateObj.add(1, 'day');
    }
    
    return [...dateRange, endDateObj];
};
const createMonthsRange = (startDate, endDate) => {
    if (!startDate || !endDate) return [];

    let startDateObj = dayjs(startDate);
    let endDateObj = dayjs(endDate);
    let dateRange = [];

    while (startDateObj.isBefore(endDateObj)) {
        dateRange.push(startDateObj.format('YYYY-MM-DD'));
        startDateObj = startDateObj.add(1, 'month');
    }

    return [...dateRange, endDateObj.format('YYYY-MM-DD')];
};

$(function () {
    'use strict';
    //init variable

    const YEARS = Array.from({ length: 16 }, (_, i) => i + (new Date().getFullYear() - 5));

    const maintenanceScheduleRecurring = {
        maintenance_type_id: $('#maintenance-type-id'),
        schedule_form: $('#schedule-form'),

        cycle_type: $('#cycle-type'),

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

        onChangeCycleType: (elm) => {
            if (elm.value == 'daily') {
                maintenanceScheduleRecurring.daily_schedule.show();
                maintenanceScheduleRecurring.weekly_schedule.hide();
                maintenanceScheduleRecurring.monthly_schedule.hide();
                maintenanceScheduleRecurring.yearly_schedule.hide();
            } else if (elm.value == 'weekly') {
                maintenanceScheduleRecurring.weekly_schedule.show();
                maintenanceScheduleRecurring.daily_schedule.hide();
                maintenanceScheduleRecurring.monthly_schedule.hide();
                maintenanceScheduleRecurring.yearly_schedule.hide();
            } else if (elm.value == 'monthly') {
                maintenanceScheduleRecurring.monthly_schedule.show();
                maintenanceScheduleRecurring.daily_schedule.hide();
                maintenanceScheduleRecurring.weekly_schedule.hide();
                maintenanceScheduleRecurring.yearly_schedule.hide();
            } else if (elm.value == 'yearly') {
                maintenanceScheduleRecurring.yearly_schedule.show();
                maintenanceScheduleRecurring.daily_schedule.hide();
                maintenanceScheduleRecurring.weekly_schedule.hide();
                maintenanceScheduleRecurring.monthly_schedule.hide();
            }
        },

        renderWeeklyScheduleDays: (day, index) => {
            const dayname = DAYS[day];
            let html = 
            `<div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" value="${day}" id="weekly-days-${day}" name="weekly_days">
                <label class="form-check-label" for="weekly-days-${day}" name="weekly_days">
                    ${dayname}
                </label>
            </div>`;
            maintenanceScheduleRecurring.weekly_days.append(html);
        },

        onWeeklyDateChange: (elm) => {
            
            const startDate = maintenanceScheduleRecurring.weekly_start_date.val();
            const endDate = maintenanceScheduleRecurring.weekly_end_date.val();

            if (!startDate || !endDate) return;

            const dateRange = createDaysRange(Number(startDate) * 1000, Number(endDate) * 1000).map((d) => d.day());
            
            maintenanceScheduleRecurring.weekly_days.empty();
            const uniqueDays = [...new Set(dateRange)].sort((a, b) => a - b);
            uniqueDays.forEach((day, index) => maintenanceScheduleRecurring.renderWeeklyScheduleDays(day, index));
        },

        renderMonthlySchedule: (date, index) => {
            const dateObj = dayjs(date);
            const month = dateObj.month();

            let html = 
            `<div class="col-3 form-group">
                <label>${dateObj.format('MMMM YYYY')}</label>
                <input type="text" class="flatpickr-date form-control" placeholder="Masukkan Tanggal" name="monthly_dates[${index}]" id="monthly-date-${month}" value="">
            </div>`

            maintenanceScheduleRecurring.monthly_months.append(html);

            $(`#monthly-date-${month}`).flatpickr({
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "U",
                minDate: dateObj.startOf('month').unix() * 1000,
                maxDate: dateObj.endOf('month').unix() * 1000,
            })
        },
        
        onMonthlyDateChange: (elm) => {
            const startDate = Number(maintenanceScheduleRecurring.monthly_start_date.val()) * 1000;
            const endDate = Number(maintenanceScheduleRecurring.monthly_end_date.val()) * 1000;

            if (!startDate || !endDate) return;
            
            const dateRange = createMonthsRange(startDate, endDate);

            maintenanceScheduleRecurring.monthly_months.empty();
            dateRange.forEach((date, index) => maintenanceScheduleRecurring.renderMonthlySchedule(date, index));
        },

        renderYearlyScheduleYears: (year, index) => {
            let html = 
            `<div class="col-3 form-group">
                <label>${year}</label>
                <input type="text" class="flatpickr-date form-control" placeholder="Masukkan Tanggal" name="yearly_dates[${index}]" id="yearly-date-${year}" value="">
            </div>`

            maintenanceScheduleRecurring.yearly_years.append(html);

            $(`#yearly-date-${year}`).flatpickr({
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "U",
                minDate: dayjs(`${year}-01-01`).unix() * 1000,
                maxDate: dayjs(`${year}-12-31`).unix() * 1000,
            })
        },

        onYearlyDateChange: (elm) => {
            const startYear = Number(maintenanceScheduleRecurring.yearly_select_start.val());
            const endYear = Number(maintenanceScheduleRecurring.yearly_select_end.val());

            if (!startYear || !endYear) return;

            maintenanceScheduleRecurring.yearly_years.empty();
            for (let year = startYear; year <= endYear; year++) {
                maintenanceScheduleRecurring.renderYearlyScheduleYears(year, year - startYear);
            }
        },
    }

    if (maintenanceScheduleRecurring.maintenance_type_id.val() == 2) {
        maintenanceScheduleRecurring.schedule_form.addClass('display-none')
    }

    maintenanceScheduleRecurring.cycle_type.on('change', function () {
        maintenanceScheduleRecurring.onChangeCycleType(this)
    })

    // Daily Schedule
    maintenanceScheduleRecurring.daily_start_date.on('change', function () {
        maintenanceScheduleRecurring.daily_end_date.attr('disabled', false);
        maintenanceScheduleRecurring.daily_end_date.val('');
        maintenanceScheduleRecurring.daily_end_date.flatpickr({
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "U",
            minDate: Number($(this).val()) * 1000,
        })
    })


    // Weekly Schedule
    maintenanceScheduleRecurring.weekly_start_date.on('change', function () {
        maintenanceScheduleRecurring.onWeeklyDateChange(this);

        maintenanceScheduleRecurring.weekly_end_date.attr('disabled', false);
        maintenanceScheduleRecurring.weekly_end_date.val('');
        maintenanceScheduleRecurring.weekly_end_date.flatpickr({
            enableTime: false,
            plugins: [new weekSelect({})],
            mode: "single",
            minDate: Number($(this).val()) * 1000,
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "U",
        })
    })
    maintenanceScheduleRecurring.weekly_end_date.on('change', function () {
        maintenanceScheduleRecurring.onWeeklyDateChange(this)
    })

    // Monthly Schedule
    maintenanceScheduleRecurring.monthly_start_date.on('change', function () {
        maintenanceScheduleRecurring.onMonthlyDateChange(this);

        maintenanceScheduleRecurring.monthly_end_date.attr('disabled', false);
        maintenanceScheduleRecurring.monthly_end_date.val('');
        const flatpickrInstance = maintenanceScheduleRecurring.monthly_end_date.flatpickr({
            altInput: true,
            altFormat: "MMMM YYYY",
            minDate: Number($(this).val()) * 1000,
            plugins: [new monthSelectPlugin({
                dateFormat: "U",
                mode: "single",
            })],
        })

        flatpickrInstance.set('minDate', dayjs(Number($(this).val()) * 1000).format("YYYY-MM-DD"));
    })

    maintenanceScheduleRecurring.monthly_end_date.on('change', function () {
        maintenanceScheduleRecurring.onMonthlyDateChange(this)
    })

    // Yearly Schedule
    maintenanceScheduleRecurring.yearly_select_start.on('change', function () {
        maintenanceScheduleRecurring.yearly_select_end.attr('disabled', false);
        maintenanceScheduleRecurring.yearly_select_end.val('');
        maintenanceScheduleRecurring.yearly_select_end.html('');
        
        if ($(this).val() == '') {
            maintenanceScheduleRecurring.yearly_select_end.attr('disabled', true);
            return;
        };


        maintenanceScheduleRecurring.yearly_select_end.append(`<option value="">--Pilih Tahun--</option>`);
        YEARS.forEach(year => {
            if (year >= Number($(this).val())) {
                maintenanceScheduleRecurring.yearly_select_end.append(`<option value="${year}">${year}</option>`);
            }
        })
    })

    maintenanceScheduleRecurring.yearly_select_end.on('change', function () {
        maintenanceScheduleRecurring.onYearlyDateChange(this)
    })

    $(document).ready(function () {
        maintenanceScheduleRecurring.daily_start_date.flatpickr({
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "U",
            minDate: dayjs().subtract(2, 'year').unix() * 1000,
        })

        maintenanceScheduleRecurring.weekly_start_date.flatpickr({
            enableTime: false,
            altInput: true,
            altFormat: "F j, Y",
            plugins: [new weekSelect({})],
            dateFormat: "U",
            mode: "single",
            minDate: dayjs().subtract(2, 'year').unix() * 1000,
        })

        maintenanceScheduleRecurring.monthly_start_date.flatpickr({
            altInput: true,
            altFormat: "MMMM YYYY",
            plugins: [new monthSelectPlugin({
                dateFormat: "U",
                minDate: dayjs().subtract(2, 'year').unix() * 1000,
                mode: "single",
            })],
        })
    })
})


