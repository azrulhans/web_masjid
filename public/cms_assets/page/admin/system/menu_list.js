$(document).ready(function () {
    $('#tree').jstree({
        'plugins': ['contextmenu', 'dnd'],
        'core': {
            'data': {
                'url': function (node) {
                    return "system/crud_menu_tree?operation=get_node";
                },
                'dataType': "json",
                "error": function (jqXHR, textStatus, errorThrown) { $('#tree').html("<h3>There was an error while loading data for this tree</h3><p>" + jqXHR.responseText + "</p>"); }
            },
            'check_callback': true,
        }
    }).on('create_node.jstree', function (e, data) {
        $.get('system/crud_menu_tree?operation=create_node', { 'id': data.node.parent, 'position': data.position, 'text': data.node.text })
            .done(function (d) {
                default_swal_success()
                data.instance.set_id(data.node, d.id);
            })
            .fail(function () {
                default_swal_failed()
                data.instance.refresh();
            });
    }).on('rename_node.jstree', function (e, data) {
        playAudio('fail');
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            confirmButtonText: 'Yes',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.get('system/crud_menu_tree?operation=rename_node', { 'id': data.node.id, 'text': data.text })
                    .done(function (d) {
                        default_swal_success()
                    })
                    .fail(function (response) {
                        default_swal_failed()
                    });
            }
            data.instance.refresh();
        })
    }).on('delete_node.jstree', function (e, data) {
        playAudio('fail');
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            confirmButtonText: 'Yes',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.get('system/crud_menu_tree?operation=delete_node', { 'id': data.node.id, 'real_id': data.node.data.id })
                    .done(function (d) {
                        default_swal_success()
                    })
                    .fail(function (response) {
                        default_swal_failed()
                    });
            }
            data.instance.refresh();
        })
    }).on('copy_node.jstree', function (e, data) {
        // $app.debug('copy_node completed', data);
        alert('Copy feature is disabled');
    }).on('move_node.jstree', function (e, data) {
        // prepare order
        var elements = [];
        console.log(data.node.parent);
        var data_order = {
            'NavigationNode': [],
            'ParentID': '#'
        };
        if(data.node.parent != '#'){
            var ParentID = $('#' + data.node.parent).attr('id') == 'navigationTree' ? 0 : $('#' + data.node.parent).attr('id');
            $("#" + $('#' + data.node.parent).attr('id') + " > ul > li").each(function (index,
                elm) {
                elements[index] = {
                    'node_id': $(elm).attr('id'),
                    'line': index
                };
            });
            var data_order = {
                'NavigationNode': elements,
                'ParentID': ParentID
            };
        }
        //
        playAudio('fail');
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            confirmButtonText: 'Yes',
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                // $.get('system/crud_menu_tree?operation=move_node', { 'id': data.node.id, 'parent_id': data.node.parent, 'position': data.position, 'text': data.node.text, 'position': data.position, 'position_all': data_order })
                //     .done(function (d) {
                //         default_swal_success()
                //     })
                //     .fail(function (response) {
                //         default_swal_failed()
                //     });
                $.ajax({
                    url: 'system/crud_menu_tree',
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        operation: 'move_node',
                        id: data.node.id,
                        parent_id: data.node.parent,
                        position: data.position,
                        text: data.node.text,
                        position: data.position,
                        position_all: data_order
                    },
                    success: function (result) {
                        if (result.status == "ok") {
                            default_swal_success()
                        } else {
                            default_swal_failed()

                        }
                    }
                });
            }
            data.instance.refresh();
        })
    });

    $('#tree').on("select_node.jstree", function (e, data) {
        var id = data.node.id;
        $.ajax({
            url: 'system/ajax_menu_information',
            dataType: 'json',
            type: 'POST',
            data: {
                id: id
            },
            success: function (result) {
                if (result.status == "ok") {
                    $('#table-menu-information').empty();
                    var alias_input = '<input class="form-control form-control-sm" id="alias" value="' + result.data.target + '">';
                    var icon_input = '<input class="form-control form-control-sm" id="icon" value="' + result.data.icon + '">';
                    var table = '<table class="table table-bordered">' +
                        '<tr><td width="30%" class="row-title text-center">Menu</td><td>' + result.data.name + '</td></tr>' +
                        '<tr><td width="30%" class="row-title text-center">Parent</td><td>' + result.data.id_parent + '</td></tr>' +
                        '<tr><td width="30%" class="row-title text-center">Alias</td><td>' + alias_input + '</td></tr>' +
                        '<tr><td width="30%" class="row-title text-center">Icon Class</td><td>' + icon_input + '</td></tr>' +
                        '</table>' +
                        '<button type="button" id="btn-update" class="btn btn-sm btn-info">Update</button>';
                    $('#table-menu-information').append(table);
                }
            }
        });
    });
});


$('body').delegate('#btn-update', 'click', function (e) {
    var alias = $('#alias').val();
    var icon = $('#icon').val();
    var id = $("#tree").jstree("get_selected", true)[0].id;

    $('.btn-ubah').addClass('disabled');
    $.ajax({
        url: 'system/ajax_update_menu',
        dataType: 'json',
        type: 'POST',
        data: {
            id: id,
            icon: icon,
            alias: alias
        },
        success: function (result) {
            if (result.status == "ok") {
                $('.btn-ubah').removeClass('disabled');
                default_swal_success()
            } else {
                $('.btn-ubah').removeClass('disabled');
                default_swal_failed()
            }
        }
    });
});

$('body').delegate('#btn-add-menu', 'click', function (e) {
    $('#menu-modal-form-name').val('');
    $('#menu-modal-form').attr('action', 'menu_add');
    $('#btn-submit-modal').text('Add');
    $('#modal-menu').modal();
});

$('#menu-modal-form').validate({
    ignore: {},
    rules: {},
    submitHandler: function (form) {
        var target = $(form).attr('action')
        $('#menu-modal-form .alert-warning').removeClass('d-none');
        $('#menu-modal-form .alert-success').addClass('d-none');
        $('#menu-modal-form .alert-danger').addClass('d-none');
        $.ajax({
            url: target,
            type: 'POST',
            dataType: 'json',
            data: $(form).serialize(),
            success: function (response) {
                $('#menu-modal-form .alert-warning').addClass('d-none');
                if (response.status == 'ok') {
                    $('#menu-modal-form .alert-success').removeClass('d-none').children('span').text(response.msg);
                    $('#modal-menu').modal('hide');
                    $('#tree').jstree(true).refresh();
                } else
                    $('#menu-modal-form .alert-danger').removeClass('d-none').children('span').html(response.msg + "<br>Description: " + response.desc);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert(textStatus, errorThrown);
            }
        });
    }
});