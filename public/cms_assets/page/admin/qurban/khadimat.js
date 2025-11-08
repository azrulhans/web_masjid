$(document).ready(function () {
    $(".select2").select2();
    $(".multiple-select2").select2();
});

var table
table = $('#pequrban-khadimat_list').DataTable({
    "responsive": true,
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "autoWidth": false,
    "order": [],
    // Load data for the table's content from an Ajax source
    "ajax": {
        "url": "qurban/ajax_khadimat_list",
        "type": "POST",
        "data": function (data) {
            data.tags = get_tags()
        }
    },

    "createdRow": function (row, data, rowIndex) {
        $.each($('td', row), function (colIndex) {
            $(this).attr('nowrap', "");
        });
    },

    //Set column definition initialisation properties.
    "columnDefs": [
        {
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

$('body').delegate('.form-check-input', 'change', function (e) {
    reload_table();
});

function get_tags() {
    var tags_arr = [];
    var arr_count = $('.tags_checkbox').length

    for (let index = 1; index <= arr_count; index++) {
        if ($('#tags_checkbox_' + index + ':checked').length > 0) {
            tags_arr.push($('#tags_checkbox_' + index + ':checked').val());
        }
    }
    return tags_arr;
}

$('body').delegate('#btn-add-khadimat', 'click', function (e) {
    clearModal();
    $('#khadimat-modal-form').attr('action', 'qurban/ajax_khadimat_add');
    $('#btn-submit-modal').text('Add');
    $('#modal-khadimat').modal();
});

$('body').delegate('#btn-update-khadimat', 'click', function (e) {
    clearModal();
    $('#khadimat-modal-form').attr('action', 'qurban/ajax_khadimat_update');
    $('#btn-submit-modal').text('Update');
    var id = $(this).data('id');
    $.ajax({
        url: "qurban/ajax_khadimat_get",
        type: 'POST',
        dataType: 'json',
        data: {
            id: id
        },
        success: function (response) {
            if (response.status == 'ok') {
                $('#khadimat-modal-form-id').val(response.data.id);
                $('#khadimat-modal-form-tipe_qurban').val(response.data.tipe_qurban).trigger('change');
                $('#khadimat-modal-form-khadimat_list').val(response.data.khadimat_list);
                $('#khadimat-modal-form-hp').val(response.data.hp);
                $('#khadimat-modal-form-pesanan').val(response.data.pesanan);
                $('#khadimat-modal-form-alamat_form').val(response.data.alamat_form);
            } else
                $('#khadimat-modal-form .alert-danger').removeClass('d-none').children('span').text(response.msg);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
    $('#modal-khadimat').modal();
});

function clearModal() {
    $('#khadimat-modal-form-tipe_qurban').val(1).trigger('change');
    $('#khadimat-modal-form-khadimat_list').text('');
    $('#khadimat-modal-form-hp').val('');
    $('#khadimat-modal-form-alamat_form').val('');
    $('#khadimat-modal-form-pesanan').text('');
    $('#khadimat-modal-form-catatan').val('');
    $('#khadimat-modal-form-status_ongkos').val(0).trigger('change');
}

$('#khadimat-modal-form').validate({
    ignore: {},
    submitHandler: function (form) {
        var target = $(form).attr('action')
        $('#khadimat-modal-form .alert-warning').removeClass('d-none');
        $('#khadimat-modal-form .alert-success').addClass('d-none');
        $('#khadimat-modal-form .alert-danger').addClass('d-none');
        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            success: function (response) {
                $('#khadimat-modal-form .alert-warning').addClass('d-none');
                if (response.status == 'ok') {
                    $('#khadimat-modal-form .alert-success').removeClass('d-none').children('span').text(response.msg);
                    $('#modal-khadimat').modal('hide');
                    reload_table();
                } else
                    $('#khadimat-modal-form .alert-danger').removeClass('d-none').children('span').html(response.msg + "<br>Description: " + response.desc);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});


$('body').delegate('[data-click="swal-confirmation-delete"]', 'click', function (e) {
    var id = $(this).data('id');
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
                url: 'qurban/ajax_khadimat_delete',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id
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
                            reload_table();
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