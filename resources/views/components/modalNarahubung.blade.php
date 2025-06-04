<div class="modal fade" id="modal-narahubung" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Narahubung Baru</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-3">
                            <label for="narahubung-baru" class="control-label required">Nama</label>
                        </div>
                        <div class="col-md">
                            <input type="text" class="form-control" id="narahubung-baru">
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-narahubung"></div>
                    </div>
                    <div class="row align-items-center mb-4">
                        <div class="col-md-3">
                            <label for="email-baru" class="control-label required">Email</label>
                        </div>
                        <div class="col-md">
                            <input type="email" class="form-control" id="email-baru" placeholder="someone@example.com">
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-email"></div>
                    </div>
                    <div class="row align-items-center mb-4">
                        <div class="col-md-3">
                            <label for="fungsi-unit-baru" class="control-label required">Fungsi / Unit</label>
                        </div>
                        <div class="col-md">
                            <select class="form-select" id="fungsi-unit-baru">
                                <option disabled selected>Pilih Fungsi / Unit</option>
                                @foreach ($unit as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-fungsi-unit"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                <button type="button" class="btn btn-primary" id="save-narahubung">SAVE</button>
            </div>
        </div>
    </div>
</div>

<script>
    //action update post
    $('#save-narahubung').click(function(e) {
        e.preventDefault();

        //define variable
        let narahubung  = $('#narahubung-baru').val();
        let email       =$("#email-baru").val();
        let unit        =$("#fungsi-unit-baru").val();
        let token       = $("meta[name='csrf-token']").attr("content");
        
        //ajax
        $.ajax({
            url: "{{ route('narahubung.store') }}",
            type: "POST",
            data: {
                "nama": narahubung,
                "email": email,
                "unit": unit,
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
                $('#modal-narahubung').modal('hide');
                refreshSelection($(".select-narahubung"),"/employee");
            },
            error:function(error){
                if(error.responseJSON.message) {

                    //show alert
                    $('#alert-narahubung').removeClass('d-none');
                    $('#alert-narahubung').addClass('d-block');

                    //add message to alert
                    $('#alert-narahubung').html(error.responseJSON.message);
                } 
            }
        });
    });
</script>