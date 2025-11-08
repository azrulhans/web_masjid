function createDatatableObject(ajax, columns) {
    return {
        responsive: true,
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: ajax,
        columns: columns,
    }
}