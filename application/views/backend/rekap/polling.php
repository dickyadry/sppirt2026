<style type="text/css">
    table[border="1"] {
    border-collapse:collapse;
    color:#000;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    width: 100%;
    }
    table[border="1"] th, table[border="1"] td {
    vertical-align:middle;
    padding:10px 5px;
    border:1px solid #ebebeb;
    font-size: 13px;
    background: #fff;
    color:#666 !important;
    }
    table[border="1"] th {
    background:#3FBBC0;
    color:#000;
    font-size: 13px;
    text-align: center;
    }
    table[border="0"] {
    border-collapse:collapse;
    color:#000;
    font-family: Arial, Helvetica, sans-serif
    }
    #title_report{text-transform:uppercase; font-size: 30px; font-weight: bold;}
    #address_report{font-size: 20px;}
</style>

<div class="row">    
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-2">
                    <!-- <button type="submit" class="btn btn-success" style="margin-top: 35px;float:left" name="export" value="true"> <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i> Export Excel</button> -->
                </div>
                <div class="form-group col-md-2">
                    <label>Search ...</label>
                    <input type="text" class="form-control" name="q" value="<?php echo $q; ?>">
                </div>
                <div class="form-group col-md-2">

                    <label>Rating</label>
                    <select name="rating" class="form-control" id="rating" >
                        <option value="">Pilih ...</option>
                        <option value="1" <?php if($rating==1){ ?> selected <?php } ?>>Bintang 1</option>
                        <option value="2" <?php if($rating==2){ ?> selected <?php } ?>>Bintang 2</option>
                        <option value="3" <?php if($rating==3){ ?> selected <?php } ?>>Bintang 3</option>
                        <option value="4" <?php if($rating==4){ ?> selected <?php } ?>>Bintang 4</option>
                        <option value="5" <?php if($rating==5){ ?> selected <?php } ?>>Bintang 5</option>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>Dari Tanggal</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="<?php echo (isset($_GET['start_date'])) ? $_GET['start_date'] :"" ?>">
                </div>
                  <div class="form-group col-md-2">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="<?php echo (isset($_GET['end_date'])) ? $_GET['end_date'] :"" ?>">
                </div>
                
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Tampilkan</button>
                </div>
            </div>
        </form>
    </div>
        <!--<a href="<?= base_url('backend/irtp') ?>" title="Buat Pengajuan IRTP" class="btn btn-xs btn-primary pull-right"><i class="fa fa-plus"></i> Buat Pengajuan IRTP</a>-->
    <div class="col-lg-12">
        <div class="card-body">
            <div class="table-responsive">

                <table border="1" width="100%" class="table table-responsive-md">
                    <thead>
                        <tr>
                            <th style="width: 3%;">NO</th>
                            <th>IP</th>
                            <th>RATING</th>
                            <th>EMAIL</th>
                            <th>CATATAN</th>
                            <th>CEATED AT</th>
                        </tr>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($datas as $key => $value) { ?>
                        <tr>
                            <td style="text-align:center;">
                                <?php echo $no; ;?>
                            </td>
                            <td>
                                <?php echo $value->ip; ?>
                            </td>
                            <td>
                                <?php echo $value->polling; ?>
                            </td>
                            <td>
                                <?php echo html_escape($value->email); ?>
                            </td>
                            <td>
                                <?php echo html_escape($value->catatan); ?>
                                <!-- <textarea style="width:100%"><?php echo html_escape($value->catatan); ?></textarea> -->
                            </td>
                            <td>
                                <?php echo $value->created_at; ?>
                            </td>
                        </tr>
                        <?php $no++; } ?>
                    </tbody>
                </table>
                <br>
            </div>
        </div>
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

<script type="text/javascript" >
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