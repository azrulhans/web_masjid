$(document).ready(function () {
    $(".select2").select2();
});

var table
table = $('#waktu_kegiatan-waktu_kegiatan_list').DataTable({
    "responsive": true,
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "autoWidth": false,

    // Load data for the table's content from an Ajax source
    "ajax": {
        "url": "waktu_kegiatan/ajax_waktu_kegiatan_list",
        "type": "POST",
        "data": function (data) { }
    },

    "createdRow": function (row, data, rowIndex) {
        $.each($('td', row), function (colIndex) {
            $(this).attr('nowrap', "");
        });
    },

    //Set column definition initialisation properties.
    "columnDefs": [{
        "targets": [0, -1],
        "orderable": false, //set not orderable
    },
    {
        "className": "with-btn",
        "targets": [-1]
    }
    ],
});

function reload_table() {
    table.ajax.reload(null, false);
}

$('body').delegate('#btn-add-waktu_kegiatan', 'click', function (e) {
    clearModal();
    $('#waktu_kegiatan-modal-form').attr('action', 'waktu_kegiatan_add');
    $('#btn-submit-modal').text('Add');
    $('#modal-waktu_kegiatan').modal();
});

$('body').delegate('#btn-update-waktu_kegiatan', 'click', function (e) {
    clearModal();
    $('#waktu_kegiatan-modal-form').attr('action', 'waktu_kegiatan_update');
    $('#btn-submit-modal').text('Update');
    var waktu_kegiatan_id = $(this).data('id');
    $.ajax({
        url: "waktu_kegiatan_get",
        type: 'POST',
        dataType: 'json',
        data: {
            waktu_kegiatan_id: waktu_kegiatan_id
        },
        success: function (response) {
            if (response.status == 'ok') {
                $('#waktu_kegiatan-modal-form-waktu_kegiatan_id').val(response.data.id);
                $('#waktu_kegiatan-modal-form-name').val(response.data.name);
                $('#waktu_kegiatan-modal-form-waktu').val(response.data.waktu);
            } else
                $('#waktu_kegiatan-modal-form .alert-danger').removeClass('d-none').children('span').text(response.msg);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
    $('#modal-waktu_kegiatan').modal();
});

function clearModal() {
    $('#waktu_kegiatan-modal-form-name').val('');
    $('#waktu_kegiatan-modal-form-waktu').val('');
    $('#waktu_kegiatan-modal-form .alert-warning').addClass('d-none');
    $('#waktu_kegiatan-modal-form .alert-success').addClass('d-none');
    $('#waktu_kegiatan-modal-form .alert-danger').addClass('d-none');
    $('.password_help').remove();
}

$('#waktu_kegiatan-modal-form').validate({
    ignore: {},
    submitHandler: function (form) {
        var target = $(form).attr('action')
        $('#waktu_kegiatan-modal-form .alert-warning').removeClass('d-none');
        $('#waktu_kegiatan-modal-form .alert-success').addClass('d-none');
        $('#waktu_kegiatan-modal-form .alert-danger').addClass('d-none');
        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            success: function (response) {
                $('#waktu_kegiatan-modal-form .alert-warning').addClass('d-none');
                if (response.status == 'ok') {
                    $('#waktu_kegiatan-modal-form .alert-success').removeClass('d-none').children('span').text(response.msg);
                    $('#modal-waktu_kegiatan').modal('hide');
                    table.ajax.reload(null, false);
                } else
                    $('#waktu_kegiatan-modal-form .alert-danger').removeClass('d-none').children('span').html(response.msg + "<br>Description: " + response.desc);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});


$('body').delegate('[data-click="swal-confirmation-delete"]', 'click', function (e) {
    var waktu_kegiatan_id = $(this).data('id');
    e.preventDefault();
    playAudio('fail');
    Swal.fire({
        title: 'Are you sure?',
        text: 'You will not be able to recover this data!',
        icon: 'warning',
        confirmButtonText: 'Yes',
        showCancelButton: true,
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Processing...', '', '', {
                showCancelButton: false,
                showConfirmButton: false,
            });
            $.ajax({
                url: 'waktu_kegiatan_delete',
                type: 'POST',
                dataType: 'json',
                data: {
                    waktu_kegiatan_id: waktu_kegiatan_id
                },
                success: function (response) {
                    if (response.status == 'ok') {
                        Swal.fire({
                            title: 'Delete Success...',
                            icon: 'success',
                            showCancelButton: false,
                            showConfirmButton: false,
                            timer: 1000
                        }).then(function () {
                            table.ajax.reload(null, false);
                        });
                    } else {
                        Swal.fire({
                            title: 'Delete Failed...',
                            icon: 'error',
                            showCancelButton: false,
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    // alert(textStatus, errorThrown);
                    Swal.fire({
                        title: 'Error!',
                        text: textStatus,
                        icon: 'error',
                        showCancelButton: false,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        }
    })
});