<style type="text/css">
    table[border="1"] {
        border-collapse: collapse;
        color: #000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        width: 100%;
    }

    table[border="1"] th,
    table[border="1"] td {
        vertical-align: top;
        padding: 10px 5px;
        border: 1px solid #ebebeb;
        font-size: 13px;
        background: #fff;
        color: #666 !important;
    }

    table[border="1"] th {
        vertical-align: middle;
        background: #3FBBC0;
        color: #ebebeb !important;
        font-size: 13px;
        text-align: center;
    }
</style>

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
                <h4 class="card-title">Detail Komposisi</h4>
            </div>

            <div class="card-body" id="body-komposisi">
                <div class="basic-form">

                    <div class="form-row">

                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; padding-bottom: 10px; width:100%;">
                            <b>DATA KOMPOSISI</b>
                        </div>

                        <div class="col-lg-12">
                            <table border="1" style="width:100%">

                                <tr>
                                    <td width="35%">Nama Komposisi</td>
                                    <td width="1%">:</td>
                                    <td width="64%">
                                        <b>
                                            <?php echo isset($data->nama_komposisi)
                                                ? htmlspecialchars($data->nama_komposisi)
                                                : '-'; ?>
                                        </b>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Status</td>
                                    <td>:</td>
                                    <td>
                                        <?php if (isset($data->status) && $data->status == '1') { ?>
                                            <span class="badge badge-success">Aktif</span>
                                        <?php } else { ?>
                                            <span class="badge badge-danger">Nonaktif</span>
                                        <?php } ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Komposisi Dilarang</td>
                                    <td>:</td>
                                    <td>
                                        <?php if (isset($data->is_dilarang) && $data->is_dilarang == '1') { ?>
                                            <span class="badge badge-danger">Ya</span>
                                        <?php } else { ?>
                                            <span class="badge badge-success">Tidak</span>
                                        <?php } ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Keterangan</td>
                                    <td>:</td>
                                    <td>
                                        <?php echo !empty($data->keterangan)
                                            ? nl2br(htmlspecialchars($data->keterangan))
                                            : '-'; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Created At</td>
                                    <td>:</td>
                                    <td>
                                        <?php echo isset($data->created_at)
                                            ? $data->created_at
                                            : '-'; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Updated At</td>
                                    <td>:</td>
                                    <td>
                                        <?php echo isset($data->updated_at)
                                            ? $data->updated_at
                                            : '-'; ?>
                                    </td>
                                </tr>

                            </table>
                        </div>

                    </div>

                    <br>

                    <div class="form-row">
                        <div class="col-12">
                            <a href="<?php echo base_url(); ?>backend/komposisi/edit/<?php echo encrypt_decrypt('encrypt', $data->id_komposisi); ?>"
                               class="btn btn-primary px-5">
                                <i class="fa fa-pencil mr-1"></i>
                                Edit
                            </a>

                            <a href="<?php echo base_url(); ?>backend/komposisi"
                               class="btn btn-secondary px-5">
                                Kembali
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>