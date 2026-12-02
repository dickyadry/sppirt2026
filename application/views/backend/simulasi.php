<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dt-simulasi" class="display" width="100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pelaku Usaha</th>
                                <th>Provinsi</th>
                                <th>Kota</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-form">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 65vh; overflow-y: auto;">
                <form id="form">
                    <div class="row">
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">Nama Pelaku Usaha</label>
                            <input type="text" class="form-control" nama="Nama Pelaku Usaha" id="nama_pelaku_usaha" name="nama_pelaku_usaha" placeholder="" disabled>
                            <div class="nama_pelaku_usaha_error text-danger"></div>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">NIK</label>
                            <input type="text" class="form-control" id="nik" nama="NIK" name="nik" maxlength="16" minlength="16" placeholder="" disabled>
                            <div class="nik_error text-danger"></div>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">Nama Usaha</label>
                            <input type="text" class="form-control" nama="Nama Usaha" id="nama_usaha" name="nama_usaha" placeholder="" disabled>
                            <div class="nama_usaha-error"></div>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">NIB</label>
                            <input type="text" class="form-control" id="nib" nama="NIB" name="nib" placeholder="" disabled>
                            <div class="nib_error text-danger"></div>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">No Telpon</label>
                            <input type="text" name="no_telp" id="no_telp" class="form-control" nama="No Telpon" placeholder="" disabled>
                            <div class="no_telp_error text-danger"></div>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" nama="Email" disabled>
                            <div class="email_error text-danger"></div>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">Provinsi</label>
                            <input type="nama_prov" name="nama_prov" id="nama_prov" class="form-control" nama="nama_prov" disabled>
                            <div class="nama_prov_error text-danger"></div>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label class="text-label">Kab/Kota</label>
                            <div id="show-kab-kota">
                            <input type="nama_kota" name="nama_kota" id="nama_kota" class="form-control" nama="nama_kota" disabled>
                            </div>
                            <div class="nama_kota_error text-danger"></div>
                        </div>
                        </div>
                        <div class="col-lg-12">
                        <div class="form-group">
                            <label class="text-label">Alamat</label>
                            <textarea name="alamat_lengkap" id="alamat_lengkap" nama="alamat_lengkap" class="form-control" disabled></textarea>
                            <div class="alamat_lengkap_error text-danger"></div>
                        </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        loadData()
    })

    function loadData() {
        dt = $('#dt-simulasi').DataTable({
            // "processing": true,
            // "serverSide": true,

            "processing": true,
            "serverSide": true,
            "destroy": true,
            "ajax": {
                "url": base_url + "backend/simulasi/getDataSimulasi",
                "type": "POST",
            },
            "columnDefs": [{
                    targets: [-1, 0],
                    orderable: false
                },
                {
                    targets: [-1, 0],
                    class: 'text-nowrap text-center'
                }
            ],
            "order": [],
        });
    }
    $('#btn-tambah').click(function() {
        aksi = 'tambah';
        $('#form')[0].reset()
        $('#modal-form').modal('show')
        $('.modal-title').text('Tambah Simulasi')
        $('.text-danger').empty()
        $('.is-invalid').removeClass('is-invalid')
        $('.is-valid').removeClass('is-valid')
    })


    function ButtonEdit(id) {
        aksi = 'ubah'
        // $('#form')[0].reset()

        $('.text-danger').empty()
        $('.is-invalid').removeClass('is-invalid')
        $('.is-valid').removeClass('is-valid')
        $('#modal-form').modal('show')
        $('.modal-title').text('Detail Simulasi')
        $.ajax({
            url: base_url + 'backend/simulasi/getDataById/' + id,
            dataType: 'json',
            success: (response) => {
                $.each(response.data, function(key, value) {
                    $('#' + key).val(value)
                })
            }
        })
    }


    $('.btn-submit').click(function() {
        $.ajax({
            url: base_url + 'backend/simulasi/' + aksi + 'kataterlarang',
            dataType: 'json',
            type: 'POST',
            data: $('#form').serialize(),
            success: (response) => {

                if (response.status) {
                    sukses(response.alert);
                    $('#modal-form').modal('hide')
                    dt.ajax.reload()
                } else {
                    var error = response.error
                    $.each(error, function(key, value) {

                        $('.' + key + '_error').html(value.length > 0 ? `<i class="fa fa-exclamation"> ${value}</i>` : value)
                        $('#' + key).removeClass('is-invalid').addClass(value.length > 0 ? 'is-invalid' : 'is-valid').find('.text-danger').remove()
                    })
                }
            }
        })
    })

    function ButtonDelete(id) {
        swal({
            title: "Yakin ingin menghapus data?",
            text: "Data yang sudah dihapus tidak bisa dikembalikan!!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Hapus!!",
            closeOnConfirm: !1
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: base_url + 'backend/simulasi/delete/' + id,
                    type: 'post',
                    dataType: 'json',
                    success: (response) => {
                        sukses(response.alert);
                        dt.ajax.reload()
                    }
                })
            }
        })
    }
</script>