const submitHandler = (data) => {
    ajaxJsonUpdate({
        url: '/housekeeping/upkeep-schedule/' + data.uuid,
        data: data.upkeep_type_id == 1 ? {
            upkeep_type_id: data.upkeep_type_id,
            upkeep_schedule_uuid: data.uuid,
            upkeep_schedule_areas: data.area_locations.flatMap((item) => item.area_housekeeping.map((housekeeping) => ({
                uuid: housekeeping.uuid,
                housekeepings: housekeeping.housekeepings,
            }))),
            datetime: data.recurring_datetime,
            version: data.version,
        } : {...data},
        callback: function (res) {
            $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: res.message,
            }).then(() => {
                window.location.href = '/housekeeping/upkeep-schedule';
            })
        },
    })
}

$(function () {
  'use strict';
  //init variable
  
  const upkeepScheduleEdit = {
      form: $('#upkeep-schedule-form'),
  }
});
