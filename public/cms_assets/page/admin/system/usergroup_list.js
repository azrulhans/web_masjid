$(document).ready(function () {
});

var table
table = $('#usergroup-usergroup_list').DataTable({
    "responsive": true,
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "autoWidth": false,

    // Load data for the table's content from an Ajax source
    "ajax": {
        "url": "usergroup/ajax_usergroup_list",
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
        "targets": "_all",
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

$('body').delegate('#btn-add-usergroup', 'click', function (e) {
    $('#usergroup-modal-form .alert-warning').addClass('d-none');
    $('#usergroup-modal-form .alert-success').addClass('d-none');
    $('#usergroup-modal-form .alert-danger').addClass('d-none');
    $('#usergroup-modal-form-name').val('');
    $('#usergroup-modal-form').attr('action', 'usergroup_add');
    $('#btn-submit-modal').text('Add');
    $('#modal-usergroup').modal();
});

$('body').delegate('#usergroup-modal-form-group', 'change', function (e) {
    if ($(this).val() != 3) {
        $('#usergroup-modal-form-provider option').prop('disabled', true)
        $('#usergroup-modal-form-provider option[value=""]').prop('disabled', false)
        $('#usergroup-modal-form-provider').val("").trigger('change')
    } else {
        $('#usergroup-modal-form-provider option').prop('disabled', false)
    }
});

$('body').delegate('#btn-update-usergroup', 'click', function (e) {
    $('#usergroup-modal-form .alert-warning').addClass('d-none');
    $('#usergroup-modal-form .alert-success').addClass('d-none');
    $('#usergroup-modal-form .alert-danger').addClass('d-none');
    $('#usergroup-modal-form-name').val('');
    $('#usergroup-modal-form').attr('action', 'usergroup_update');
    $('#btn-submit-modal').text('Update');
    var id = $(this).data('id');
    $.ajax({
        url: "usergroup_get",
        type: 'POST',
        dataType: 'json',
        data: {
            id: id
        },
        success: function (response) {
            if (response.status == 'ok') {
                $('#usergroup-modal-form-id').val(response.data.id);
                $('#usergroup-modal-form-name').val(response.data.name);
                $('#usergroup-modal-form-abbr').val(response.data.abbr);
            } else
                $('#usergroup-modal-form .alert-danger').removeClass('d-none').children('span').text(response.msg);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
    $('#modal-usergroup').modal();
});

$('#usergroup-modal-form').validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        var target = $(form).attr('action')
        $('#usergroup-modal-form .alert-warning').removeClass('d-none');
        $('#usergroup-modal-form .alert-success').addClass('d-none');
        $('#usergroup-modal-form .alert-danger').addClass('d-none');
        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            success: function (response) {
                $('#usergroup-modal-form .alert-warning').addClass('d-none');
                if (response.status == 'ok') {
                    $('#usergroup-modal-form .alert-success').removeClass('d-none').children('span').text(response.msg);
                    $('#modal-usergroup').modal('hide');
                    table.ajax.reload(null, false);
                } else
                    $('#usergroup-modal-form .alert-danger').removeClass('d-none').children('span').html(response.msg + "<br>Description: " + response.desc);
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
                url: 'usergroup_delete',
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

$('body').delegate('#btn-access-usergroup', 'click', function () {
    var id = $(this).data('id');
    $('#useraccess-form [type="checkbox"]').prop('checked', false);
    $.ajax({
        url: 'useraccess_get',
        type: 'POST',
        dataType: 'json',
        data: { 'id': id },
        success: function (response) {
            $('#useraccess-form-id').val(id);
            $.each(response.data.row, function (i, data) {
                // remove input useraccess id
                if ($('input[name="id_useraccess[' + data.menu_id + ']"]').length > 0) {
                    $('input[name="id_useraccess[' + data.menu_id + ']"]').remove();
                    $('[name="menu_id[]"][value="' + data.menu_id + '"]').before('<input type="hidden" name="id_useraccess[' + data.menu_id + ']" value="' + data.id + '">');
                } else {
                    $('[name="menu_id[]"][value="' + data.menu_id + '"]').before('<input type="hidden" name="id_useraccess[' + data.menu_id + ']" value="' + data.id + '">');
                }
                if (data.act_read == 1)
                    $('[type="checkbox"][name="act_read[' + data.menu_id + ']"]').prop('checked', true);
                if (data.act_create == 1)
                    $('[type="checkbox"][name="act_create[' + data.menu_id + ']"]').prop('checked', true);
                if (data.act_update == 1)
                    $('[type="checkbox"][name="act_update[' + data.menu_id + ']"]').prop('checked', true);
                if (data.act_delete == 1)
                    $('[type="checkbox"][name="act_delete[' + data.menu_id + ']"]').prop('checked', true);
            });
            $('#modal-useraccess').modal();
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
});

$('.useraccess-form-useraccess-grant-check').click(function () {
    var target = $(this).attr('data-grant');
    if ($(this).is(':checked'))
        $('.act_' + target).prop('checked', true);
    else
        $('.act_' + target).prop('checked', false);
})

$('#useraccess-form').validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        var target = $(form).attr('action')
        Swal.fire('Processing...', '', '', {
            showCancelButton: false,
            showConfirmButton: false,
        });
        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            success: function (response) {
                if (response.status == 'ok') {
                    Swal.fire({
                        title: 'Update Success...',
                        icon: 'success',
                        showCancelButton: false,
                        showConfirmButton: false,
                        timer: 1000
                    }).then(function () {
                        table.ajax.reload(null, false);
                        $('#modal-useraccess').modal('hide');
                    });
                } else {
                    Swal.fire({
                        title: 'Update Failed...',
                        icon: 'error',
                        showCancelButton: false,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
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
});