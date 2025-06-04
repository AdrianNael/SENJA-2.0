<div class="modal fade" id="modal-lingkup-kerja" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Lingkup Kerja Baru</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <label for="lingkup-baru" class="control-label">Nama Lingkup</label>
                        </div>
                        <div class="col-md">
                            <input type="text" class="form-control" id="lingkup-baru">
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-lingkup"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-primary" id="save-lingkup">SAVE</button>
            </div>
        </div>
    </div>
</div>

<script>
    //button create post event
    $(document).on('click', '#lingkupBaru', function () {
            $("#modal-lingkup-kerja").modal("show");
            $("#modal-lingkup-kerja").on('shown.bs.modal', () => {
                $("#lingkup-baru").focus()
            })
    });

    //action update post
    $('#save-lingkup').click(function(e) {
        e.preventDefault();

        //define variable
        let lingkup   = $('#lingkup-baru').val();
        let token   = $("meta[name='csrf-token']").attr("content");

        //ajax
        $.ajax({
            url: `/lingkup_kerja_baru`,
            type: "POST",
            data: {
                "lingkup": lingkup,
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

                //close modal & clear input in modal
                $('#modal-lingkup-kerja').find("input").val("").end();
                $('#modal-lingkup-kerja').modal('hide');
                refreshSelection($("#lingkup"),"/lingkup_kerjasama");
            },
            error:function(error){
                if(error.responseJSON.message) {

                    //show alert
                    $('#alert-lingkup').removeClass('d-none');
                    $('#alert-lingkup').addClass('d-block');

                    //add message to alert
                    $('#alert-lingkup').html(error.responseJSON.message);
                }
            }

        });

    });

</script>
