<div class="modal fade" id="modal-mitra" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mitra Baru</h5>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <label for="mitra-baru" class="control-label">Nama Mitra</label>
                        </div>
                        <div class="col-md">
                            <input type="text" class="form-control" id="mitra-baru">
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-mitra"></div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <label for="jenisMitra-baru" class="control-label">Jenis Mitra</label>
                        </div>
                        <div class="col-md">
                            <select class="form-select" id="jenisMitra-baru">
                                <option disabled selected>Pilih jenis mitra</option>
                                @foreach ($jenisMitra as $item)
                                    <option value={{ $item->id }}>{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-jenisMitra"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-primary" id="save-mitra">SAVE</button>
            </div>
        </div>
    </div>
</div>

<script>
    //button create post event
    $(document).on('click', '#mitraBaru', function () {
        $("#modal-mitra").modal("show");
        $("#modal-mitra").on('shown.bs.modal', () => {
            $("#mitra-baru").focus()
        })
    });

    //action update post
    $('#save-mitra').click(function(e) {
        e.preventDefault();

        //define variable
        let mitra       = $('#mitra-baru').val();
        let jenis_mitra = $('#jenisMitra-baru').val();
        let token       = $("meta[name='csrf-token']").attr("content");

        //ajax
        $.ajax({
            url: `/mitra_baru`,
            type: "POST",
            data: {
                "mitra": mitra,
                "jenis_mitra": jenis_mitra,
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
                $('#modal-mitra').modal('hide');
                $('#modal-mitra').find("input").val("").end();
                refreshSelection($("#mitra"),"/mitra");
            },
            error:function(e){
                console.log(e.responseJSON.message);

                if(e.responseJSON.errors.mitra) {

                    //show alert
                    $('#alert-mitra').removeClass('d-none');
                    $('#alert-mitra').addClass('d-block');

                    //add message to alert
                    $('#alert-mitra').html(e.responseJSON.errors.mitra);
                }

                if(e.responseJSON.errors.jenis_mitra) {

                    //show alert
                    $('#alert-jenisMitra').removeClass('d-none');
                    $('#alert-jenisMitra').addClass('d-block');

                    //add message to alert
                    $('#alert-jenisMitra').html(e.responseJSON.errors.jenis_mitra);
                }
            }

        });

    });

</script>
