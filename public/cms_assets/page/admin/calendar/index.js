$(document).ready(function () {
    $('select.select2').select2();
    $(".colorpicker").asColorPicker();
    $('.clockpicker').clockpicker({
        donetext: 'Done',
    }).find('input').change(function () {
        console.log(this.value);
    });

});

function validator(elements) {
    var errors = 0;
    $.each(elements, function (index, element) {
        if ($.trim($('#' + element).val()) == '') errors++;
    });
    if (errors) {
        $('#modal-event-body .alert-danger').show().children('span').text('Please check your form.');
        setTimeout(function () {
            $('#modal-event-body .alert-danger').hide();
        }, 500);
        return false;
    }
    return true;
}

function convertHexToRGB(hex) {
    // Expand shorthand form (e.g. "03F") to full form (e.g. "0033FF")
    var shorthandRegex = /^#?([a-f\d])([a-f\d])([a-f\d])$/i;
    hex = hex.replace(shorthandRegex, function (m, r, g, b) {
        return r + r + g + g + b + b;
    });

    var result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? {
        r: parseInt(result[1], 16),
        g: parseInt(result[2], 16),
        b: parseInt(result[3], 16)
    } : null;
}

function convertRGBToHex(r, g, b) {
    return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
}

function check_is_hex(color) {
    var str = color;
    var n = str.includes("#");
    return n;
}

// SAVE EVENT
$('.modal-event').on('click', '.save-event', function (e) {
    if (validator(['kegiatan', 'asatidz', 'waktu_kegiatan'])) {
        $('#modal-event-body .alert-warning').show();
        $('#modal-event-body .alert-success').hide();
        $('#modal-event-body .alert-danger').hide();
        if (check_is_hex($('#color').val()) == false) {
            var color = convertHexToRGB($('#color').val());
        } else {
            var color = $('#color').val();
        }
        $.ajax({
            url: base_url + 'saveEvent',
            type: 'POST',
            dataType: 'json',
            data: {
                id: $('#id').val(),
                date: $('#date').val() + ' ' + '00:00:00',
                color: color,
                asatidz: $('#asatidz').val(),
                kegiatan: $('#kegiatan').val(),
                waktu_kegiatan: $('#waktu_kegiatan').val(),
                materi: $('#materi').val(),
                is_active: $('#is_active').val()
            },
            success: function (response) {
                $('#modal-event-body .alert-warning').hide();
                if (response.status == 'ok') {
                    $('#modal-event-body .alert-success').show().children('span').text(response.msg);
                    setTimeout(function () {
                        calendar.refetchEvents();
                        $('#modal-event-body .alert-success').hide();
                        $('.modal-event').modal('hide');
                    }, 1000);
                } else {
                    $('#modal-event-body .alert-danger').show().children('span').text(response.msg);
                    setTimeout(function () {
                        calendar.refetchEvents();
                        $('#modal-event-body .alert-danger').hide();
                        $('.modal-event').modal('hide');
                    }, 500);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});

// DELETE EVENT
$('.modal-event').on('click', '.delete-event', function (e) {
    $('#modal-event-body .alert-warning').show();
    $('#modal-event-body .alert-success').hide();
    $('#modal-event-body .alert-danger').hide();
    $.ajax({
        url: base_url + 'deleteEvent',
        type: 'POST',
        dataType: 'json',
        data: {
            id: $('#id').val()
        },
        success: function (response) {
            $('#modal-event-body .alert-warning').hide();
            if (response.status == 'ok') {
                $('#modal-event-body .alert-success').show().children('span').text(response.msg);
                setTimeout(function () {
                    calendar.refetchEvents();
                    $('#modal-event-body .alert-success').hide();
                    $('.modal-event').modal('hide');
                }, 500);
            } else {
                $('#modal-event-body .alert-danger').show().children('span').text(response.msg);
                setTimeout(function () {
                    calendar.refetchEvents();
                    $('#modal-event-body .alert-danger').hide();
                    $('.modal-event').modal('hide');
                }, 500);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
});

const element = document.getElementById("calendar");

var base_url = 'calendar/'
var todayDate = moment().startOf("day");
var YM = todayDate.format("YYYY-MM");
var YESTERDAY = todayDate.clone().subtract(1, "day").format("YYYY-MM-DD");
var TODAY = todayDate.format("YYYY-MM-DD");
var TOMORROW = todayDate.clone().add(1, "day").format("YYYY-MM-DD");

var calendarEl = document.getElementById("calendar");
var calendar = new FullCalendar.Calendar(calendarEl, {
    themeSystem: 'bootstrap',
    headerToolbar: {
        left: "prev,next today",
        center: "title",
        right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth"
    },

    height: 800,
    contentHeight: 780,
    aspectRatio: 3,  // see: https://fullcalendar.io/docs/aspectRatio

    nowIndicator: true,
    now: TODAY + "T09:25:00", // just for demo

    views: {
        dayGridMonth: { buttonText: "month" },
        timeGridWeek: { buttonText: "week" },
        timeGridDay: { buttonText: "day" }
    },

    initialView: "dayGridMonth",
    initialDate: TODAY,

    dayMaxEvents: true, // allow "more" link when too many events
    navLinks: true,
    events: 'calendar/getEvents',
    editable: true,
    droppable: true, // this allows things to be dropped onto the calendar !!!
    selectable: true,

    drop: function (date) { $this.onDrop($(this), date); },
    eventDrop: function (event, delta, revertFunc) {
        calendar_onEventDrop(event, delta, revertFunc);
    },
    select: function (start, end, allDay) {
        $('#my-event').modal({
            backdrop: 'static'
        });
        var s = start;
        var date_event = moment(s.startStr).format("YYYY-MM-DD");
        // var time_event = moment(s).format("kk.mm");
        $('#date').val(date_event);
        $('#time').val('');
        $("#color").asColorPicker('set', convertHexToRGB('#3bad3a'));
        $('#asatidz').val('').trigger('change');
        $('#kegiatan').val('').trigger('change');
        $('#waktu_kegiatan').val('').trigger('change');
        $('#materi').val('');
        $('#is_active').val('1')


        $('.modal-title').html('<strong>Tambah Jadwal Kegiatan</strong>');
        $('.save-event').show();
        $('.delete-event').hide();
    },
    eventClick: function (calEvent, jsEvent, view) {
        var data = calEvent.event;
        var s = data.start;
        var date_event = moment(s).format("YYYY-MM-DD");
        var time_event = moment(s).format("kk.mm");
        $('#id').val(data.id);
        $('#date').val(date_event);
        $('#time').val(time_event);
        if (check_is_hex(data.backgroundColor)) {
            var color = convertHexToRGB(data.backgroundColor);
        } else {
            var color = $('#color').val();
        }
        $("#color").asColorPicker('set', color);
        $('#asatidz').val(data.extendedProps.asatidz_id ? data.extendedProps.asatidz_id : '').trigger('change');
        $('#kegiatan').val(data.extendedProps.kegiatan_id ? data.extendedProps.kegiatan_id : '').trigger('change');
        $('#waktu_kegiatan').val(data.extendedProps.waktu_kegiatan_id ? data.extendedProps.waktu_kegiatan_id : '').trigger('change');
        $('#materi').val(data.extendedProps.materi ? data.extendedProps.materi : '');
        $('#is_active').val(data.extendedProps.is_active ? data.extendedProps.is_active : '0');

        $('.save-event').show();
        $('.delete-event').show();
        $('.modal-title').html('<strong>Ubah Jadwal Kegiatan</strong>');
        $('#my-event').modal({
            backdrop: 'static'
        });
    },
    eventDidMount: function (info) {
        var content = '<p style="font-size: 0.9em;">' + info.event.extendedProps.asatidz + '<br>' +
            info.event.extendedProps.materi + '<br>' +
            info.event.extendedProps.waktu_kegiatan + '<br>' +
            '</p>';
        $(info.el).popover({
            title: info.event.extendedProps.kegiatan,
            placement: 'top',
            trigger: 'hover',
            html: true,
            content: content,
            container: 'body'
        });
        // $(info.el).tooltip({
        //     title: 'a',
        //     placement: 'top',
        //     trigger: 'hover',
        //     container: 'body'
        // });
    }
});

function calendar_onEventDrop(event, delta, revertFunc) {
    $('#calendar-wrapper .alert-warning').show();
    $('#calendar-wrapper .alert-success').hide();
    $('#calendar-wrapper .alert-danger').hide();
    var data = event.event;
    $.ajax({
        url: base_url + 'dragUpdateEvent',
        type: 'POST',
        dataType: 'json',
        data: {
            asatidz_id: data.extendedProps.asatidz_id,
            waktu_kegiatan_id: data.extendedProps.waktu_kegiatan_id,
            kegiatan_id: data.extendedProps.kegiatan_id,
            materi: data.extendedProps.materi,
            color: '#3bad3a',
            date: moment(data.start).format(),
            is_active: data.extendedProps.is_active
        },
        success: function (response) {
            $('#calendar-wrapper .alert-warning').hide();
            if (response.status == 'ok') {
                default_swal_success();
                calendar.refetchEvents();
                $('#calendar-wrapper .alert-success').hide();
            } else {
                default_swal_failed(response.msg);
                calendar.refetchEvents();
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
}
calendar.render();

$('#btn-export').click(function (e) {
    $('#export-datepicker-month').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: 'yyyy-mm',
        viewMode: 'months',
        minViewMode: 'months',
        endDate: '+1d',
        orientation: 'bottom',
    })
    $('#modal-export').modal();
})

$('#form-export-jadwal').validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            confirmButtonText: 'Yes',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                var date = $('#export-datepicker-month').val()
                window.open('calendar/export_jadwal?date=' + date, '_blank')
            }
            $('#modal-export').modal('hide');
        });
    }
});

$('#btn-import').click(function (e) {
    $('#modal-import').modal();
})

$('#form-import-jadwal').validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        var target = $(form).attr('action');
        $('#btn-submit-import').prop('disabled', true);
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
                        $('#import-error-desc').html(response.desc);
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        default_swal_failed(textStatus);
                    },
                });
            }
        });
        $('#btn-submit-import').prop('disabled', false);
    },
});