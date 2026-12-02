<style>
    .modern-toggle {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        margin: 0;
        user-select: none;
    }

    .modern-toggle input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .modern-toggle .toggle-track {
        position: relative;
        width: 42px;
        height: 23px;
        background: #d1d5db;
        border-radius: 20px;
        transition: all .25s ease;
        flex-shrink: 0;
    }

    .modern-toggle .toggle-track::before {
        content: "";
        position: absolute;
        width: 17px;
        height: 17px;
        top: 3px;
        left: 3px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,.2);
        transition: all .25s ease;
    }

    .modern-toggle input:checked + .toggle-track {
        background: #16a34a;
    }

    .modern-toggle input:checked + .toggle-track::before {
        transform: translateX(19px);
    }

    .modern-toggle .toggle-text {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        min-width: 55px;
        transition: color .2s ease;
    }

    .modern-toggle input:checked ~ .toggle-text {
        color: #16a34a;
    }

    .modern-toggle input:focus-visible + .toggle-track {
        outline: 3px solid rgba(59,130,246,.25);
    }

    .modern-toggle input:disabled + .toggle-track {
        opacity: .5;
        cursor: not-allowed;
    }

    .modern-toggle:hover .toggle-track {
        filter: brightness(.95);
    }
</style>
<div class="row">
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Nama Komposisi</label>
                    <input
                        type="text"
                        name="nama_komposisi"
                        class="form-control"
                        placeholder="Cari nama komposisi..."
                        value="<?php echo isset($nama_komposisi) ? $nama_komposisi : ''; ?>"
                    >
                </div>

                <div class="form-group col-md-2">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="1" <?php echo (isset($status) && $status == '1') ? 'selected' : ''; ?>>
                            Aktif
                        </option>
                        <option value="0" <?php echo (isset($status) && $status == '0') ? 'selected' : ''; ?>>
                            Nonaktif
                        </option>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>Dilarang</label>
                    <select name="is_dilarang" class="form-control">
                        <option value="">Semua</option>
                        <option value="1" <?php echo (isset($is_dilarang) && $is_dilarang == '1') ? 'selected' : ''; ?>>
                            Ya
                        </option>
                        <option value="0" <?php echo (isset($is_dilarang) && $is_dilarang == '0') ? 'selected' : ''; ?>>
                            Tidak
                        </option>
                    </select>
                </div>

                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true">
                        <i class="fa fa-search" style="margin-right: 6px;"></i> Search
                    </button>
                </div>

                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <a href="<?php echo base_url(); ?>backend/komposisi/add"
                       class="btn btn-block btn-success">
                        <i class="fa fa-plus" style="margin-right: 6px;"></i>
                        Add Komposisi
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Komposisi</h4>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Komposisi</th>
                                <th>Status</th>
                                <th>Komposisi Dilarang</th>
                                <th>Keterangan</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($datas)) { ?>
                                <?php $no = $start + 1; ?>

                                <?php foreach ($datas as $key => $value) { ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($value->nama_komposisi); ?>
                                        </td>

                                        <td>
                                            <label class="modern-toggle">
                                                <input type="checkbox"
                                                    class="toggle-komposisi"
                                                    id="status_<?php echo $value->id_komposisi; ?>"
                                                    data-id="<?php echo encrypt_decrypt('encrypt', $value->id_komposisi); ?>"
                                                    data-field="status"
                                                    data-label="Status"
                                                    <?php echo $value->status == '1' ? 'checked' : ''; ?>>

                                                <span class="toggle-track"></span>
                                                <span class="toggle-text"><?php echo $value->status == '1' ? 'Aktif' : 'Nonaktif'; ?></span>
                                            </label>
                                        </td>
                                        <td>
                                            <label class="modern-toggle">
                                                <input type="checkbox"
                                                    class="toggle-komposisi"
                                                    id="dilarang_<?php echo $value->id_komposisi; ?>"
                                                    data-id="<?php echo encrypt_decrypt('encrypt', $value->id_komposisi); ?>"
                                                    data-field="is_dilarang"
                                                    data-label="Komposisi Dilarang"
                                                    <?php echo $value->is_dilarang == '1' ? 'checked' : ''; ?>>

                                                <span class="toggle-track"></span>
                                                <span class="toggle-text"><?php echo $value->is_dilarang == '1' ? 'Ya' : 'Tidak'; ?></span>
                                            </label>
                                        </td>
                                        <td>
                                            <?php echo !empty($value->keterangan)
                                                ? htmlspecialchars($value->keterangan)
                                                : '-'; ?>
                                        </td>

                                        <td>
                                            <?php echo $value->created_at; ?>
                                        </td>

                                        <td>
                                            <a href="<?php echo base_url(); ?>backend/komposisi/edit/<?php echo encrypt_decrypt('encrypt', $value->id_komposisi); ?>"
                                               class="btn btn-primary shadow btn sharp">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            <a href="javascript:void(0)"
                                               class="btn btn-danger shadow btn sharp"
                                               onclick='deleteData("<?php echo encrypt_decrypt("encrypt", $value->id_komposisi); ?>")'>
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>

                            <?php } else { ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Data komposisi tidak ditemukan.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="btn-group mt-2 text-right">
                                    Showing <?php echo ($start + 1); ?>
                                    to <?php echo $start + count($datas); ?>
                                    of <?php echo $total_data; ?> entries
                                </div>
                            </div>

                            <div class="col-md-6 text-right">
                                <style type="text/css">
                                    .pagination {
                                        justify-content: flex-end !important;
                                    }
                                </style>

                                <?php if ($pagination != "") { ?>
                                    <?php echo $pagination; ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function deleteData(id) {
        swal({
            title: 'Are you sure?',
            text: "Anda yakin akan menghapus komposisi ini?",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.value) {
                window.location.href =
                    "<?php echo base_url('backend/komposisi/delete/'); ?>" + id;
            }
        });
    }
</script>

<style type="text/css">
    .swal2-select {
        display: none !important;
    }
</style>


<script type="text/javascript">
    var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
    var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

    $(document).on('change', '.toggle-komposisi', function () {
        var toggle = $(this);
        var id = toggle.data('id');
        var field = toggle.data('field');
        var label = toggle.data('label');
        var value = toggle.is(':checked') ? 1 : 0;
        var previousValue = value == 1 ? 0 : 1;
        var textElement = toggle.siblings('.toggle-text');

        toggle.prop('disabled', true);

        swal({
            title: 'Konfirmasi Perubahan',
            text: 'Apakah Anda yakin ingin mengubah ' + label + '?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Ubah',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (!result.value) {
                toggle.prop('checked', previousValue == 1);
                toggle.prop('disabled', false);
                return;
            }

            var requestData = {id: id, field: field, value: value};
            requestData[csrfName] = csrfHash;

            $.ajax({
                url: '<?php echo base_url("backend/komposisi/update-toggle"); ?>',
                type: 'POST',
                data: requestData,
                dataType: 'JSON',
                success: function (response) {
                    if (response.csrfHash) csrfHash = response.csrfHash;

                    if (response.status) {
                        var newValue = parseInt(response.value);
                        toggle.prop('checked', newValue == 1);
                        textElement.text(field == 'status' ? (newValue == 1 ? 'Aktif' : 'Nonaktif') : (newValue == 1 ? 'Ya' : 'Tidak'));

                        swal({
                            type: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 1200,
                            showConfirmButton: false
                        });
                    } else {
                        toggle.prop('checked', previousValue == 1);
                        swal('Oops...', response.message, 'error');
                    }
                },
                error: function (xhr) {
                    toggle.prop('checked', previousValue == 1);

                    var message = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Terjadi kesalahan saat memperbarui data.';

                    swal('Oops...', message, 'error');
                },
                complete: function () {
                    toggle.prop('disabled', false);
                }
            });
        });
    });
</script>



<?php if ($this->session->flashdata('error')) { ?>
    <script>
        swal({
            type: 'error',
            title: 'Oops...',
            text: <?php echo json_encode($this->session->flashdata('error')); ?>
        });
    </script>
<?php } else if ($this->session->flashdata('success')) { ?>
    <script>
        swal({
            type: 'success',
            title: 'Success',
            text: <?php echo json_encode($this->session->flashdata('success')); ?>
        });
    </script>
<?php } ?>