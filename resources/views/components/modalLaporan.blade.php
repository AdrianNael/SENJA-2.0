<div class="modal fade" id="modal-laporan" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Laporan</h5>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" id="file-upload">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <div id="select-unit">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-2">
                                    <label for="unit" class="control-label">Fungsi / Unit</label>
                                </div>
                                <div class="col-md">
                                    <select name="unit[]" class="form-select" id="unit-0"></select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-primary" id="tambah-input-unit"><i class="fa-solid fa-plus"></i></button>
                                </div>
                                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-unit"></div>
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <label for="file_laporan" class="control-label">Upload File</label>
                            </div>
                            <div class="col-md">
                                <input type="file" name="files[]" class="form-control" id="file_laporan" multiple accept=".pdf, .doc, .docx">
                            </div>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-file-laporan"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                    <button type="submit" class="btn btn-primary" id="save-laporan">SAVE</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var iteration = 0;

    function getUnit() {
        let select = $(`#unit-`+iteration);
        select.find("option").remove();

        $.ajax({
            url: `/fungsi_unit`,
            type: "GET",
            data: {},
            success: function(respond) {
                respond.forEach(element => {
                    let option = "<option value='" + element.id + "'>" + element.nama +"</option>";
                    select.append(option);
                });
            },
            error: function(jqXHR, textStatus, errorThrown) {}
        })
        iteration++;
    }

    $(document).on('click', '.upload-file', function () {
        $("#modal-laporan").modal("show");
        $('#file-upload').data("id",$(this).data("id"));

        getUnit();
    });

    $("#tambah-input-unit").click(function() {
        $("#select-unit").append('<div class="row align-items-center mb-3" id="append-unit-'+ iteration +'"><div class="col-md-2"></div><div class="col-md"><select name="unit[]" class="form-select" id="unit-'+ iteration +'"></select></div><div class="col-md-1"><button type="button" class="btn btn-danger btn-rmv" data-order='+ iteration +'><i class="fa-solid fa-trash"></i></button></div></div>');
        getUnit();
    })

    $(document).on("click",".btn-rmv",function(){
        let order = $(this).data('order');
        $("#append-unit-"+ order).remove();
        iteration--;
    })

    $('#file-upload').submit(function(e) {
        e.preventDefault();

        //define variable
        let idKerjasama = $(this).data("id");
        let token       = $("meta[name='csrf-token']").attr("content");
        let formData    = new FormData(this);
        formData.append("kerjasama_id",idKerjasama);

        //ajax
        $.ajax({
            url: `/laporan`,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            headers: {'X-CSRF-TOKEN': token},
            success:function(response){

                //show success message
                Swal.fire({
                    icon: 'success',
                    title: `${response.message}`,
                    showConfirmButton: false,
                    timer: 3000
                });

                //close modal & clear input in modal
                $('#modal-laporan').find("input").val("").end();
                $('#modal-laporan').modal('hide');
            },
            error:function(error){
                console.log(error.responseJSON.message);

                if(error.responseJSON.errors.judul_laporan) {
                    //show alert
                    $('#alert-judul-laporan').removeClass('d-none');
                    $('#alert-judul-laporan').addClass('d-block');

                    //add message to alert
                    $('#alert-judul-laporan').html(error.responseJSON.errors.judul_laporan);
                }

                if(error.responseJSON.errors.unit) {
                    //show alert
                    $('#alert-unit').removeClass('d-none');
                    $('#alert-unit').addClass('d-block');

                    //add message to alert
                    $('#alert-unit').html(error.responseJSON.errors.unit);
                }

                if(error.responseJSON.errors.files) {
                    //show alert
                    $('#alert-file-laporan').removeClass('d-none');
                    $('#alert-file-laporan').addClass('d-block');

                    //add message to alert
                    $('#alert-file-laporan').html(error.responseJSON.errors.files);
                }
            }
        });
    });

</script>
