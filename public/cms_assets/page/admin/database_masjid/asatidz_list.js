$(document).ready(function () {
    $(".select2").select2();
});

var table
table = $('#asatidz-asatidz_list').DataTable({
    "responsive": true,
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "autoWidth": false,

    // Load data for the table's content from an Ajax source
    "ajax": {
        "url": "asatidz/ajax_asatidz_list",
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

$('body').delegate('#btn-add-asatidz', 'click', function (e) {
    clearModal();
    $('#asatidz-modal-form').attr('action', 'asatidz_add');
    $('#btn-submit-modal').text('Add');
    $('#modal-asatidz').modal();
});

$('body').delegate('#btn-update-asatidz', 'click', function (e) {
    clearModal();
    $('#asatidz-modal-form').attr('action', 'asatidz_update');
    $('#btn-submit-modal').text('Update');
    var asatidz_id = $(this).data('id');
    $.ajax({
        url: "asatidz_get",
        type: 'POST',
        dataType: 'json',
        data: {
            asatidz_id: asatidz_id
        },
        success: function (response) {
            if (response.status == 'ok') {
                $('#asatidz-modal-form-asatidz_id').val(response.data.id);
                $('#asatidz-modal-form-name').val(response.data.name);
                $('#asatidz-modal-form-hp').val(response.data.hp);
                $('#asatidz-modal-form-alamat').val(response.data.alamat);
                $('#asatidz-modal-form-bidang').val(response.data.bidang);
            } else
                $('#asatidz-modal-form .alert-danger').removeClass('d-none').children('span').text(response.msg);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
    $('#modal-asatidz').modal();
});

function clearModal() {
    $('#asatidz-modal-form-name').val('');
    $('#asatidz-modal-form-hp').val('');
    $('#asatidz-modal-form-alamat').val('');
    $('#asatidz-modal-form-bidang').val('');
    $('#asatidz-modal-form .alert-warning').addClass('d-none');
    $('#asatidz-modal-form .alert-success').addClass('d-none');
    $('#asatidz-modal-form .alert-danger').addClass('d-none');
    $('.password_help').remove();
}

$('#asatidz-modal-form').validate({
    ignore: {},
    submitHandler: function (form) {
        var target = $(form).attr('action')
        $('#asatidz-modal-form .alert-warning').removeClass('d-none');
        $('#asatidz-modal-form .alert-success').addClass('d-none');
        $('#asatidz-modal-form .alert-danger').addClass('d-none');
        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            success: function (response) {
                $('#asatidz-modal-form .alert-warning').addClass('d-none');
                if (response.status == 'ok') {
                    $('#asatidz-modal-form .alert-success').removeClass('d-none').children('span').text(response.msg);
                    $('#modal-asatidz').modal('hide');
                    table.ajax.reload(null, false);
                } else
                    $('#asatidz-modal-form .alert-danger').removeClass('d-none').children('span').html(response.msg + "<br>Description: " + response.desc);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});


$('body').delegate('[data-click="swal-confirmation-delete"]', 'click', function (e) {
    var asatidz_id = $(this).data('id');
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
                url: 'asatidz_delete',
                type: 'POST',
                dataType: 'json',
                data: {
                    asatidz_id: asatidz_id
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