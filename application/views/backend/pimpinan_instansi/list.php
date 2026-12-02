<div class="row">    
    <?php if($this->userlog['id_role']==1){ ?>
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                
                <div class="form-group col-md-4">

                    <label>Cari</label>
                    <input type="text" class="form-control" name="q" value="<?php echo $q; ?>">

                </div>
                <?php if($this->userlog['id_role']==1){ ?>
                <div class="form-group col-md-2">
                    <?php
                        $readonlyprov = '';
                        $readonly = '';

                        if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
                            $readonlyprov = 'disabled';
                            $readonly = 'disabled';
                            $prov = $this->userlog['id_prov'];
                            $kota = $this->userlog['id_kota'];
                        }else if ($this->userlog['id_role'] == '5') {
                            $readonlyprov = 'disabled';
                            $prov = $this->userlog['id_prov'];
                        }
                    ?>
                    <label>Provinsi</label>
                    <select name="id_prov" class="form-control" id="id_provinsi" onchange="selectProvinsi()" <?php echo $readonlyprov; ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($provinsi as $key => $value) { ?>
                            <option value="<?php echo $value->id_prov; ?>" <?php if ($id_prov == $value->id_prov || (($this->userlog['id_role'] == '3' || $this->userlog['id_role'] == '5'  || $this->userlog['id_role'] == '9') && ($this->userlog['id_prov']==$value->id_prov))) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>Kab/Kota</label>
                    <select name="id_kota" class="form-control" id="id_kab_kota" <?php echo $readonly; ?>>
                        <option value="">Pilih ...</option> 
                        <?php if (isset($id_kota)){ ?> <option value="<?php echo  $id_kota; ?>" selected><?php echo  isset($kota)?$kota:''; ?></option> <?php } ?>
                    </select>
                </div>

                <?php }else{ ?>

                <div class="form-group col-md-4"></div>

                <?php } ?>
                <div class="form-group col-md-2"></div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
            
                <!-- <div class="form-group col-md-2"> -->
                 <!--    <label>&nbsp;</label>
                    <a href="<?php echo base_url(); ?>backend/pimpinan-instansi/add">
                        <button type="button" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-plus" style="margin-right: 6px;"></i> Add Data</button>
                    </a> -->
                <!-- </div> -->

            </div>
        </form>
    </div>
    <?php } ?>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Pimpinan Instansi</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered verticle-middle table-responsive-sm">
                        <thead>
                            <tr>
                                <th style="text-align:center;" rowspan="2">No</th>
                                <th style="text-align:center;" rowspan="2">User</th>
                                <th style="text-align:center;" rowspan="2">Wilayah</th>
                                <th style="text-align:center;" colspan="4">Pimpinan</th>
                                <th style="text-align:center;" rowspan="2" width="5%"></th>
                            </tr>
                            <tr>
                                <th style="text-align:center;">Nama</th>
                                <th style="text-align:center;">NIP</th>
                                <th style="text-align:center;">NIK</th>
                                <th style="text-align:center;">Jabatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $value->nama; ?></td>
                                <td>
                                    <?php if(!empty($value->nama_balai)){ ?> Balai:  <b><?php echo $value->nama_balai; ?></b><br> <?php } ?>
                                    <?php if(!empty($value->nama_prov)){ ?> Provinsi: <b><?php echo $value->nama_prov; ?></b><br>  <?php } ?>
                                    <?php if(!empty($value->nama_kota)){ ?> Kab/Kota: <b><?php echo $value->nama_kota; ?></b>  <?php } ?>
                                </td>
                                <td><?php echo $value->nama_pimpinan; ?></td>
                                <td><?php echo $value->nip; ?></td>
                                <td><?php echo $value->nik; ?></td>
                                <td><?php echo $value->jabatan; ?></td>
                                <td style="text-align:center ;">

                                    <a href="<?php echo base_url(); ?>backend/pimpinan-instansi/edit/<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>" class="btn btn-primary shadow btn sharp mr-1"><i class="fa fa-pencil"></i></a>

                                </td>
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
function deleteData(id) {
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan menghapus data ini?",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.value) {
            window.location.href = "<?php echo base_url('backend/pimpinan-instansi/delete/'); ?>"+id;
        }
    })
}

function selectProvinsi() {

    var id_provinsi = $('#id_provinsi').val();
    var id_kab_kota = $('#id_kab_kota').val();

    $.ajax({
        type: "POST",
        url: "<?php echo base_url(); ?>load-kab-kota",
        data: JSON.stringify({
            id_provinsi: id_provinsi,
            id_kab_kota: id_kab_kota
        }),
        contentType: "application/json; charset=utf-8",
        dataType: 'json',
        success: function(res) {
            $('#id_kab_kota').html(res.data)
        }

    })

}
selectProvinsi();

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