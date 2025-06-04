<div class="modal fade" id="modal-dokumen-kerjsama" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Dokumen Kerja Sama</h5>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" id="upload-dokumen-kerjasama">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <label for="dokumen-kerjasama" class="control-label">Upload Dokumen</label>
                            </div>
                            <div class="col-md">
                                <input type="file" name="files[]" class="form-control" id="dokumen-kerjasama" multiple accept=".pdf, .doc, .docx">
                            </div>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-dokumen-kerjasama"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                    <button type="submit" class="btn btn-primary" id="save-dokumen-kerjasama">SAVE</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '#uploadFile', function () {
        $("#modal-dokumen-kerjsama").modal("show");
        $('#upload-dokumen-kerjasama').data("id",$(this).data("id"));
    });

    $('#upload-dokumen-kerjasama').submit(function(e) {
        e.preventDefault();

        //define variable
        let idKerjasama = $(this).data("id");
        let token       = $("meta[name='csrf-token']").attr("content");
        let formData    = new FormData(this);
        formData.append("kerjasama_id",idKerjasama);

        //ajax
        $.ajax({
            url: `/dokumen_kerjasama`,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            headers: {'X-CSRF-TOKEN': token},
            xhr: function() {
                var xhr = $.ajaxSettings.xhr();
                xhr.upload.onprogress = function(e) {
                    swal.fire({
                        html: '<h4>Tunggu Sebentar...</h4>',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                    })
                    Swal.showLoading()
                };
                return xhr;
            },
            success:function(response){
                $(document).ajaxStop(function(){
                    window.location.reload();
                });
            },
            error:function(error){
                console.log(error.responseJSON.message);

                if(error.responseJSON.errors.files) {
                    //show alert
                    $('#alert-dokumen-kerjasama').removeClass('d-none');
                    $('#alert-dokumen-kerjasama').addClass('d-block');

                    //add message to alert
                    $('#alert-dokumen-kerjasama').html(error.responseJSON.errors.files);
                }
            }
        });
    });

</script>
