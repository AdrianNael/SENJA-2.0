window.addEventListener('DOMContentLoaded', event => {
    // Simple-DataTables
    // https://github.com/fiduswriter/Simple-DataTables/wiki

    let optionsAdminRequest = {
        perPage: 5,
        columns: [
            // Disable sorting on the last columns
            { select: 7, sortable: false, searchable: false },
        ]
    };

    let optionsUserDaftar = {
        perPage: 5,
        columns: [
            // Disable sorting on the last columns
            { select: 8, sortable: false, searchable: false },
        ]
    };

    let optionsUserDaftarInisiasi = {
        perPage: 5,
        columns: [
            // Disable sorting on the last columns
            { select: 7, sortable: false, searchable: false },
        ]
    };

    let optionsDashboard = {
        sortable: false,
        perPage: 5,
        searchable: false,
    };

    let optionsManageData = {
        sortable: false,
        perPage: 10,
        searchable: false,
    };

    let optionsJenisMitra = {
        sortable: false,
        paging: false,
        searchable: false,
    };

    const datatablesSimpleUserDaftarInisiasi= document.getElementById("datatablesSimpleUserDaftarInisiasi");
    const datatablesSimpleAdminRequest      = document.getElementById('datatablesSimpleAdminRequest');
    const datatablesSimpleUserDaftar        = document.getElementById('datatablesSimpleUserDaftar');
    const datatablesSimpleDashboard         = document.getElementById('datatablesSimpleDashboard');
    const datatablesSimpleJenisMitra        = document.getElementById('datatablesSimpleJenisMitra');
    const datatablesSimpleManageData        = document.getElementById('datatablesSimpleManageData');

    if (datatablesSimpleAdminRequest) {
        new simpleDatatables.DataTable(datatablesSimpleAdminRequest, optionsAdminRequest);
    }
    else if (datatablesSimpleUserDaftar) {
        new simpleDatatables.DataTable(datatablesSimpleUserDaftar, optionsUserDaftar);
    }
    else if (datatablesSimpleDashboard) {
        new simpleDatatables.DataTable(datatablesSimpleDashboard, optionsDashboard);
    }
    else if (datatablesSimpleUserDaftarInisiasi) {
        new simpleDatatables.DataTable(datatablesSimpleUserDaftarInisiasi, optionsUserDaftarInisiasi);
    }
    else if (datatablesSimpleManageData) {
        new simpleDatatables.DataTable(datatablesSimpleManageData, optionsManageData);
    }
    else if (datatablesSimpleJenisMitra) {
        new simpleDatatables.DataTable(datatablesSimpleJenisMitra, optionsJenisMitra);
    }

});
