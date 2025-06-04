<div class="modal fade" id="modal-kontak-mitra" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kontak Mitra</h5>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '#kontak_mitra', function () {
        $("#modal-kontak-mitra").modal("show");
        $("#modal-kontak-mitra").on('shown.bs.modal', () => {
            $("#mitra-baru").focus()
        })
    });
</script>
