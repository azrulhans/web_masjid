$(".upload-image").on('change', function () {
    var target = $(this).attr('data-target');
    var filereader = new FileReader();
    var $img = jQuery.parseHTML("<img src=''>");

    filereader.onload = function () {
        $img[0].src = this.result;
    };
    filereader.readAsDataURL(this.files[0]);
    $("#preview-" + target).html('');
    $("#preview-" + target).html($img);
});

$('#app-profile-form').validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        var target = $(form).attr('action');
        $('#btn-submit').prop('disabled', true);
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            confirmButtonText: 'Yes',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Processing..',
                    text: 'Please wait..',
                    showCancelButton: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
                $.ajax({
                    url: target,
                    type: 'POST',
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    data: new FormData(form),
                    success: function (response) {
                        if (response.status == 'ok') {
                            default_swal_success()
                            location.reload()
                        } else {
                            default_swal_failed(response.msg)
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        default_swal_failed(textStatus);
                    }
                });
            }
        })
        $('#btn-submit').prop('disabled', false);
    }
});