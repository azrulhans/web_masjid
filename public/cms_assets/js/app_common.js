function downloadFileViaAjax(file_url, form_data) {
    //console.log(form_data);
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        confirmButtonText: 'Yes',
        allowOutsideClick: false,
        showCancelButton: true,
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Processing..',
                text: 'Please wait..',
                allowOutsideClick: false,
                showCancelButton: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
            $.ajax({
                type: 'POST',
                url: file_url,
                data: form_data ?? {},
                dataType: 'json',
                success: function (response) {
                    if (response.status == 'ok') {
                        default_swal_success()

                        var $a = $("<a>");
                        $a.attr("href", response.file_base64);
                        $("body").append($a);
                        $a.attr("download", response.file_name);
                        $a[0].click();
                        $a.remove();
                    } else {
                        default_swal_failed(response.msg);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    default_swal_failed(textStatus);
                }
            });
        }
    });
}