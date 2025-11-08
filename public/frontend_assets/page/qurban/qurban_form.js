$("#pequrban-form").validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        var target = $(form).attr("action");
        $("#btn-submit").prop("disabled", true);
        document.getElementById('audio-alert').play();
        Swal.fire({
            title: "Anda yakin akan mengirim data ini?",
            text: "Mohon periksa ulang data sebelum dikirim.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Processing..",
                    text: "Please wait..",
                    showCancelButton: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });
                $.ajax({
                    url: target,
                    type: "POST",
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    cache: false,
                    data: new FormData(form),
                    success: function (response) {
                        if (response.status == "ok") {
                            Swal.fire({
                                title: "Success...",
                                text: response.msg,
                                icon: "success",
                                showCancelButton: false,
                                showConfirmButton: false,
                                timer: 2000,
                            }).then(() => {
                                location.replace("qurban_list");
                            });
                        } else {
                            Swal.fire({
                                title: "Failed...",
                                text: response.msg,
                                icon: "error",
                                showCancelButton: false,
                                showConfirmButton: false,
                                timer: 2000,
                            });
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        Swal.fire({
                            title: "Failed...",
                            text: textStatus,
                            icon: "error",
                            showCancelButton: false,
                            showConfirmButton: false,
                            timer: 2000,
                        });
                    },
                });
            }
        });
        $("#btn-submit").prop("disabled", false);
    },
});
