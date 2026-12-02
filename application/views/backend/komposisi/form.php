<div class="row">
    <div class="col-xl-12">
        <div class="d-sm-flex d-block align-items-center mb-4">
            <div class="mr-auto"></div>

            <div class="dashboard_bar mb-1">
                <a href="<?php echo base_url(); ?>backend/komposisi">
                    <button type="button" class="btn btn-rounded btn-primary">
                        <span class="btn-icon-left text-primary">
                            <i class="fa fa-arrow-left color-primary"></i>
                        </span>
                        Back
                    </button>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    Form Komposisi
                </h4>
            </div>

            <div class="card-body" id="body-komposisi">
                <div class="basic-form">

                    <?php
                        $action = isset($data->id_komposisi)
                            ? base_url() . 'backend/komposisi/update/' . encrypt_decrypt('encrypt', $data->id_komposisi)
                            : base_url() . 'backend/komposisi/save';
                    ?>

                    <form
                        class="form-komposisi"
                        action="<?php echo $action; ?>"
                        method="POST"
                    >

                        <div class="row">

                            <!-- Nama Komposisi -->
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="text-label">
                                        Nama Komposisi
                                        <font color="red"><sup>*</sup></font>
                                    </label>

                                    <input
                                        type="text"
                                        name="nama_komposisi"
                                        id="nama_komposisi"
                                        class="form-control"
                                        placeholder="Masukkan nama komposisi"
                                        value="<?php echo isset($data->nama_komposisi) ? htmlspecialchars($data->nama_komposisi, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                        maxlength="255"
                                        required
                                    >

                                    <div class="nama_komposisi_error text-danger"></div>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="text-label">
                                        Status
                                        <font color="red"><sup>*</sup></font>
                                    </label>

                                    <select
                                        name="status"
                                        id="status"
                                        class="form-control"
                                        required
                                    >
                                        <option value="1"
                                            <?php echo (!isset($data->status) || $data->status == '1') ? 'selected' : ''; ?>>
                                            Aktif
                                        </option>

                                        <option value="0"
                                            <?php echo (isset($data->status) && $data->status == '0') ? 'selected' : ''; ?>>
                                            Nonaktif
                                        </option>
                                    </select>

                                    <div class="status_error text-danger"></div>
                                </div>
                            </div>

                            <!-- Komposisi Dilarang -->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="text-label">
                                        Komposisi Dilarang
                                        <font color="red"><sup>*</sup></font>
                                    </label>

                                    <select
                                        name="is_dilarang"
                                        id="is_dilarang"
                                        class="form-control"
                                        required
                                    >
                                        <option value="0"
                                            <?php echo (!isset($data->is_dilarang) || $data->is_dilarang == '0') ? 'selected' : ''; ?>>
                                            Tidak
                                        </option>

                                        <option value="1"
                                            <?php echo (isset($data->is_dilarang) && $data->is_dilarang == '1') ? 'selected' : ''; ?>>
                                            Ya
                                        </option>
                                    </select>

                                    <div class="is_dilarang_error text-danger"></div>
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="text-label">
                                        Keterangan
                                    </label>

                                    <textarea
                                        name="keterangan"
                                        id="keterangan"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Masukkan keterangan komposisi (opsional)"
                                    ><?php echo isset($data->keterangan) ? htmlspecialchars($data->keterangan, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>

                                    <div class="keterangan_error text-danger"></div>
                                </div>
                            </div>

                        </div>

                        <!-- Submit -->
                        <div class="form-group" style="margin-top:20px">
                            <button type="submit" class="btn btn-primary float-right">
                                <i class="fa fa-save mr-1"></i>
                                Submit
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<style type="text/css">
    .swal2-select {
        display: none !important;
    }
</style>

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