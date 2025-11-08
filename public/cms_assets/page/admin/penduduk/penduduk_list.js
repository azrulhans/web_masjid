$(document).ready(function () {
    $(".select2").select2();
    $(".multiple-select2").select2();
});

var table
table = $('#penduduk-penduduk_list').DataTable({
    "responsive": true,
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "autoWidth": false,
    "stateSave": true,
    "order": [],
    // Load data for the table's content from an Ajax source
    "ajax": {
        "url": "penduduk/ajax_penduduk_list",
        "type": "POST",
        "data": function (data) {
            data.tags = get_tags()
            data.jenis_kelamin = $('#advance-filter-jenis_kelamin').val()
            data.agama = $('#advance-filter-agama').val()
            data.gol_darah = $('#advance-filter-gol_darah').val()
            data.status_pernikahan = $('#advance-filter-status_pernikahan').val()
        }
    },

    "createdRow": function (row, data, rowIndex) {
        $.each($('td', row), function (colIndex) {
            $(this).attr('nowrap', "");
        });
    },

    //Set column definition initialisation properties.
    "columnDefs": [
        {
            "targets": [0, -1],
            "orderable": false, //set not orderable
        },
        {
            "className": "with-btn",
            "targets": [-1]
        }
    ],
});

function reload_table() {
    table.ajax.reload(null, false);
}

$('body').delegate('.form-check-input', 'change', function (e) {
    reload_table();
});

function get_tags() {
    var tags_arr = [];
    var arr_count = $('.tags_checkbox').length

    for (let index = 1; index <= arr_count; index++) {
        if ($('#tags_checkbox_' + index + ':checked').length > 0) {
            tags_arr.push(index);
        }
    }
    return tags_arr;
}

$('body').delegate('.btn-edit-penduduk-additional-info', 'click', function (e) {
    var id = ($(this).attr('data-target-id'));
    e.preventDefault();
    $.ajax({
        url: 'penduduk/ajax_get_penduduk_additional_info',
        type: 'POST',
        dataType: 'json',
        data: {
            id: id
        },
        success: function (response) {
            clearModalData();
            $('#penduduk-additional-info-form-id').val(response.data.penduduk.id);
            $('#penduduk-additional-info-form-nama').text(response.data.penduduk.nama);
            $('#penduduk-additional-info-form-catatan').val(response.data.penduduk.catatan);
            $(response.data.penduduk_tags).each(function (index, value) {
                $('#penduduk-additional-info-form-tags_checkbox_' + value.tags_id).prop('checked', true);
            });
            var selected_value = [];
            $(response.data.penduduk_keahlian).each(function (index, value) {
                selected_value[index] = value.keahlian_id;
            });
            $('#penduduk-additional-info-form-keahlian').val(selected_value).change();
            $('input:radio[name="remaja_masjid"]').filter('[value="' + response.data.penduduk.remaja_masjid + '"]').prop('checked', true);
            $('input:radio[name="pengurus_dkm"]').filter('[value="' + response.data.penduduk.pengurus_dkm + '"]').prop('checked', true);
            $('input:radio[name="level_haji"]').filter('[value="' + response.data.penduduk.level_haji + '"]').prop('checked', true);
            $('input:radio[name="level_qurban"]').filter('[value="' + response.data.penduduk.level_qurban + '"]').prop('checked', true);
            $('input:radio[name="level_zakat"]').filter('[value="' + response.data.penduduk.level_zakat + '"]').prop('checked', true);
            $('input:radio[name="level_donatur"]').filter('[value="' + response.data.penduduk.level_donatur + '"]').prop('checked', true);
            $('input:radio[name="level_subuh"]').filter('[value="' + response.data.penduduk.level_subuh + '"]').prop('checked', true);
            $('input:radio[name="level_kajian"]').filter('[value="' + response.data.penduduk.level_kajian + '"]').prop('checked', true);
            $("#penduduk-additional-info-form-modal").modal()
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
});

function clearModalData() {
    $('#penduduk-additional-info-form-id').val('');
    $('#penduduk-additional-info-form-nama').text('');
    $('#penduduk-additional-info-form-catatan').val('');
    $('.form-tags_checkbox').prop('checked', false);
    $('input:radio[name="remaja_masjid"]').prop('checked', false);
    $('input:radio[name="pengurus_dkm"]').prop('checked', false);
    $('input:radio[name="level_haji"]').prop('checked', false);
    $('input:radio[name="level_qurban"]').prop('checked', false);
    $('input:radio[name="level_zakat"]').prop('checked', false);
    $('input:radio[name="level_donatur"]').prop('checked', false);
    $('input:radio[name="level_subuh"]').prop('checked', false);
    $('input:radio[name="level_kajian"]').prop('checked', false);
}

$('#penduduk-additional-info-form').validate({
    rules: {},
    messages: {},
    submitHandler: function (form) {
        var target = $(form).attr('action');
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
                            default_swal_failed(response.msg, null)
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        default_swal_failed(textStatus);
                    }
                });
            }
        })
    }
});

$('body').delegate('#btn-submit-advance-filter', 'click', function (e) {
    reload_table();
});

$('body').delegate('#btn-reset-advance-filter', 'click', function (e) {
    $('#advance-filter-jenis_kelamin').val('')
    $('#advance-filter-agama').val('')
    $('#advance-filter-gol_darah').val('')
    $('#advance-filter-status_pernikahan').val('')
    reload_table();
});