<div class="row"> 
     
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-4">
                    <label>Penyelenggara</label>
                    <select name="id_penyelenggara_pkp" class="form-control" id="id_penyelenggara_pkp" <?php if($id_role==10){?> disabled <?php } ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($penyelenggara_pkp as $key => $value) { ?>
                            <option value="<?php echo $value->id; ?>" <?php if ($id_penyelenggara_pkp == $value->id) { ?> selected <?php } ?>><?php echo $value->nama_penyelenggara; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
                <div class="form-group col-md-4">
                    <label>&nbsp;</label>
                </div>
           
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <a href="<?php echo base_url(); ?>backend/pengajar-pkp/add">
                        <button type="button" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-plus" style="margin-right: 6px;"></i> Add pengajar</button>
                    </a>
                </div>

            </div>
        </form>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Tenaga Pengajar</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Penyelenggara</th>
                                <th>Nama</th>
                                <th>Pendidikan</th>
                                <th>Link Ijazah</th>
                                <th>Link Sertifikat</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $value->nama_penyelenggara; ?></td>
                                <td><?php echo $value->nama_pengajar; ?></td>
                                <td><?php echo $value->pendidikan_pengajar; ?></td>
                                <td>
                                    <div style="width:160px"></div>
                                    <?php if(!empty($value->link_ijazah)){ ?>
                                    <a href="<?php echo $value->link_ijazah; ?>" target="_blank">
                                        <button type="button" class="btn btn-rounded btn-success">
                                            <span class="btn-icon-left text-success"><i class="fa fa-eye"></i>
                                            </span>Kunjungi
                                        </button>
                                    </a>
                                    <?php } ?>
                                </td>
                                <td>
                                    <div style="width:160px"></div>
                                    <?php if(!empty($value->link_sertifikat)){ ?>
                                    <a href="<?php echo $value->link_sertifikat; ?>" target="_blank">
                                        <button type="button" class="btn btn-rounded btn-success">
                                            <span class="btn-icon-left text-success"><i class="fa fa-eye"></i>
                                            </span>Kunjungi
                                        </button>
                                    </a>
                                    <?php } ?>
                                </td>
                                <td><?php echo $value->created_at; ?></td>
                                <td>

                                    <a href="<?php echo base_url(); ?>backend/pengajar-pkp/edit/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" class="btn btn-primary shadow btn sharp"><i class="fa fa-pencil"></i></a>

                                    <a href="javascript:void(0)" class="btn btn-danger shadow btn sharp" onclick='deleteData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")'><i class="fa fa-trash"></i></a>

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
            window.location.href = "<?php echo base_url('backend/pengajar-pkp/delete/'); ?>"+id;
        }
    })
}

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