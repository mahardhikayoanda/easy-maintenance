$(function () {
    'use strict';
    //init variable
    const datatable = $('#datatable')

    fetchData()

    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: [ 'dayGrid' ],
        header: {
            right: 'addEventButton'
        },
        customButtons: {
            addEventButton: {
                text: 'add event...',
                click: function() {
                    $('#exampleModal').modal('show');
                    var dateStr = prompt('Enter a date in YYYY-MM-DD format');
                    var date = new Date(dateStr + 'T00:00:00'); // will be in local time

                    if (!isNaN(date.valueOf())) { // valid?
                        calendar.addEvent({
                            id: 1,
                            title: 'dynamic event',
                            start: date,
                            allDay: true
                        });
                        alert('Great. Now, update your database...');
                    } else {
                        alert('Invalid date.');
                    }
                }
            }
        },
        eventClick: function(info) {
            alert('Event: ' + info.event.id);
            alert('Event: ' + info.event.title);
            alert('Coordinates: ' + info.jsEvent.pageX + ',' + info.jsEvent.pageY);
            alert('View: ' + info.view.type);

            // change the border color just for fun
            info.el.style.borderColor = 'red';
        }
    });



    calendar.render();
    calendar.gotoDate('2022-04-01')

    function fetchData () {

        let query = new URLSearchParams({
        }).toString()

        datatableHandleFetchData({
            html: datatable,
            url: '/asset-category/grid?'+query,
            column : [
                { title: "Kategori", data: 'name' },
                { title: "Kode", data: 'code' },
                { title: "Action", data: 'action' },
            ]
        })

    }

    datatableHandleDelete({
        html: datatable,
        url : '/asset-category/'
    })
})
