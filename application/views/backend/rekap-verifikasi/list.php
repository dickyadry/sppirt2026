<div class="row">    
    <?php if($this->userData['id_role']!=2){ ?>
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                    <div class="form-group col-md-4">

                    <button type="submit" class="btn btn-success" style="margin-top: 29px;float:left" name="export" value="true"> <i class="fa fa-file-excel-o"></i> Export Excel</button>
                  </div>
                  <div class="form-group col-md-2">
                    <label>Dari Tanggal</label>
                    <input type="date" name="date_start" id="date_start" class="form-control" value="<?php echo (isset($_GET['date_start'])) ? $_GET['date_start'] :"" ?>">
                </div>
                  <div class="form-group col-md-2">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="date_end" id="date_end" class="form-control" value="<?php echo (isset($_GET['date_end'])) ? $_GET['date_end'] :"" ?>">
                </div>
                <div class="form-group col-md-2">

                    <?php
                        $readonlyprov = '';
                        $readonly = '';
                        $prov = isset($_GET['id_prov'])?$_GET['id_prov']:'';
                        $kota = isset($_GET['id_kota'])?$_GET['id_kota']:'';

                        if (($this->userData['id_role'] == '3') || ($this->userData['id_role'] == '4')) {
                            $readonlyprov = 'disabled';
                            $readonly = 'disabled';
                            $prov = $this->userData['id_prov'];
                            $kota = $this->userData['id_kota'];
                        }else if ($this->userData['id_role'] == '5') {
                            $readonlyprov = 'disabled';
                            $prov = $this->userData['id_prov'];
                        }
                    ?>

                    <label>Provinsi</label>
                    <select name="id_prov" class="form-control" id="id_provinsi" <?php echo $readonlyprov; ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($provinsi as $key => $value) { ?>
                            <option value="<?php echo $value->id_prov; ?>" <?php if ($prov == $value->id_prov) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
            </div>
        </form>
    </div>
    <?php } ?>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Rekap Verifikasi</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Provinsi</th>
                                <th>Nama Kota</th>
                                <th>Jumlah Pelaku Usaha</th>
                                <th>Jumlah SPPIRT Terbit</th>
                                <th>Produk Diverifikasi</th>
                                <th>Label Diverifikasi</th>
                                <th>PKP Diverifikasi</th>
                                <th>Sarana Diverifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $value["nama_prov"]; ?></td>
                                <td><?php echo $value["nama_kota"]; ?></td>
                                <td><?php echo $value["jumlah_pelaku_usaha"]; ?></td>
                                <td><?php echo $value["jumlah_sppirt_terbit"]; ?></td>
                                <td><?php echo $value["produk_diverifikasi"]; ?></td>
                                <td><?php echo $value["label_diverifikasi"]; ?></td>
                                <td><?php echo $value["pkp_diverifikasi"]; ?></td>
                                <td><?php echo $value["sarana_diverifikasi"]; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="btn-group mt-2 text-right">
                                    Showing <?php echo ($start+1); ?> to <?php echo $start + count($datas); ?> of <?php echo $total_data; ?> entries
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <style type="text/css">
                                    .pagination{
                                        justify-content: flex-end !important;
                                    }
                                </style>
                                <?php if($pagination!=""){ ?>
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

<script type="text/javascript" >

</script>

<style type="text/css">
    .swal2-select{
        display: none !important;
    }
</style>

<?php if($this->session->flashdata('error')){ ?>
<script language='JavaScript'>
    swal({
      type: 'error',
      title: 'Oops...',
      text: "<?php echo $this->session->flashdata('error'); ?>",
    });
</script>
<?php }else if($this->session->flashdata('success')){ ?>
<script language='JavaScript'>
    swal({
      type: 'success',
      title: 'Success',
      text: "<?php echo $this->session->flashdata('success'); ?>",
    });
</script>
<?php } ?>