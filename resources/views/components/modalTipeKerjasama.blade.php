<div class="modal fade" id="modal-tipe-kerjasama" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tipe Kerjasama Baru</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <label for="tipe-baru" class="control-label">Nama Tipe</label>
                        </div>
                        <div class="col-md">
                            <input type="text" class="form-control" id="tipe-baru">
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-tipe"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-primary" id="save-tipe">SAVE</button>
            </div>
        </div>
    </div>
</div>

<script>

    //button create post event
    $(document).on('click', '#tipeKerjaBaru', function () {
            $("#modal-tipe-kerjasama").modal("show");
            $("#modal-tipe-kerjasama").on('shown.bs.modal', () => {
                $("#tipe-baru").focus()
            })
    });

    //action update post
    $('#save-tipe').click(function(e) {
        e.preventDefault();

        //define variable
        let tipe   = $('#tipe-baru').val();
        let token   = $("meta[name='csrf-token']").attr("content");

        //ajax
        $.ajax({
            url: `/tipe_kerjasama_baru`,
            type: "POST",
            data: {
                "tipe": tipe,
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
                $('#modal-tipe-kerjasama').modal('hide');
                $('#modal-tipe-kerjasama').find("input").val("").end();
                refreshSelection($("#tipe"),"/tipe_kerjasama");
            },
            error:function(error){
                if(error.responseJSON.message) {

                    //show alert
                    $('#alert-tipe').removeClass('d-none');
                    $('#alert-tipe').addClass('d-block');

                    //add message to alert
                    $('#alert-tipe').html(error.responseJSON.message);
                }
            }
        });
    });
</script>
