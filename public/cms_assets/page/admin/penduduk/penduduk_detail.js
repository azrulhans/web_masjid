$(document).ready(function(){
    $('.datatable').DataTable();
})

$('body').delegate('#random_nik_btn','click',function(){
    $('#penduduk-art-form-nik').val(Math.floor((Math.random() * 9000000000000000)+1000000000000000));
});

$('body').delegate('#random_kk_btn','click',function(){
    $('#penduduk-add-kk-form-kk').val(Math.floor((Math.random() * 9000000000000000)+1000000000000000));
});

$('body').delegate('.btn-edit-art','click',function(e){
    var id = ($(this).attr('data-target-id'));
    e.preventDefault();
    $.ajax({
        url : 'penduduk/ajax_get_data_art',
        type : 'POST',
        dataType : 'json',
        data : {
        	id: id
        },
        success : function(response){
            clearModalData();
            $('#penduduk-art-form-id').val(response.data.id);
            $('#penduduk-art-form-nik').val(response.data.nik);
            $('#penduduk-art-form-nama').val(response.data.nama);
            $('#penduduk-art-form-hp').val(response.data.hp);
            $('#penduduk-art-form-catatan').val(response.data.catatan);
			$('#penduduk-art-form-pekerjaan_id option[value="'+response.data.tags_id+'"]').prop('selected',true);
			$('input:radio[name="jenis_kelamin"]').filter('[value="'+response.data.jenis_kelamin+'"]').prop('checked', true);
			$("#art-form-modal").modal()
        },
        error : function(jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
});

function clearModalData(){
    $('#penduduk-art-form-id').val('');
    $('#penduduk-art-form-nik').val('');
    $('#penduduk-art-form-nama').val('');
    $('#penduduk-art-form-hp').val('');
    $('#penduduk-art-form-catatan').val('');
    $('#penduduk-art-form-pekerjaan_id option').prop('selected',false);
    $('input:radio[name="jenis_kelamin"]').prop('checked', false);
}

$('body').delegate('.btn-detail-art','click',function(e){
    var id = ($(this).attr('data-target-id'));
    e.preventDefault();
    $.ajax({
        url : 'penduduk/ajax_get_data_art',
        type : 'POST',
        dataType : 'json',
        data : {
          id: id
        },
        success : function(response){
            clearModalDataDetail();
            $('#penduduk-art-detail-id').text(response.data.id);
            $('#penduduk-art-detail-nik').text(response.data.nik);
            $('#penduduk-art-detail-nama').text(response.data.nama);
            $('#penduduk-art-detail-hp').text(response.data.hp);
            $('#penduduk-art-detail-catatan').text(response.data.catatan);
            $('#penduduk-art-detail-pekerjaan').text(response.data.pekerjaan_internal);
            $('#penduduk-art-detail-jenis_kelamin').text(response.data.jenis_kelamin);
            $('#penduduk-art-detail-blok').text(response.data.alamat_kerja);
            $("#art-detail-modal").modal()
        },
        error : function(jqXHR, textStatus, errorThrown) {
            alert(textStatus, errorThrown);
        }
    });
});

function clearModalDataDetail(){
    $('#penduduk-art-detail-id').val('');
    $('#penduduk-art-detail-nik').val('');
    $('#penduduk-art-detail-nama').val('');
    $('#penduduk-art-detail-hp').val('');
    $('#penduduk-art-detail-catatan').val('');
    $('#penduduk-art-detail-pekerjaan').val('');
    $('#penduduk-art-detail-jenis_kelamin').val('');
    $('#penduduk-art-detail-blok').val('');
}

$('body').delegate('.btn-add-kk','click',function(e){
    $('#penduduk-add-kk-form-kk').val('');
    $('#penduduk-add-kk-form-status').val('0');
    $('#penduduk-add-kk-form-old_kk').val('');
    $('.modal-kk-title').text('Tambah');
});
$('body').delegate('.btn-edit-kk','click',function(e){
    $('#penduduk-add-kk-form-kk').val($(this).data('id'));
    $('#penduduk-add-kk-form-status').val('1');
    $('#penduduk-add-kk-form-old_kk').val($(this).data('id'));
    $('.modal-kk-title').text('Ubah');
});

$('#penduduk-add-kk-form').validate({
    rules: {
        blok: {
            required: true
        },
        kk: {
            required: true
        },
        status: {
            required: true
        }
    },
    submitHandler: function(form) {
        var target = $(form).attr('action');
        var url = window.location.href;
        $('#penduduk-add-kk-form .alert-warning').show();
        $('#penduduk-add-kk-form .alert-success').hide();
        $('#penduduk-add-kk-form .alert-danger').hide();
        $.ajax({
            url : target,
            type : 'POST',
            dataType : 'json',
            data : $(form).serialize(),
            success : function(response){
                $('#penduduk-add-kk-form .alert-warning').hide();
                if(response.status == 'ok'){
                    $('#penduduk-add-kk-form .alert-success').show().children('span').text(response.msg);
                    window.location.href = url+'?tabopen=2';
                }
                else
                    $('#penduduk-add-kk-form .alert-danger').show().children('span').text(response.msg);    
            },
            error : function(jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});

$('#penduduk-art-form').validate({
    rules: {
        id: {
            required: true
        },
        nama: {
            required: true
        },
        nik: {
            required: true,
            number: true,
            minlength: 16,
            maxlength: 16,
            remote:
            {
                url: 'penduduk/art_nik_check',
                type: "post",
                data:
                {
                    nik: function()
                    {
                        return $('#penduduk-art-form #penduduk-art-form-nik').val();
                    },
                    id : function()
                    {
                        return $('#penduduk-art-form #penduduk-art-form-id').val();
                    }
                }
            }
        }
    },
    messages:{
        nik: {
            remote: jQuery.validator.format("{0} is already taken.")
        }
    },
    submitHandler: function(form) {
    	if($('#penduduk-art-form-id').val() != ''){
        	var target = 'penduduk/art_edit';
    	}else{
        	var target = 'penduduk/art_add';
    	}
        var url = window.location.href;
        $('#penduduk-art-form .alert-warning').show();
        $('#penduduk-art-form .alert-success').hide();
        $('#penduduk-art-form .alert-danger').hide();
        $.ajax({
            url : target,
            type : 'POST',
            dataType : 'json',
            data : $(form).serialize(),
            success : function(response){
                $('#penduduk-art-form .alert-warning').hide();
                if(response.status == 'ok'){
                    $('#penduduk-art-form .alert-success').show().children('span').text(response.msg);
                    window.location.href = url+'?tabopen=3';
                }
                else
                    $('#penduduk-art-form .alert-danger').show().children('span').text(response.msg);    
            },
            error : function(jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});

function change_tab(value){
    var key = 'tabopen';
    baseUrl = [location.protocol, '//', location.host, location.pathname].join('');
    urlQueryString = document.location.search;
    var newParam = key + '=' + value, params = '?' + newParam;

    // If the "search" string exists, then build params from it
    if (urlQueryString) {
        keyRegex = new RegExp('([\?&])' + key + '[^&]*');
        // If param exists already, update it
        if (urlQueryString.match(keyRegex) !== null) {
            params = urlQueryString.replace(keyRegex, "$1" + newParam);
        } else { // Otherwise, add it to end of query string
            params = urlQueryString + '&' + newParam;
        }
    }
    if (value == 1) {
        // console.log(ctx);
    }
    window.history.replaceState({}, "", baseUrl + params);
}

$('body').delegate('[data-click="swal-confirmation-delete-kk"]','click',function(e){
    var id = ($(this).attr('data-target-id'));
    e.preventDefault();
    playAudio('fail');
    Swal.fire({
        title: 'Are you sure?',
        text: 'You will not be able to recover this data! *Menghapus KK mengakibatkan daftar anggota keluarga di dalamnya ikut terhapus',
        icon: 'warning',
        confirmButtonText: 'Yes',
        showCancelButton: true,
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Processing...', '', '', {
                showCancelButton: false,
                showConfirmButton: false,
            });
            $.ajax({
                url: 'penduduk/kk_penduduk_delete',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function (response) {
                    if (response.status == 'ok') {
                        Swal.fire({
                            title: 'Delete Success...',
                            icon: 'success',
                            showCancelButton: false,
                            showConfirmButton: false,
                            timer: 1000
                        }).then(function () {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Delete Failed...',
                            icon: 'error',
                            showCancelButton: false,
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    // alert(textStatus, errorThrown);
                    Swal.fire({
                        title: 'Error!',
                        text: textStatus,
                        icon: 'error',
                        showCancelButton: false,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        }
    })
});

$('body').delegate('[data-click="swal-confirmation-delete-art"]','click',function(e){
    var id = ($(this).attr('data-target-id'));
    e.preventDefault();
    playAudio('fail');
    swal({
        title: 'Yakin ingin menghapus data ini?',
        icon: 'info',
        buttons: {
            cancel: {
                text: 'Batal',
                value: null,
                visible: true,
                className: 'btn btn-default',
                closeModal: true,
            },
            confirm: {
                text: 'Ya',
                value: true,
                visible: true,
                className: 'btn btn-primary',
                closeModal: false,
            }
        }
    }).then(function(isConfirm) {
      if (isConfirm) {
        swal('Processing...','','',{
            buttons: false,
        });
        $.ajax({
            url : 'penduduk/art_delete',
            type : 'POST',
            dataType : 'json',
            data : {id : id},
            success : function(response){
                if(response.status == 'ok'){
                    swal('Delete Success...', response.msg,'success',{
                      buttons: false,
                      timer: 1000
                    }).then(function(){
                		window.location.href = window.location.href+'?tabopen=3';
                    });
                }
                else{
                    swal('Delete Failed...', response.msg,'error',{
                        buttons: false,
                        timer: 2000
                    });
                }
            },
            error : function(jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
      }
    })
});

$('body').delegate('[data-click="swal-confirmation-delete-warga"]','click',function(e){
    var id = ($(this).attr('data-target-id'));
    e.preventDefault();
    playAudio('fail');
    Swal.fire({
        title: 'Are you sure?',
        text: 'You will not be able to recover this data!',
        icon: 'warning',
        confirmButtonText: 'Yes',
        showCancelButton: true,
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Processing...', '', '', {
                showCancelButton: false,
                showConfirmButton: false,
            });
            $.ajax({
                url: 'penduduk/penduduk_delete',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function (response) {
                    if (response.status == 'ok') {
                        Swal.fire({
                            title: 'Delete Success...',
                            icon: 'success',
                            showCancelButton: false,
                            showConfirmButton: false,
                            timer: 1000
                        }).then(function () {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Delete Failed...',
                            icon: 'error',
                            showCancelButton: false,
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    // alert(textStatus, errorThrown);
                    Swal.fire({
                        title: 'Error!',
                        text: textStatus,
                        icon: 'error',
                        showCancelButton: false,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        }
    })
});