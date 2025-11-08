$(document).ready(function () {
    $(".select2").select2();
});

$('#my_profile-form').validate({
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
                        return $('#form-username').val();
                    },
                    id: function () {
                        return $('#form-user_id').val();
                    }
                }
            }
        },
        confirm_password: {
            equalTo: '#form-password'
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
                        return $('#form-email').val();
                    },
                    id: function () {
                        return $('#form-user_id').val();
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
        playAudio('fail');
        Swal.fire({
            title: 'Are you sure want to update information?',
            text: '',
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
                    url: target,
                    type: 'POST',
                    dataType: 'json',
                    data: $(form).serialize(),
                    success: function (response) {
                        $('#my_profile-form .alert-warning').addClass('d-none');
                        if (response.status == 'ok') {
                            Swal.fire({
                                title: 'Update Success...',
                                icon: 'success',
                                showCancelButton: false,
                                showConfirmButton: false,
                                timer: 1000
                            }).then(function () {
                                location.reload()
                            });
                        } else {
                            Swal.fire({
                                title: 'Failed...',
                                text: response.msg,
                                icon: 'error',
                                showCancelButton: false,
                                showConfirmButton: false,
                            });
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        Swal.fire({
                            title: 'Failed...',
                            text: textStatus,
                            icon: 'error',
                            showCancelButton: false,
                            showConfirmButton: false,
                        });
                    }
                });
            }
        })
    }
});