var file_obj;
const CHUNK_SIZE = 1024 * 1024; //in bytes
var slices;
var totalSlices;
var ajax;
var formdata;
var chunk;
var data_chunk = [];
var uploadString = "Please wait...";

function initFileChunk(fileElementName) {
    $(fileElementName).change(function () {
        chunkData(fileElementName);
    });
}

function chunkData(fileElementName) {
    file_obj = $(fileElementName)[0].files[0];

    if (!file_obj) {
        alert("No file uploaded!");
    } else {
        var start = 0;
        var end;
        var index = 0;
        slices = Math.ceil(file_obj.size / CHUNK_SIZE);
        totalSlices = slices;

        while (start < file_obj.size) {
            end = start + CHUNK_SIZE;

            if (end > file_obj.size) {
                end = file_obj.size;
            }
            data_chunk[index] = start + "|" + end;

            console.log("start : " + start + ", end : " + end + ", total slices : " + totalSlices + ", slices : " + slices);

            start = end;
            index++;
            slices--;
        }
    }
}

function showUploadDialog(fileElementName, successCallback, failedCallback) {
    return {
        ignore: {},
        rules: {},
        submitHandler: function (form) {
            let uploadFormElement = $(form);
            var uploadTargetUrl = uploadFormElement.attr('action');

            var uploadFormData = new FormData(form);

            console.log("SHOWUPDIALOG:");
            console.log(form);

            for (var [key, value] of uploadFormData.entries()) {
                console.log(key, value);
            }

            Swal.fire({
                title: 'Yakin nih?',
                icon: 'warning',
                confirmButtonText: 'Yes',
                allowOutsideClick: false,
                showCancelButton: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing..',
                        text: uploadString,
                        allowOutsideClick: false,
                        showCancelButton: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });

                    chunkData(fileElementName);

                    doUploadFile(uploadTargetUrl,
                        uploadFormData, function (response) {
                            if (response.status == 'ok') {
                                default_swal_success()
                                location.reload();

                                if (response.need_reload == "true") {
                                    location.reload();
                                }

                                if (successCallback !== null) {
                                    successCallback(response);
                                }
                            } else {
                                default_swal_failed(response.msg)
                            }
                        }, function (response) {

                        }, 0);
                }
            });
        }
    };
}

function doUploadFile(target, formData, successCallback, failedCallback, f) {
    console.log("Checking file object...");

    if (file_obj != undefined) {
        console.log("begin uploading");
        
        var text = data_chunk[f].split("|");
        var start_ = text[0];
        var end_ = text[1];

        chunk = file_obj.slice(start_, end_);
        console.log(chunk);

        formData.append("chunk_file", chunk);
        formData.append("chunk_name", file_obj.name);
        formData.append("chunk_index", f);

        console.log(formData.entries());

        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            processData: false,
            contentType: false,
            cache: false,
            data: formData,
            beforeSend: function (response) {
                uploadString = "Uploading your file, please wait...";
            },
            success: function (response) {
                console.log(response);
                if (response.status == 'ok') {
                    console.log("Uploading " + f);
                    if (f < (data_chunk.length - 1)) {
                        console.log("Uploading " + f);
                        sleep(300);
                        doUploadFile(target, formData, successCallback, failedCallback, f + 1);

                        uploadString = "Uploading your file " + f + ", please wait...";
                    } else {
                        console.log("Done Uploading");
                        if (successCallback !== null) {
                            successCallback(response);
                        }
                    }
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                default_swal_failed(textStatus);
            }
        });
    }
}

function sleep(milliseconds) {
    const date = Date.now();
    let currentDate = null;
    do {
        currentDate = Date.now();
    } while (currentDate - date < milliseconds)
}