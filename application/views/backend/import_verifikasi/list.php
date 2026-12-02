<div class="row">    
    <div class="col-12 text-left mb-2">
        <form action="<?php echo base_url(); ?>backend/import-verifikasi-product" method="POST" enctype="multipart/form-data">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-2">

                   <a href="<?php echo base_url(); ?>backend/download-template-verifikasi/verifikasi-product" target="_blank">
                        <button type="button" class="btn btn-block btn-warning" style="margin-top: 29px;float:left" name="export" value="true"> <i class="fa fa-download"></i> Download Template</button>
                    </a>

                </div>
                <div class="form-group col-md-8">
                    <label>Import Verifikasi Produk</label>
                    <input type="file" name="file" class="form-control" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i> Import</button>
                </div>
            </div>
        </form>
    </div>

</div>

<div class="row">    
    <div class="col-12 text-left mb-2">
        <form action="<?php echo base_url(); ?>backend/import-verifikasi-label" method="POST" enctype="multipart/form-data">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-2">

                    <a href="<?php echo base_url(); ?>backend/download-template-verifikasi/verifikasi-label" target="_blank">
                        <button type="button" class="btn btn-block btn-warning" style="margin-top: 29px;float:left" name="export" value="true"> <i class="fa fa-download"></i> Download Template</button>
                    </a>

                </div>
                <div class="form-group col-md-8">
                    <label>Import Verifikasi Label</label>
                    <input type="file" name="file" class="form-control" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i> Import</button>
                </div>
            </div>
        </form>
    </div>

</div>

<div class="row">    
    <div class="col-12 text-left mb-2">
         <form action="<?php echo base_url(); ?>backend/import-verifikasi-pkp" method="POST" enctype="multipart/form-data">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-2">
                    <a href="<?php echo base_url(); ?>backend/download-template-verifikasi/verifikasi-pkp" target="_blank">
                        <button type="button" class="btn btn-block btn-warning" style="margin-top: 29px;float:left" name="export" value="true"> <i class="fa fa-download"></i> Download Template</button>
                    </a>
                </div>
                <div class="form-group col-md-8">
                    <label>Import Verifikasi PKP</label>
                    <input type="file" name="file" class="form-control" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i> Import</button>
                </div>
            </div>
        </form>
    </div>

</div>

<div class="row">    
    <div class="col-12 text-left mb-2">
         <form action="<?php echo base_url(); ?>backend/import-verifikasi-cara-pembuatan" method="POST" enctype="multipart/form-data">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-2">
                    <a href="<?php echo base_url(); ?>backend/download-template-verifikasi/verifikasi-cara-pembuatan" target="_blank">
                        <button type="button" class="btn btn-block btn-warning" style="margin-top: 29px;float:left" name="export" value="true"> <i class="fa fa-download"></i> Download Template</button>
                    </a>
                </div>
                <div class="form-group col-md-8">
                    <label>Import Verifikasi Cara Pembuatan</label>
                    <input type="file" name="file" class="form-control" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i> Import</button>
                </div>
            </div>
        </form>
    </div>

</div>

<div class="row">    
    <div class="col-12 text-left mb-2">
         <form action="<?php echo base_url(); ?>backend/import-verifikasi-btp" method="POST" enctype="multipart/form-data">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-2">
                    <a href="<?php echo base_url(); ?>backend/download-template-verifikasi/verifikasi-btp" target="_blank">
                        <button type="button" class="btn btn-block btn-warning" style="margin-top: 29px;float:left" name="export" value="true"> <i class="fa fa-download"></i> Download Template</button>
                    </a>
                </div>
                <div class="form-group col-md-8">
                    <label>Import Verifikasi BTP</label>
                    <input type="file" name="file" class="form-control" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i> Import</button>
                </div>
            </div>
        </form>
    </div>

</div>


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