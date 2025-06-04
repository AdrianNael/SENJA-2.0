function refreshSelect(){
    $(".select2").select2({
        width: "100%",
        placeholder: "Ketikan Pilihan",
    });
};

$('.narahubung').on('change', '.select2', function() {

    if ($(this).val() == "tambah") {
        $("#modal-narahubung").modal("show");
        $("#modal-lingkup-kerja").on('shown.bs.modal', () => {
            $("#lingkup-baru").focus()
        })
        $(this).val("Pilih Narahubung").change();
    }else{
        let order   = $(this).data('order');
        let id      = $(this).val();
        if (id) {
            $.ajax({
                url:  `/employee/${id}`,
                contentType: "application/json; charset=utf-8",
                type: "get",
                data: {},
                success: function(data) {
                    if (data.success == true) {
                        $("#no_telp_narahubung" + order).val(data.phone);
                        $("#email_narahubung" + order).val(data.email);
                    } else {
                        alert("Cannot find info");
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {}
            });
        } else {
            $("#no_telp_narahubung" + order).val(null);
            $("#email_narahubung" + order).val(null);
        }
    }
});

$(document).on('click',"button.btn-rmv", function(){
    let order = $(this).data('order');
    $("div.pic"+ order).remove();
    sessionStorage.setItem('appendIteration', --i);
});

$(document).ready(function() {
   refreshSelect();
});
