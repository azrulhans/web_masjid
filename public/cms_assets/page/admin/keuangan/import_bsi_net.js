Dropzone.autoDiscover = false;

$(document).ready(function () {
    createDropzoneAttachment();
});

$('.datepicker').datepicker({
    todayHighlight: true,
    dateFormat: "yy-mm-dd"
});

//additional dokumen script
function createDropzoneAttachment() {
    var fileUploads = new Dropzone('#dropzone-excel_bsi_net', {
        url: 'upload_file',
        method: 'post',
        paramName: 'file',
        addRemoveLinks: true,
        acceptedFiles:
            '.xls,.xlsx',
        maxFiles: 1,
        init: function () { },
    });

    fileUploads.on('maxfilesexceeded', function (file) {
        alert('Hanya diperkenankan mengupload 1 file.');
        this.removeFile(file);
    });

    fileUploads.on('success', function (file, response) {
        console.log('File uploaded to temp folder ' + file.name);
        $('#dz-file-excel_bsi_net').val(response);
        $('#btn-save').removeClass('disabled');
        $('#btn-save').attr('disabled', false);
    });

    fileUploads.on('removedfile', function (file) {
        let count_file = $('.dz-preview').length;
        if (count_file == 0) {
            $('#dz-file-excel_bsi_net').val('');
        }
    });

    return fileUploads;
}

$('#import-excel_bsi_net-form').validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        var target = $(form).attr('action');
        $('#btn-save').prop('disabled', true);
        // check file
        var count_file = $('.dz-preview').length;
        if (count_file == 0) {
            swal.fire({
                title: 'Failed!',
                text: 'You have to upload a file.',
                icon: 'error',
            });
        } else {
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
                            Swal.showLoading();
                        },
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
                                default_swal_success();
                                location.reload();
                            } else {
                                default_swal_failed(response.msg);
                            }
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            default_swal_failed(textStatus);
                        },
                    });
                }
            });
        }
        $('#btn-save').prop('disabled', false);
    },
});