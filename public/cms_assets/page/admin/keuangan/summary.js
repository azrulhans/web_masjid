$(document).ready(function () {
    $("#input-daterange-datepicker")
        .daterangepicker({
            format: "yyyy-mm-dd",
            startDate: moment().subtract(14, "days").calendar(),
            endDate: moment(),
        })
        .on("apply.daterangepicker", function (e) {
            var date_friday = $(this).val();
            ajax_summary(date_friday);
        });

    $(".datepicker-autoclose-date_friday")
        .datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm-dd",
            orientation: "bottom",
            daysOfWeekDisabled: [0, 1, 2, 3, 4, 6],
        })
        .on("changeDate", function (e) {
            var date_friday = $(this).val();
            ajax_summary(date_friday);
        });

    $(".table-pemasukan").DataTable();
    $(".table-penyaluran").DataTable();
    $("#sel-mode-summary").val("pekanan").trigger("change");
    in_out_chart(); // call chart
});

Chart.Legend.prototype.afterFit = function () {
    this.height = this.height + 20;
};

$("body").delegate("#sel-mode-summary", "change", function () {
    if ($(this).val() == "pekanan") {
        $("#input-pekanan").removeClass("d-none");
        $("#input-datepicker-pekanan").trigger("changeDate");
        $("#input-datepicker-pekanan").addClass("date_input active");
        $("#input-daterange-datepicker").removeClass("date_input active");
        $("#input-interval").addClass("d-none");
    } else {
        $("#input-interval").removeClass("d-none");
        $("#input-pekanan").addClass("d-none");
        $("#input-daterange-datepicker").addClass("date_input active");
        $("#input-datepicker-pekanan").removeClass("date_input active");
        $("#input-daterange-datepicker").trigger("apply.daterangepicker");
    }
});

$("body").delegate(".btn-export", "click", function () {
    var date_friday = $(".date_input.active").val();
    console.log("keuangan/export_summary?data=" + date_friday);
    window.open("keuangan/export_summary?date=" + date_friday, "_blank");
});

$("body").delegate(".form-check-input", "change", function (e) {
    if ($("#sel-mode-summary").val() == "pekanan") {
        $("#input-datepicker-pekanan").trigger("changeDate");
    } else {
        $("#input-daterange-datepicker").trigger("apply.daterangepicker");
    }
});

$("body").delegate("#btn-update-rencana-pengeluaran", "click", function () {
    var nominal = $("#nominal").val();
    playAudio("fail");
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
                url: "keuangan/update_rencana_pengeluaran_sepekan",
                type: "POST",
                dataType: "json",
                data: {
                    nominal: nominal,
                },
                success: function (response) {
                    if (response.status == "ok") {
                        default_swal_success();
                        location.reload();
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
});

$("body").delegate(
    "#btn-update-rencana-pengeluaran_wakaf",
    "click",
    function () {
        var nominal = $("#nominal_wakaf").val();
        playAudio("fail");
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
                    url: "keuangan/update_rencana_pengeluaran_sepekan_wakaf",
                    type: "POST",
                    dataType: "json",
                    data: {
                        nominal: nominal,
                    },
                    success: function (response) {
                        if (response.status == "ok") {
                            default_swal_success();
                            location.reload();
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
    }
);

$("body").delegate("#btn-update-cash-ramadhan", "click", function () {
    var nominal = $("#cash_ramadhan").val();
    playAudio("fail");
    swal({
        title: "Are you sure want to change this data?",
        icon: "info",
        buttons: {
            cancel: {
                text: "Cancel",
                value: null,
                visible: true,
                className: "btn btn-default",
                closeModal: true,
            },
            confirm: {
                text: "Yes",
                value: true,
                visible: true,
                className: "btn btn-primary",
                closeModal: false,
            },
        },
    }).then(function (isConfirm) {
        if (isConfirm) {
            swal("Processing...", "", "", {
                buttons: false,
            });
            $.ajax({
                url: "keuangan/update_cash_ramadhan",
                type: "POST",
                dataType: "json",
                data: {
                    nominal: nominal,
                },
                success: function (response) {
                    if (response.status == "ok") {
                        swal("Success...", "", "success", {
                            buttons: false,
                            timer: 2000,
                        });
                    } else
                        swal("Failed", "", "error", {
                            buttons: false,
                            timer: 2000,
                        });
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert(textStatus, errorThrown);
                },
            });
        }
    });
});

$("body").delegate("#btn-update-jam-cutoff", "click", function () {
    var jam_cutoff = $("#jam_cutoff").val();
    playAudio("fail");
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
                url: "keuangan/update_cutoff",
                type: "POST",
                dataType: "json",
                data: {
                    jam_cutoff: jam_cutoff,
                },
                success: function (response) {
                    if (response.status == "ok") {
                        default_swal_success();
                        location.reload();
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
});

$("body").delegate("#btn-update-jam-cutoff-last-week", "click", function () {
    var jam_cutoff_last_week = $("#jam_cutoff_last_week").val();
    playAudio("fail");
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
                url: "keuangan/update_cutoff_last_week",
                type: "POST",
                dataType: "json",
                data: {
                    jam_cutoff_last_week: jam_cutoff_last_week,
                },
                success: function (response) {
                    if (response.status == "ok") {
                        default_swal_success();
                        location.reload();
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
});

function get_tipe_rekening(type) {
    if (type == 1) {
        return "Infaq";
    } else if (type == 2) {
        return "Wakaf";
    } else {
        return "Zakat";
    }
}

function ajax_summary(date_friday) {
    $.ajax({
        url: "keuangan/ajax_get_summary",
        dataType: "json",
        type: "POST",
        data: {
            date_friday: date_friday,
            type: get_type(),
        },
        success: function (result) {
            if (result.status == "ok") {
                $(".infaq_in").text(result.data.infaq_in);
                $(".wakaf_in").text(result.data.wakaf_in);
                $(".zakat_in").text(result.data.zakat_in);
                $(".infaq_out").text(result.data.infaq_out);
                $(".wakaf_out").text(result.data.wakaf_out);
                $(".zakat_out").text(result.data.zakat_out);
                $(".total_kredit").text(result.data.total_kredit);
                $(".total_debit").text(result.data.total_debit);
                $(".saldo_infaq_current").text(result.data.saldo_infaq_current);
                $(".saldo_wakaf_current").text(result.data.saldo_wakaf_current);
                $(".saldo_zakat_current").text(result.data.saldo_zakat_current);
                $(".saldo_current").text(result.data.saldo_current);
                $(".saldo_infaq_last").text(result.data.saldo_infaq_last);
                $(".saldo_wakaf_last").text(result.data.saldo_wakaf_last);
                $(".saldo_zakat_last").text(result.data.saldo_zakat_last);
                $(".saldo_last").text(result.data.saldo_last);

                $.each(result.data.debit_per_divisi, function (i, val) {
                    if (val.id == 2) {
                        $(".debit_sekretaris").text(val.total_debit);
                    } else if (val.id == 3) {
                        $(".debit_bendahara").text(val.total_debit);
                    } else if (val.id == 4) {
                        $(".debit_muslimah").text(val.total_debit);
                    } else if (val.id == 5) {
                        $(".debit_pemuda").text(val.total_debit);
                    } else if (val.id == 6) {
                        $(".debit_ibadah").text(val.total_debit);
                    } else if (val.id == 7) {
                        $(".debit_dakwah").text(val.total_debit);
                    } else if (val.id == 8) {
                        $(".debit_rumahtangga").text(val.total_debit);
                    } else if (val.id == 9) {
                        $(".debit_sosial").text(val.total_debit);
                    } else if (val.id == 10) {
                        $(".debit_janaiz").text(val.total_debit);
                    }
                });

                // table
                $(".table-pemasukan").DataTable().destroy();
                $(".table-penyaluran").DataTable().destroy();
                $(".pemasukan_tbody").empty();
                $(".penyaluran_tbody").empty();

                var num = 1;
                var tmp = "";
                $.each(result.data.pemasukan, function (i, val) {
                    tmp +=
                        '<tr><td class="text-center">' +
                        num +
                        '</td><td class="text-center">' +
                        get_tipe_rekening(val.type) +
                        '</td><td class="text-center">' +
                        val.divisi_name +
                        '</td><td class="text-center">' +
                        val.account_name +
                        '</td><td class="text-center text-nowrap">' +
                        val.transaction_time +
                        '</td><td class="text-nowrap">' +
                        val.description +
                        '</td><td class="text-right" style="letter-spacing: 0.1em;">' +
                        addCommas(val.kredit) +
                        "</td></tr>";
                    num++;
                });
                $(".pemasukan_tbody").append(tmp);
                $(".table-pemasukan").DataTable();

                var num = 1;
                var tmp = "";
                $.each(result.data.penyaluran, function (i, val) {
                    tmp +=
                        '<tr><td class="text-center">' +
                        num +
                        '</td><td class="text-center">' +
                        get_tipe_rekening(val.type) +
                        '</td><td class="text-center">' +
                        val.divisi_name +
                        '</td><td class="text-center">' +
                        val.account_name +
                        '</td><td class="text-center text-nowrap">' +
                        val.transaction_time +
                        '</td><td class="text-nowrap">' +
                        val.description +
                        '</td><td class="text-right" style="letter-spacing: 0.1em;">' +
                        addCommas(val.debit) +
                        "</td></tr>";
                    num++;
                });
                $(".penyaluran_tbody").append(tmp);
                $(".table-penyaluran").DataTable();

                $(".date_text").html(
                    '<span class="label label-primary">' +
                        result.data.date_last_text +
                        ' 00:00:00</span> - <span class="label label-primary">' +
                        result.data.date_text +
                        " 00:00:00</span>"
                );
            }
        },
    });
}

function in_out_chart() {
    $.ajax({
        url: "keuangan/ajax_get_data_in_out_chart",
        dataType: "json",
        type: "POST",
        data: {},
        success: function (result) {
            if (result.status == "ok") {
                var data = {
                    labels: result.label,
                    datasets: [
                        {
                            data: result.data_infaq_in,
                            backgroundColor: "#68ffc0",
                            label: "Pemasukan Infaq",
                            stack: "infaq",
                        },
                        {
                            data: result.data_infaq_out,
                            backgroundColor: "#4ee8b7",
                            label: "Penyaluran Infaq",
                            stack: "infaq",
                        },
                        {
                            data: result.data_wakaf_in,
                            backgroundColor: "#63e6f2",
                            label: "Pemasukan Wakaf",
                            stack: "wakaf",
                        },
                        {
                            data: result.data_wakaf_out,
                            backgroundColor: "#3ebdc9",
                            label: "Penyaluran Wakaf",
                            stack: "wakaf",
                        },
                        {
                            data: result.data_zakat_in,
                            backgroundColor: "#dfa5ff",
                            label: "Pemasukan Zakat",
                            stack: "zakat",
                        },
                        {
                            data: result.data_zakat_out,
                            backgroundColor: "#b184cc",
                            label: "Penyaluran Zakat",
                            stack: "zakat",
                        },
                    ],
                };
                var options = {
                    maintainAspectRatio: false,
                    legend: {
                        display: true,
                    },
                    scales: {
                        yAxes: [
                            {
                                ticks: {
                                    beginAtZero: true,
                                    callback: function (label, index, labels) {
                                        return addCommas(label);
                                    },
                                },
                                gridLines: {
                                    display: true,
                                },
                                stacked: true,
                                scaleLabel: {
                                    display: true,
                                    labelString: "Rp",
                                },
                            },
                        ],
                        xAxes: [
                            {
                                gridLines: {
                                    display: true,
                                },
                                stacked: true,
                            },
                        ],
                    },
                    tooltips: {
                        mode: "index",
                        intersect: false,
                        callbacks: {
                            label: function (tooltipItem, data) {
                                var val =
                                    data.datasets[tooltipItem.datasetIndex]
                                        .data[tooltipItem.index];
                                return "Rp " + addCommas(val);
                            },
                        },
                    },
                    // plugins: {
                    //     labels: [
                    //     {
                    //         render: 'value'
                    //     }
                    //     ]
                    // },
                };
                var ctx = document
                    .getElementById("chart_in_out")
                    .getContext("2d");
                var BarChart_usia = new Chart(ctx, {
                    type: "bar",
                    data: data,
                    options: options,
                });
            }
        },
    });
}

function addCommas(nStr) {
    nStr += "";
    x = nStr.split(".");
    x1 = x[0];
    x2 = x.length > 1 ? "." + x[1] : "";
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, "$1" + "," + "$2");
    }
    return x1 + x2;
}

function get_type() {
    var type_arr = [];
    if ($("#type_checkbox_infaq:checked").length > 0) {
        type_arr.push("1");
    }
    if ($("#type_checkbox_wakaf:checked").length > 0) {
        type_arr.push("2");
    }
    if ($("#type_checkbox_zakat:checked").length > 0) {
        type_arr.push("3");
    }
    return type_arr;
}
