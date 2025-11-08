Chart.defaults.global.defaultFontColor = COLOR_BLACK;
Chart.defaults.global.defaultFontFamily = FONT_FAMILY;
Chart.defaults.global.defaultFontStyle = FONT_WEIGHT;

$(document).ready(function () {
    //LOGOUT CONFIRMATION
    $('[data-click="swal-confirmation-logout"]').click(function (e) {
        e.preventDefault();
        playAudio('alert');
        swal.fire({
            title: 'Are you sure want to logout?',
            icon: 'warning',
            confirmButtonText: 'Yes',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'admin/logout';
            }
        })
    });
});

/* PLAY SOUND FUNCTION */
function playAudio(file) {
    if (file === 'alert')
        document.getElementById('audio-alert').play();
    if (file === 'fail')
        document.getElementById('audio-fail').play();
}
/* END PLAY SOUND FUNCTION */

function access_error() {
    swal('You do not have access rights to do this action..');
}

function start_loading(panel_id) {
    var target = $(panel_id);
    if (!$(target).hasClass('panel-loading')) {
        var targetBody = $(target).find('.panel-body');
        var spinnerHtml = '<div class="panel-loader"><span class="spinner-small"></span></div>';
        $(target).addClass('panel-loading');
        $(targetBody).prepend(spinnerHtml);
    }
}

function stop_loading(panel_id) {
    var target = $(panel_id);
    $(target).removeClass('panel-loading');
    $(target).find('.panel-loader').remove();
}

function start_modal_loading(modal_id) {
    var target = $(modal_id);
    if (!$(target).hasClass('modal-loading')) {
        var targetBody = $(target).find('.modal-body');
        var spinnerHtml = '<div class="modal-loader"><span class="spinner-small"></span></div>';
        $(target).addClass('modal-loading');
        $(targetBody).prepend(spinnerHtml);
        $(modal_id + " .modal-footer").addClass('d-none');
    }
}

function stop_modal_loading(modal_id) {
    var target = $(modal_id);
    $(target).removeClass('modal-loading');
    $(target).find('.modal-loader').remove();
    $(modal_id + " .modal-footer").removeClass('d-none');
}

function default_swal_success(msg = "", timer = 2000) {
    Swal.fire({
        title: 'Success...',
        text: msg,
        icon: 'success',
        showCancelButton: false,
        showConfirmButton: false,
        timer: timer
    });
}

function default_swal_failed(msg = "", timer = 2000) {
    Swal.fire({
        title: 'Failed...',
        text: msg,
        icon: 'error',
        showCancelButton: false,
        showConfirmButton: false,
        timer: timer
    });
}

function basename(path) {
    return path.split('/').reverse()[0];
}