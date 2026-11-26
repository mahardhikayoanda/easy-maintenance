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

    // const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    // const DAYS_ENG = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    const YEARS = Array.from({ length: 16 }, (_, i) => i + (new Date().getFullYear() - 5));

    const PATROL_RECURRING = {
        patrol_type_id: $('#patrol-type-id'),
        schedule_form: $('#patrol-schedule-form'),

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
                PATROL_RECURRING.daily_schedule.show();
                PATROL_RECURRING.weekly_schedule.hide();
                PATROL_RECURRING.monthly_schedule.hide();
                PATROL_RECURRING.yearly_schedule.hide();
            } else if (elm.value == 'weekly') {
                PATROL_RECURRING.weekly_schedule.show();
                PATROL_RECURRING.daily_schedule.hide();
                PATROL_RECURRING.monthly_schedule.hide();
                PATROL_RECURRING.yearly_schedule.hide();
            } else if (elm.value == 'monthly') {
                PATROL_RECURRING.monthly_schedule.show();
                PATROL_RECURRING.daily_schedule.hide();
                PATROL_RECURRING.weekly_schedule.hide();
                PATROL_RECURRING.yearly_schedule.hide();
            } else if (elm.value == 'yearly') {
                PATROL_RECURRING.yearly_schedule.show();
                PATROL_RECURRING.daily_schedule.hide();
                PATROL_RECURRING.weekly_schedule.hide();
                PATROL_RECURRING.monthly_schedule.hide();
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
            PATROL_RECURRING.weekly_days.append(html);
        },

        onWeeklyDateChange: (elm) => {
            
            const startDate = PATROL_RECURRING.weekly_start_date.val();
            const endDate = PATROL_RECURRING.weekly_end_date.val();

            if (!startDate || !endDate) return;

            const dateRange = createDaysRange(Number(startDate) * 1000, Number(endDate) * 1000).map((d) => d.day());
            
            PATROL_RECURRING.weekly_days.empty();
            const uniqueDays = [...new Set(dateRange)].sort((a, b) => a - b);
            uniqueDays.forEach((day, index) => PATROL_RECURRING.renderWeeklyScheduleDays(day, index));
        },

        renderMonthlySchedule: (date, index) => {
            const dateObj = dayjs(date);
            const month = dateObj.month();

            let html = 
            `<div class="col-3 form-group">
                <label>${dateObj.format('MMMM YYYY')}</label>
                <input type="text" class="flatpickr-date form-control" placeholder="Masukkan Tanggal" name="monthly_dates[${index}]" id="monthly-date-${month}" value="">
            </div>`

            PATROL_RECURRING.monthly_months.append(html);

            $(`#monthly-date-${month}`).flatpickr({
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "U",
                minDate: dateObj.startOf('month').unix() * 1000,
                maxDate: dateObj.endOf('month').unix() * 1000,
            })
        },
        
        onMonthlyDateChange: (elm) => {
            const startDate = Number(PATROL_RECURRING.monthly_start_date.val()) * 1000;
            const endDate = Number(PATROL_RECURRING.monthly_end_date.val()) * 1000;

            if (!startDate || !endDate) return;
            
            const dateRange = createMonthsRange(startDate, endDate);

            PATROL_RECURRING.monthly_months.empty();
            dateRange.forEach((date, index) => PATROL_RECURRING.renderMonthlySchedule(date, index));
        },

        renderYearlyScheduleYears: (year, index) => {
            let html = 
            `<div class="col-3 form-group">
                <label>${year}</label>
                <input type="text" class="flatpickr-date form-control" placeholder="Masukkan Tanggal" name="yearly_dates[${index}]" id="yearly-date-${year}" value="">
            </div>`

            PATROL_RECURRING.yearly_years.append(html);

            $(`#yearly-date-${year}`).flatpickr({
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "U",
                minDate: dayjs(`${year}-01-01`).unix() * 1000,
                maxDate: dayjs(`${year}-12-31`).unix() * 1000,
            })
        },

        onYearlyDateChange: (elm) => {
            const startYear = Number(PATROL_RECURRING.yearly_select_start.val());
            const endYear = Number(PATROL_RECURRING.yearly_select_end.val());

            if (!startYear || !endYear) return;

            PATROL_RECURRING.yearly_years.empty();
            for (let year = startYear; year <= endYear; year++) {
                PATROL_RECURRING.renderYearlyScheduleYears(year, year - startYear);
            }
        },
    }

    if (PATROL_RECURRING.patrol_type_id.val() == 2) {
        PATROL_RECURRING.schedule_form.addClass('display-none')
    }

    PATROL_RECURRING.cycle_type.on('change', function () {
        PATROL_RECURRING.onChangeCycleType(this)
    })

    // Daily Schedule
    PATROL_RECURRING.daily_start_date.on('change', function () {
        PATROL_RECURRING.daily_end_date.attr('disabled', false);
        PATROL_RECURRING.daily_end_date.val('');
        PATROL_RECURRING.daily_end_date.flatpickr({
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "U",
            minDate: Number($(this).val()) * 1000,
        })
    })


    // Weekly Schedule
    PATROL_RECURRING.weekly_start_date.on('change', function () {
        PATROL_RECURRING.onWeeklyDateChange(this);

        PATROL_RECURRING.weekly_end_date.attr('disabled', false);
        PATROL_RECURRING.weekly_end_date.val('');
        PATROL_RECURRING.weekly_end_date.flatpickr({
            enableTime: false,
            plugins: [new weekSelect({})],
            mode: "single",
            minDate: Number($(this).val()) * 1000,
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "U",
        })
    })
    PATROL_RECURRING.weekly_end_date.on('change', function () {
        PATROL_RECURRING.onWeeklyDateChange(this)
    })

    // Monthly Schedule
    PATROL_RECURRING.monthly_start_date.on('change', function () {
        PATROL_RECURRING.onMonthlyDateChange(this);

        PATROL_RECURRING.monthly_end_date.attr('disabled', false);
        PATROL_RECURRING.monthly_end_date.val('');
        const flatpickrInstance = PATROL_RECURRING.monthly_end_date.flatpickr({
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

    PATROL_RECURRING.monthly_end_date.on('change', function () {
        PATROL_RECURRING.onMonthlyDateChange(this)
    })

    // Yearly Schedule
    PATROL_RECURRING.yearly_select_start.on('change', function () {
        PATROL_RECURRING.yearly_select_end.attr('disabled', false);
        PATROL_RECURRING.yearly_select_end.val('');
        PATROL_RECURRING.yearly_select_end.html('');
        
        if ($(this).val() == '') {
            PATROL_RECURRING.yearly_select_end.attr('disabled', true);
            return;
        };


        PATROL_RECURRING.yearly_select_end.append(`<option value="">--Pilih Tahun--</option>`);
        YEARS.forEach(year => {
            if (year >= Number($(this).val())) {
                PATROL_RECURRING.yearly_select_end.append(`<option value="${year}">${year}</option>`);
            }
        })
    })

    PATROL_RECURRING.yearly_select_end.on('change', function () {
        PATROL_RECURRING.onYearlyDateChange(this)
    })

    $(document).ready(function () {
        PATROL_RECURRING.daily_start_date.flatpickr({
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "U",
            minDate: dayjs().subtract(2, 'year').unix() * 1000,
        })

        PATROL_RECURRING.weekly_start_date.flatpickr({
            enableTime: false,
            altInput: true,
            altFormat: "F j, Y",
            plugins: [new weekSelect({})],
            dateFormat: "U",
            mode: "single",
            minDate: dayjs().subtract(2, 'year').unix() * 1000,
        })

        PATROL_RECURRING.monthly_start_date.flatpickr({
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


