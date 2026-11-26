function datatableHandleFetchData ({html, url, column, fnRowCallback = null, searching = true, serverSide=true,rowReorder= false,aoColumnDefs=null, moreOptions={}}, withAction = true) {

    if (withAction) column.push({ width: '10%',title: "Action", data: 'action' })
   return html.DataTable({
        rowReorder: rowReorder,
        destroy: true,
        responsive: true,
        serverSide: serverSide,
        async: true,
        ordering: true,
        searching: searching,
        processing: true,
        paginate: true,
        "language": {
            processing: '<div style="margin-top:-25px"><i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span></div>'
        },
        "ajax": url,
        columns: column,
        fnRowCallback : fnRowCallback,
        aoColumnDefs:aoColumnDefs,
        ...moreOptions
    });
}

function datatableHandleEvent ({html, onEvent, classEvent, triggerEvent}) {
    html.on( onEvent , classEvent, triggerEvent);
}

function refreshDataTable(datatable_id){
    $("#" + datatable_id).DataTable().ajax.reload(null, false);
}

function datatableHandleDelete ({html,url=null,callBack=null,requestCallBack=null}) {
    html.on( 'click', 'tbody .delete', function (e) {
        e.preventDefault();
        const version = $(this).data('version');
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Anda tidak akan dapat mengembalikan ini!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, tolong hapus!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true,
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                if (requestCallBack!=null) {
                    requestCallBack(this)
                }else {
                    fetch(url + this.value, {
                        headers: {
                            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content'),
                            'Content-Type': 'application/json'
                        },
                        method: 'DELETE',
                        body: JSON.stringify({
                            version: version
                        })
                    }).then((res)  => {
                        if (res.status == 200){
                            if (callBack!=null) {
                                callBack()
                            }
                            Swal.fire('Success', 'Data berhasil dihapus','success')
                        } else {
                            let result = res.json()
                            Swal.fire('Error', result.message,'error')
                        }
                        html.DataTable().ajax.reload(null, false);
                    })
                    .catch((err) => {
                        console.log(err)
                    })
                }
            }
        })
    });
}

function serverSideDatatableHandleDelete ({html,url,callback = null}) {
    html.on( 'click', 'tbody .delete', function (e) {
        e.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You will not be able to return this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, please delete',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true,
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(url + this.value, {
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    method: 'DELETE'
                }).then((res)  => {
                    if (res.status == 200) {
                    Swal.fire('Success', 'Data deleted successfully','success')
                    html.DataTable().row( $(this).parents('tr') ).remove().draw();
                    if (callback!=null) {
                        callback()
                    }
                    } else {
                        Swal.fire('Oops', 'Failed to delete data','error')
                    }

                })
                .catch(err => console.log(err))
            }
        })
    });
}

