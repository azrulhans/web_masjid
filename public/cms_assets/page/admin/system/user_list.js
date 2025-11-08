$(document).ready(function () {
    $(".select2").select2();
});

var table
table = $('#user-user_list').DataTable({
    "responsive": true,
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "autoWidth": false,

    // Load data for the table's content from an Ajax source
    "ajax": {
        "url": "user/ajax_user_list",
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

$('body').delegate('#btn-add-user', 'click', function (e) {
    clearModal();
    $('#user-modal-form').attr('action', 'user_add');
    $('#btn-submit-modal').text('Add');
    $('#modal-user').modal();
});

$('body').delegate('#user-modal-form-usergroup', 'change', function (e) {
    
    if ($(this).val() != 3) {    
        console.log("kesni")   
        $('#user-modal-form-provider option').prop('disabled', false)
        $('#user-modal-form-provider option[value=""]').prop('disabled', false)
        $('#user-modal-form-provider').val("").trigger('change')
    } else {
        
        $('#user-modal-form-provider option').prop('disabled', false)
    }
});

$('body').delegate('#btn-update-user', 'click', function (e) {
    clearModal();
    $('#user-modal-form').attr('action', 'user_update');
    $('#btn-submit-modal').text('Update');
    var user_id = $(this).data('id');
    $.ajax({
        url: "user_get",
        type: 'POST',
        dataType: 'json',
        data: {
            user_id: user_id
        },
        success: function (response) {
            if (response.status == 'ok') {
                $('#user-modal-form-user_id').val(response.data.id);
                $('#user-modal-form-username').val(response.data.username);
                $('#user-modal-form-fullname').val(response.data.fullname);
                $('#user-modal-form-email').val(response.data.email);
                $("#user-modal-form-usergroup").val(response.data.usergroup_id).change();
                $('#user-modal-form-provider').val(response.data.provider_id).change();
                $('#user-modal-form-password').parent().after('<span class="help-block password_help"><small>leave it blank if you don\'t want to change the password.</small></span>')
                $('#user-modal-form-confirm_password').after('<span class="help-block password_help"><small>leave it blank if you don\'t want to change the password.</small></span>')
            } else
                $('#user-modal-form .alert-danger').removeClass('d-none').children('span').text(response.msg);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
    $('#modal-user').modal();
});

function clearModal() {
    $('#user-modal-form-fullname').val('');
    $('#user-modal-form-username').val('');
    $('#user-modal-form-password').val('');
    $('#user-modal-form-confirm_password').val('');
    $('#user-modal-form-email').val('');
    $('#user-modal-form-group').val('').trigger('change');
    $('#user-modal-form .alert-warning').addClass('d-none');
    $('#user-modal-form .alert-success').addClass('d-none');
    $('#user-modal-form .alert-danger').addClass('d-none');
    $('.password_help').remove();
}

$('#user-modal-form').validate({
    ignore: {},
    rules: {
        username: {
            required: true,
            remote:
            {
                url: 'ajax_check_username',
                type: "post",
                data:
                {
                    username: function () {
                        return $('#user-modal-form-username').val();
                    },
                    id: function () {
                        return $('#user-modal-form-user_id').val();
                    }
                }
            }
        },
        confirm_password: {
            equalTo: '#user-modal-form-password'
        },
        email: {
            required: true,
            email: true,
            remote:
            {
                url: 'ajax_check_email',
                type: "post",
                data:
                {
                    email: function () {
                        return $('#user-modal-form-email').val();
                    },
                    id: function () {
                        return $('#user-modal-form-user_id').val();
                    }
                }
            }
        }
    },
    messages: {
        email:
        {
            required: "Please enter your email address.",
            email: "Please enter a valid email address.",
            remote: jQuery.validator.format("{0} is already taken.")
        },
        username:
        {
            required: "Please enter your username.",
            remote: jQuery.validator.format("{0} is already taken.")
        }
    },
    submitHandler: function (form) {
        var target = $(form).attr('action')
        $('#user-modal-form .alert-warning').removeClass('d-none');
        $('#user-modal-form .alert-success').addClass('d-none');
        $('#user-modal-form .alert-danger').addClass('d-none');
        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            success: function (response) {
                $('#user-modal-form .alert-warning').addClass('d-none');
                if (response.status == 'ok') {
                    $('#user-modal-form .alert-success').removeClass('d-none').children('span').text(response.msg);
                    $('#modal-user').modal('hide');
                    table.ajax.reload(null, false);
                } else
                    $('#user-modal-form .alert-danger').removeClass('d-none').children('span').html(response.msg + "<br>Description: " + response.desc);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});


$('body').delegate('[data-click="swal-confirmation-delete"]', 'click', function (e) {
    var user_id = $(this).data('id');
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
                url: 'user_delete',
                type: 'POST',
                dataType: 'json',
                data: {
                    user_id: user_id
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