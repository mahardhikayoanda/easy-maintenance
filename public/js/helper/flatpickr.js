

$(".flatpickr-date").flatpickr({
    altInput: true,
    altFormat: "F j, Y",
    dateFormat: "U",
});


$(".flatpickr-daterange").flatpickr({
    altInput: true,
    enableTime: false,
    altFormat: "F j, Y ",
    dateFormat: "U",
    mode: "range"
});

$(".flatpickr-datetime").flatpickr({
    altInput: true,
    altFormat: "F j, Y H:i",
    dateFormat: "U",
    enableTime: true,
})

$(".flatpickr-time").flatpickr({
    enableTime: true,
    noCalendar: true,
    dateFormat: "H:i",
    time_24hr: true,
    defaultHour: 0,
    defaultMinute: 0,
});

$(".flatpickr-week").flatpickr({
    enableTime: false,
    plugins: [new weekSelect({})],
    mode: "single",
    altInput: true,
    altFormat: "F j, Y",
    dateFormat: "U",
});

$(".flatpickr-daterange-datetime").flatpickr({
    altInput: true,
    enableTime: false,
    altFormat: "F j, Y",
    dateFormat: "Y-m-d",
    mode: "range"
});


function calibrateUnix (unixTimeStamp) {
var date = unixTimeStamp.split(" to ")

var timestampInMilliSeconds = date[0]*1000;
var date_1 = new Date(timestampInMilliSeconds).toLocaleDateString("en-US")
var date_1 = date_1 + ' ' + '00:00:00';
date_1 = Math.floor(new Date(date_1).getTime() / 1000)

if (date[1]) {
    var timestampInMilliSeconds = date[1]*1000;
    var date_2 = new Date(timestampInMilliSeconds).toLocaleDateString("en-US")
    var date_2 = date_2 + ' ' + '00:00:00';
    date_2 = Math.floor(new Date(date_2).getTime() / 1000)
}

return date_1 + ( date[1] ? " to "+date_2 : "")

}
