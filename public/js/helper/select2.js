
const select = $('select')
select.select2();

function $select2ListData ({html, rowDataFormat, fetchData, selected_value=null, maximumSelectionLength=null, disabledEmpty=false}) {
    html.select2()
    html.empty()
    $listDatafetch(fetchData).then((res) => {
        var data = []

        if (!disabledEmpty) {
            data.unshift({
                id: '',
                text: '-- Choose Data --'
            })
        }

        res.data.forEach((dt,index) => {
            data[index+(disabledEmpty ? 0 : 1)] = rowDataFormat(dt)
        });
        html.each((_i, e) => {
            var $e = $(e);
            var select2Options = {
                tags: false,
                dropdownParent: $e.parent(),
                data: data,
            };
            
            // Add maximum selection length if specified and element is multiple
            if (maximumSelectionLength !== null && $e.attr('multiple')) {
                select2Options.maximumSelectionLength = maximumSelectionLength;
            }
            
            $e.select2(select2Options);
        })

        if (selected_value!=null && selected_value!='')
        html.val(selected_value).trigger('change')
    }).catch((err) => {
        console.log(err)
    })

}

// $ajaxSelect2ListData({html: site_category_filter, url : '/site-category/get'},
// function (dt) {
//     return {
//         text: dt.name,
//         id: dt.uuid
//     }
// })

function $ajaxSelect2ListData ({html, url, minimumInputLength = 2, maximumSelectionLength = null}, returnDataCallback) {
    var select2Options = {
        minimumInputLength: minimumInputLength,
        tags: false,
        ajax: {
            url: url,
            dataType: 'json',
            type: "GET",
            quietMillis: 1000,
            data: function (search_param) {
                return {
                    search_param: search_param
                };
            },
            processResults: function (data) {
                return {
                    results: $.map(data.data, returnDataCallback)
                };
            }
        }
    };
    
    // Add maximum selection length if specified and element is multiple
    if (maximumSelectionLength !== null && html.attr('multiple')) {
        select2Options.maximumSelectionLength = maximumSelectionLength;
    }
    
    html.select2(select2Options);
}


