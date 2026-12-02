<div class="row">    

    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                
                <div class="form-group col-md-2">

                    <label>Search</label>
                    <input type="text" class="form-control" name="q" value="<?php echo isset($_GET['q'])?$_GET['q']:''; ?>">

                </div>
                <div class="form-group col-md-2">
                    <?php
                        $readonlyprov = '';
                        $readonly = '';
                        $prov = isset($_GET['id_prov'])?$_GET['id_prov']:'';
                        $kota = isset($_GET['id_kota'])?$_GET['id_kota']:'';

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
                            <option value="<?php echo $value->id_prov; ?>" <?php if ($prov == $value->id_prov) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>Kab/Kota</label>
                    <select name="id_kota" class="form-control" id="id_kab_kota" <?php echo $readonly; ?>>
                        <option value="">Pilih ...</option> 
                        <?php if (isset($kota)){ ?> <option value="<?php echo  $kota; ?>" selected><?php echo  $kota; ?></option> <?php } ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <?php
                        $readonlyrole = '';
                        $id_role = isset($_GET['id_role'])?$_GET['id_role']:'';

                        if ($this->userlog['id_role'] == '1') {
                            $readonlyrole = '';
                        }else{
                            $readonlyrole = 'disabled';
                            $id_role = $this->userlog['id_role'];
                        }
                    ?>
                    <label>Role</label>
                    <select name="id_role" class="form-control" id="id_role" <?php echo $readonlyrole; ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($role as $key => $value) { ?>
                            <option value="<?php echo $value->id_role; ?>" <?php if ($id_role == $value->id_role) { ?> selected <?php } ?>><?php echo $value->role; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>Status</label>
                    <select name="status" class="form-control" id="status">
                        <option value="">Pilih ...</option> 
                        <?php $status_arr = array('Active','Inactive');
                            foreach ($status_arr as $key => $value) { ?>
                            <option value="<?php echo $value; ?>" <?php if ($status == $value) { ?> selected <?php } ?>><?php echo $value; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group col-md-1">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> Search</button>
                </div>
                <div class="form-group col-md-1">
                    <label>&nbsp;</label>
                    <!-- <a href="<?php echo base_url(); ?>user/add">
                        <button type="button" class="btn btn-block btn-success" name="search" value="true">  Add</button>
                    </a> -->
                </div>

            </div>
        </form>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List User</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Role</th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Email/Phone</th>
                                <th>Jenis Usaha</th>
                                <th>Created At</th>
                                <th>Last Login</th>
                                <th>Status</th>
                                <th width="10%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td><span class="text-black font-w500"><?php echo $no++; ?></span></td>
                                <td><span class="text-black font-w500"><?php echo $value->role; ?></span></td>
                                <td><span class="text-black font-w500"><?php echo $value->username; ?></span></td>
                                <td><span class="text-black font-w500"><?php echo $value->nama; ?></span></td>
                                <td><span class="text-black"><a href="https://wa.me/62<?php echo $value->no_telp; ?>" target="_blank"><?php echo $value->no_telp; ?></a><br><?php echo $value->email; ?></span></td>
                                <td><span class="text-black">
                                <?php
                                    $pelaku_usaha = $this->db->from("tb_pelaku_usaha")->where("nib", $value->nib)->get()->row();
                                    if (!$pelaku_usaha) echo "-";
                                    else {
                                        $jenis_usaha = $pelaku_usaha->jenis_perseroan;
                                        if($jenis_usaha == 01){
                                            $usaha = "PT";
                                        }
                                        else if($jenis_usaha == 02){
                                            $usaha = "CV";
                                        }
                                        else if($jenis_usaha == 26){
                                            $usaha = "PT Perorangan";
                                        }
                                        else if($jenis_usaha == 17){
                                            $usaha = "Usaha Perorangan";
                                        }else{
                                            $usaha = "";
                                        }

                                        //echo $pelaku_usaha->jenis_perseroan;
                                        echo $usaha;
                                    }
                                ?>
                                </span></td>
                                <td><span class="text-black text-nowrap"><?php echo date('d M Y H:i',strtotime($value->created_at)); ?></span></td>
                                <td><span class="text-black text-nowrap"><?php echo ($value->last_login!=null)?date('d M Y H:i',strtotime($value->last_login)):''; ?></span></td>
                                <td><div class="d-flex align-items-center">
                                    <?php if($value->is_active=='1'){ ?>
                                        <i class="fa fa-circle text-success mr-1"></i> Active</div></td>
                                    <?php }else if($value->is_active=='0'){ ?>
                                        <i class="fa fa-circle text-danger mr-1"></i> Inactive</div></td>
                                    <?php } ?>
                                <td>
                                    <div class="d-flex">
                                        <a href="<?php echo base_url(); ?>user/toggle-status/<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>" class="btn <?php echo $value->is_active == '1' ? 'btn-danger' : 'btn-success' ?> shadow btn-xs sharp mr-1" data-bs-toggle="tooltip" title="Status User"><i class="fa fa-power-off"></i></a>

                                        <?php if ($value->is_verif_sent == 0): ?>
                                            <a href="#!" class="btn btn-warning shadow btn-xs sharp mr-1" onclick="resendVerifEmail('<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>')" data-btn="<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>" data-bs-toggle="tooltip" title="Verifikasi Email"><i class="fa fa-envelope"></i></a>
                                        <?php endif; ?>
                                        <a href="<?php echo base_url(); ?>user/load-jenis-perseroan/<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>" class="btn btn-primary shadow btn-xs sharp mr-1" data-bs-toggle="tooltip" title="Load Jenis Perseroan"><i class="fa fa-refresh"></i></a>
                                        
                                        <a href="<?php echo base_url(); ?>user/ubah-password/<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>" class="btn btn-dark shadow btn-xs sharp mr-1" data-bs-toggle="tooltip" title="Ubah Password"><i class="fa fa-unlock"></i></a>

                                        <a href="<?php echo base_url(); ?>user/view/<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>" class="btn btn-warning shadow btn-xs sharp mr-1" data-bs-toggle="tooltip" title="Lihat detail user"><i class="fa fa-eye"></i></a>

                                        <!-- <a href="<?php echo base_url(); ?>user/edit/<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>" class="btn btn-primary shadow btn-xs sharp mr-1" data-bs-toggle="tooltip" title="Edit Data"><i class="fa fa-pencil"></i></a> -->
                                        <!-- <a href="javascript:void(0)" class="btn btn-danger shadow btn-xs sharp" onclick='deleteData("<?php echo encrypt_decrypt('encrypt', $value->id_user); ?>")' data-bs-toggle="tooltip" title="Hapus Data"><i class="fa fa-trash"></i></a> -->
                                    </div>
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
            window.location.href = "<?php echo base_url('user/delete/'); ?>"+id;
        }
    })
}

function resendVerifEmail(userId) {
    $.ajax({
        url: "<?php echo base_url(); ?>user/resend-verif/" + userId,
        type: "GET",
        dataType: 'json',
        beforeSend: function() {
            swal({
                title: 'Harap tunggu',
                text: 'Mengirim email verifikasi',
                timerProgressBar: true,
                showConfirmButton: false,
                onOpen: () => {
                    Swal.showLoading();
                }
            })
        },
        success: function(response) {
            if (response.success) {
                $(`[data-btn='${userId}']`).remove();
                swal({
                    type: 'success',
                    title: 'Success',
                    text: response.message,
                })
            } else {
                swal({
                    type: 'error',
                    title: 'Oops...',
                    text: response.message,
                })
            }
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