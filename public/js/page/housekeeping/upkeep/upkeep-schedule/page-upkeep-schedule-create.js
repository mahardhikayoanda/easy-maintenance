const submitHandler = (data) => {
  $ajaxStore({
      url: '/housekeeping/upkeep-schedule',
      method: 'POST',
      data: JSON.stringify(data),
      callBack: function (res) {
          $("#submit-schedule").empty().text('Simpan').removeAttr('disabled');
          Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: res.message,
          }).then(() => {
              window.location.href = '/housekeeping/upkeep-schedule';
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
          'Content-Type': 'application/json; charset=utf-8',
          'Accept': 'application/json'
      }
  })
}

$(function () {
  'use strict';
  //init variable
  
  const upkeepScheduleCreate = {
      form: $('#upkeep-schedule-form'),
  }
});
