<div class="modal fade" id="modal-jenis-mitra" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Jenis Mitra Baru</h5>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <label for="jenis-mitra-baru" class="control-label">Nama Jenis Mitra</label>
                        </div>
                        <div class="col-md">
                            <input type="text" class="form-control" id="jenis-mitra-baru">
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-jenis-mitra"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-primary" id="save-jenis-mitra">SAVE</button>
            </div>
        </div>
    </div>
</div>

<script>
    //button create post event
    $(document).on('click', '#jenisMitraBaru', function () {
        $("#modal-jenis-mitra").modal("show");
        $("#modal-jenis-mitra").on('shown.bs.modal', () => {
            $("#jenis-mitra-baru").focus()
        })
    });

    //action update post
    $('#save-jenis-mitra').click(function(e) {
        e.preventDefault();

        //define variable
        let jenisMitra  = $('#jenis-mitra-baru').val();
        let token       = $("meta[name='csrf-token']").attr("content");

        //ajax
        $.ajax({
            url: `/jenis_mitra_baru`,
            type: "POST",
            data: {
                "jenisMitra": jenisMitra,
                "_token": token
            },
            success:function(response){

                //show success message
                Swal.fire({
                    icon: 'success',
                    title: `${response.message}`,
                    showConfirmButton: false,
                    timer: 3000
                });

                //close modal
                $('#modal-jenis-mitra').modal('hide');
                $('#modal-jenis-mitra').find("input").val("").end();
                refreshSelection($("#mitra"),"/mitra");
            },
            error:function(e){
                console.log(jenisMitra);

                console.log(e.responseJSON.message);

                if(e.responseJSON.errors.jenisMitra) {

                    //show alert
                    $('#alert-jenis-mitra').removeClass('d-none');
                    $('#alert-jenis-mitra').addClass('d-block');

                    //add message to alert
                    $('#alert-jenis-mitra').html(e.responseJSON.errors.jenisMitra);
                }
            }
        });
    });

</script>
