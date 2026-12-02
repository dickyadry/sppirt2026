<div class="row">
    <div class="col-xl-12">
        <div class="d-sm-flex  d-block align-items-center mb-4">
            <div class="mr-auto">
     
            </div>
            <div class="dropdown custom-dropdown mr-3 mb-2">
                
            </div>
            <div class="dashboard_bar mb-1">
                <a href="<?php echo base_url();?>backend/balai">
                    <button type="button" class="btn btn-rounded btn-primary">
                        <span class="btn-icon-left text-primary"><i class="fa fa-arrow-left color-primary"></i></span>Back
                    </button>
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        
        <?php $action = isset($data->id)?base_url().'backend/balai/update/'.encrypt_decrypt('encrypt', $data->id):base_url().'backend/balai/save'; ?>
        <form action="<?php echo $action ;?>" method="POST" onsubmit="return validateForm()">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Balai</h4>
                <div class="dashboard_bar mr-2">
                    <button type="submit" class="btn btn-rounded btn-success">
                        <span class="btn-icon-left text-success"><i class="fa fa-check color-success"></i></span>Save
                    </button>
                </div>
            </div>
            <div class="card-body" id="body-kontak">
                <div class="basic-form">
         
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nama Balai</label>
                            <input type="text" class="form-control" name="name" value="<?php echo isset($data->name)?$data->name:''; ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Provinsi</label>
                            <select name="id_prov" class="form-control" id="id_prov" onchange="selectProvinsi()">
                                <option value="">Pilih ...</option>
                                <?php foreach ($provinsi as $key => $value) { ?>
                                    <option value="<?php echo $value->id_prov; ?>" <?php if(isset($data->id_prov) && $data->id_prov==$value->id_prov){ ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <table class="table table-responsive-md">
                                <tr>
                                    <th><input type="checkbox" id="checkAll"></th>
                                    <th><label>Kabupaten/Kota</label></th>
                                </tr>
                                <tbody id="detail_balai">
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<script type="text/javascript">

    $('#checkAll').click(function () {    
         $('input:checkbox').prop('checked', this.checked);    
     });

    function validateForm(){

        var name =  document.getElementsByName("name")[0].value;
        var id_prov =  document.getElementsByName("id_prov")[0].value;

        if(name=="" || name==" " || id_prov=="" || id_prov==" "){
            Swal({
            type: 'error',
            title: 'Oops...',
            text: "Form tidak boleh kosong",
            });
            return false;
        }
        return true;

    }
    
    function selectProvinsi(){

        var id_prov = $('#id_prov').val();
        var balai_detail = <?php echo $balai_detail; ?>;

        $('#detail_balai').html('');

        if(id_prov!=""){

            $.ajax({
                type: "POST",
                url: "<?php echo base_url();?>load-kab-kota-balai",
                data: JSON.stringify({ id_provinsi:id_prov}),
                contentType: "application/json; charset=utf-8",
                dataType: 'json',
                success: function(res) {

                    res.data.length;

                    var html = '';
                    for (var i = 0; i < res.data.length; i++) {
                        res.data[i].id_kota;
                        res.data[i].nama_kota;

                        var selected = ''
                        if (balai_detail.includes(res.data[i].id_kota)) {
                           selected = 'checked'
                        }

                        html += `<tr>
                            <td width="3%"> <input type="checkbox" name="id_kota[]" value="`+res.data[i].id_kota+`" `+selected+`> </td>
                            <td>`+res.data[i].nama_kota+`</td>
                        </tr>`;

                    }

                    $('#detail_balai').html(html)
                }

            })

        }
        

    }

    setTimeout(function() {
        selectProvinsi();
    }, 100);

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