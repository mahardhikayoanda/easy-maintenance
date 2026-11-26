const submitHandler = (data) => {
    console.log("🚀 ~ submitHandler ~ data:", data)
    ajaxJsonUpdate({
      url: '/security/patrol-schedule/' + data.uuid,
      data: data.patrol_type_id == 1 ? {
        patrol_schedule_uuid: data.uuid,
        patrol_schedule_areas: data.area_locations.flatMap((item) => item.area_security.map((security) => ({
          uuid: security.uuid,
          securities: security.securities,
        }))),
        datetime: data.recurring_datetime,
        version: data.version,
        patrol_type_id: data.patrol_type_id,
      } : {...data},
      callback: function (res) {
          $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
          Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: res.message,
          }).then(() => {
              window.location.href = '/security/patrol-schedule/';
          })
      },
    //   errorCallback: function (res) {
    //     $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
    //     Swal.fire({
    //         icon: 'success',
    //         title: 'Berhasil',
    //         text: res.message,
    //     }).then(() => {
    //         window.location.href = '/security/patrol-schedule/';
    //     })
    //   }
    })
}

$(function () {
  'use strict';
  //init variable
  
  const patrolScheduleEdit = {
      form: $('#patrol-schedule-form'),
  }
});
