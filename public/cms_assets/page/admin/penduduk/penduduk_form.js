$(document).ready(function () {
    var rumah_id = $("#penduduk-form-alamat").val() | 0;
    var hubungan_dengan_kk = $("#penduduk-form-hubungan_dengan_kk").val();

    initMap();
    set_longlat_kk(rumah_id, hubungan_dengan_kk);

    $("select.select2").select2();

    $(".mydatepicker, #datepicker").datepicker();
    $("#datepicker-autoclose").datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "yyyy-mm-dd",
        orientation: "bottom",
    });
});
$("body").delegate("#random_nik_btn", "click", function () {
    $("#penduduk-form-nik").val(
        Math.floor(Math.random() * 9000000000000000 + 1000000000000000)
    );
    $("#penduduk-form-status_nik").val(0);
});

$("body").delegate("#random_kk_btn", "click", function () {
    $(".kk_id_input").val(
        Math.floor(Math.random() * 9000000000000000 + 1000000000000000)
    );
    $("#penduduk-form-status_kk").val(0);
});

$("body").delegate("#penduduk-form-alamat", "change", function () {
    var rumah_id = $(this).val() | 0;
    var hubungan_dengan_kk = $("#penduduk-form-hubungan_dengan_kk").val();
    set_longlat_kk(rumah_id, hubungan_dengan_kk);
});

$("body").delegate("#penduduk-form-hubungan_dengan_kk", "change", function () {
    var hubungan_dengan_kk = $(this).val();
    var rumah_id = $("#penduduk-form-alamat").val();
    $.ajax({
        url: "penduduk/get_kk_by_alamat",
        type: "POST",
        dataType: "json",
        data: {
            hubungan_dengan_kk: hubungan_dengan_kk,
            rumah_id: rumah_id,
        },
        success: function (response) {
            $(".kk_id_select").html("");
            if (hubungan_dengan_kk == "KK") {
                $(".div_kk_id_select").addClass("d-none");
                $(".kk_id_select").prop("disabled", true);

                $(".div_kk_id_input").removeClass("d-none");
                $(".kk_id_input").prop("disabled", false);
            } else {
                $(".div_kk_id_select").removeClass("d-none");
                $(".kk_id_select").prop("disabled", false);

                $(".div_kk_id_input").addClass("d-none");
                $(".kk_id_input").prop("disabled", true);

                var option = "";
                $.each(response.data, function (i, val) {
                    var selection = "";
                    if (val.kk == $("#penduduk-var-nomor_kk").val()) {
                        selection = "selected";
                    }
                    option +=
                        '<option value="' +
                        val.kk +
                        '" ' +
                        selection +
                        " + >" +
                        val.kk +
                        " - KK " +
                        val.nama +
                        "</option>";
                });
                $(".kk_id_select").append(option);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        },
    });
});

$("#penduduk-form").validate({
    rules: {
        id: {
            required: true,
        },
        rumah_id: {
            required: true,
        },
        hubungan_dengan_kk: {
            required: true,
        },
        kk: {
            required: true,
        },
        nama: {
            required: true,
        },
        nik: {
            required: true,
            number: true,
            minlength: 16,
            maxlength: 16,
            remote: {
                url: "penduduk/nik_check",
                type: "post",
                data: {
                    nik: function () {
                        return $("#penduduk-form #penduduk-form-nik").val();
                    },
                    id: function () {
                        return $("#penduduk-form #penduduk-form-id").val();
                    },
                },
            },
        },
    },
    messages: {
        nik: {
            remote: jQuery.validator.format("{0} is already taken."),
        },
    },
    submitHandler: function (form) {
        var target = $(form).attr("action");
        Swal.fire({
            title: "Are you sure?",
            icon: "warning",
            confirmButtonText: "Yes",
            showCancelButton: true,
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
                            default_swal_success();
                            window.location.href =
                                "/penduduk/detail/" +
                                response.redirect_data.penduduk_id +
                                "?tabopen=2";
                            // location.reload();
                        } else {
                            default_swal_failed(response.msg, null);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        default_swal_failed(textStatus);
                    },
                });
            }
        });
    },
});

var map;
var gmarkers = [];

function initMap() {
    map = new google.maps.Map(document.getElementById("peta_get_coordinate"), {
        zoom: 16,
        center: { lat: -6.364555, lng: 106.84117 },
        mapTypeControl: true,
        streetViewControl: false,
    });

    //get longlat user
    var user_long = $("#penduduk-form-longitude").val();
    var user_lat = $("#penduduk-form-latitude").val();
    if (user_long == "" || user_lat == "") {
        user_long = "106.8417328";
        user_lat = "-6.3636323";
    }
    icon_scale = new google.maps.Size(15, 20);
    var icon = {
        url: "cms_assets/img/map-marker/marker-green.svg",
        size: icon_scale,
        scaledSize: icon_scale,
    };
    var marker = new google.maps.Marker({
        position: new google.maps.LatLng(user_lat, user_long),
        map: map,
        draggable: true,
        icon: icon,
        animation: google.maps.Animation.DROP,
    });
    addYourLocationButton(map, marker);

    google.maps.event.addListener(marker, "dragend", function (event) {
        $("#penduduk-form-longitude").val(event.latLng.lng());
        $("#penduduk-form-latitude").val(event.latLng.lat());
    });
}

function addYourLocationButton(map, marker) {
    var controlDiv = document.createElement("div");

    var firstChild = document.createElement("button");
    firstChild.style.backgroundColor = "#fff";
    firstChild.style.border = "none";
    firstChild.style.outline = "none";
    firstChild.style.width = "40px";
    firstChild.style.height = "40px";
    firstChild.style.borderRadius = "2px";
    firstChild.style.boxShadow = "0 1px 4px rgba(0,0,0,0.3)";
    firstChild.style.cursor = "pointer";
    firstChild.style.marginTop = "10px";
    firstChild.style.marginRight = "10px";
    firstChild.style.padding = "5px";
    firstChild.title = "Your Location";
    controlDiv.appendChild(firstChild);

    var secondChild = document.createElement("div");
    secondChild.style.margin = "5px";
    secondChild.style.width = "18px";
    secondChild.style.height = "18px";
    secondChild.style.backgroundImage =
        "url(https://maps.gstatic.com/tactile/mylocation/mylocation-sprite-1x.png)";
    secondChild.style.backgroundSize = "180px 18px";
    secondChild.style.backgroundPosition = "0px 0px";
    secondChild.style.backgroundRepeat = "no-repeat";
    secondChild.id = "you_location_img";
    firstChild.appendChild(secondChild);

    google.maps.event.addListener(map, "dragend", function (event) {
        $("#you_location_img").css("background-position", "0px 0px");
    });

    firstChild.addEventListener("click", function (e) {
        var imgX = "0";
        var animationInterval = setInterval(function () {
            if (imgX == "-18") imgX = "0";
            else imgX = "-18";
            $("#you_location_img").css("background-position", imgX + "px 0px");
        }, 500);
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                var latlng = new google.maps.LatLng(
                    position.coords.latitude,
                    position.coords.longitude
                );
                marker.setPosition(latlng);
                map.setCenter(latlng);
                clearInterval(animationInterval);
                $("#you_location_img").css("background-position", "-144px 0px");
                $("#penduduk-form-longitude").val(position.coords.longitude);
                $("#penduduk-form-latitude").val(position.coords.latitude);
            });
        } else {
            clearInterval(animationInterval);
            $("#you_location_img").css("background-position", "0px 0px");
        }
        e.preventDefault();
    });

    controlDiv.index = 1;
    map.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(controlDiv);
}

function set_longlat_kk(rumah_id, hubungan_dengan_kk) {
    // get longlat
    $.ajax({
        url: "penduduk/get_longlat_rumah",
        type: "POST",
        dataType: "json",
        data: {
            rumah_id: rumah_id,
        },
        success: function (response) {
            if (response.status == "ok") {
                $("#penduduk-form-longitude").val(response.data.longitude);
                $("#penduduk-form-latitude").val(response.data.latitude);
                initMap();
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        },
    });

    //get kk
    $.ajax({
        url: "penduduk/get_kk_by_alamat",
        type: "POST",
        dataType: "json",
        data: {
            hubungan_dengan_kk: hubungan_dengan_kk,
            rumah_id: rumah_id,
        },
        success: function (response) {
            if (response.status == "ok") {
                $(".kk_id_select").html("");
                if (hubungan_dengan_kk == "KK") {
                    $(".div_kk_id_select").addClass("d-none");
                    $(".kk_id_select").prop("disabled", true);

                    $(".div_kk_id_input").removeClass("d-none");
                    $(".kk_id_input").prop("disabled", false);
                } else {
                    $(".div_kk_id_select").removeClass("d-none");
                    $(".kk_id_select").prop("disabled", false);

                    $(".div_kk_id_input").addClass("d-none");
                    $(".kk_input").prop("disabled", true);

                    var option = "";
                    $.each(response.data, function (i, val) {
                        var selection = "";
                        if (val.kk == $("#penduduk-var-nomor_kk").val()) {
                            selection = "selected";
                        }
                        option +=
                            '<option value="' +
                            val.kk +
                            '" ' +
                            selection +
                            " + >" +
                            val.kk +
                            " - KK " +
                            val.nama +
                            "</option>";
                    });
                    $(".kk_id_select").append(option);
                }
            } else {
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        },
    });
}

$(".upload-image").on("change", function () {
    var target = $(this).attr("data-target");
    var filereader = new FileReader();
    var $img = jQuery.parseHTML("<img src=''>");

    var fileTypes = ["jpg", "jpeg", "png"];
    var extension = $(this).val().split(".").pop().toLowerCase(), //file extension from input file
        isSuccess = fileTypes.indexOf(extension) > -1; //is extension in acceptable types

    if (isSuccess) {
        filereader.onload = function () {
            $img[0].src = this.result;
        };
        filereader.readAsDataURL(this.files[0]);
        $("#preview-" + target).html("");
        $("#preview-" + target).html($img);
    } else {
        $("#preview-" + target).html("");
    }
});
