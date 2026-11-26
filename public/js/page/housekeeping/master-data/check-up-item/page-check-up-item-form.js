$(function() {
  'use strict';
  // reserved for future use
  const site_uuid = $('#site-uuid')
  const area_uuid = $('#area-uuid')
  
  site_uuid.on('change', function (e) {
      e.preventDefault()
      let data = $select2ListData({
          html: area_uuid,
          rowDataFormat: function (dt) {
              return {
                  id: dt.uuid,
                  text: dt.name
              }
          },
          fetchData : {
              urlString: '/housekeeping/master-data/area/list/',
              queryData: {
                  site_uuid: site_uuid.val()
              }
          }
      })
  });
})


