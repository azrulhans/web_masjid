$(document).ready(function () {
    $('#login-form').validate({
        ignore: [],
        rules: {
            username: {
                required: true
            },
            password: {
                required: true
            }
        },
        submitHandler: function (form) {
            var target = $(form).attr('action');
            $('.alert-warning').show();
            $('.alert-danger').hide();
            $.ajax({
                url: target,
                type: 'POST',
                dataType: 'json',
                data: $(form).serialize(),
                success: function (response) {
                    $('.alert-warning').hide();
                    if (response.status == 'ok') {
                        $('.alert-success').show().children('span').text(response.msg);
                        window.location.href = response.redirect;
                    } else {
                        $('.alert-danger').show().children('span').text(response.msg);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    // alert(textStatus, errorThrown);
                }
            });
        }
    });
});