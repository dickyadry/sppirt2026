<div class="row">    

    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                
            
                <div class="form-group col-md-3">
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
                    <select name="id_prov" class="form-control" id="id_provinsi" onchange="selectProvinsi()" <?php echo $readonlyprov; ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($provinsi as $key => $value) { ?>
                            <option value="<?php echo $value->id_prov; ?>" <?php if ($prov == $value->id_prov) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-3">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control" id="tahun">
                        <option value="">Pilih ...</option>
                        <?php for ($tahun_data=2020; $tahun_data <= date('Y'); $tahun_data++) {  ?>
                            <option value="<?php echo $tahun_data; ?>" <?php if (isset($_GET['tahun']) && $_GET['tahun'] == $tahun_data) { ?> selected <?php } ?>><?php echo $tahun_data; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> Search</button>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <a href="<?php echo base_url(); ?>backend/statistik/export-excel?id_prov=<?php echo $id_prov; ?>&tahun=<?php echo $tahun; ?>" target="_blank"><button type="button" class="btn btn-block btn-success" name="search" value="true"> Expor Excel</button></a>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-block btn-info" id="downloadPdf" name="search" value="true"> Export PDF</button>
                </div>

            </div>
        </form>
    </div>

    <div class="col-lg-12" id="reportArea">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Statistik Total Penerbitan SPPIRT</h4>
            </div>
            <div class="card-body text-center">
                <canvas id="barChart_3" style="display: block; box-sizing: border-box; height: 281px; width: 563.5px;" width="1127" height="562"></canvas>

                <h4>Data rekapitulasi grafik ini diupdate pada hari <?php echo tanggal_indo(date("Y-m-d"),true); ?> Pukul 00:01 WIB</h4>
            </div>

            <div class="card-body text-center">
                <table border="1" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Provinsi</th>
                            <?php if(!empty($id_prov)){ ?>
                            <th>Kabupaten/Kota</th>
                            <?php } ?>
                            <th>Total Pirt Terbit</th>
                            <th>Total Usulan Ditolak</th>
                            <th>Total Usulan Ditanggunghkan</th>
                            <th>Total Usulan Dibatalkan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($datas as $key => $value) : ?>
                        <tr>
                            <td style="text-align: center;"><?php echo $no++; ?></td>
                            <td style="text-align: left;"><?php echo $value->provinsi; ?></td>
                            <?php if(!empty($id_prov)){ ?>
                            <td style="text-align: left;"><?php echo $value->kota; ?></td>
                            <?php } ?>
                            <td style="text-align:center;"><?php echo $value->total_pirt_terbit; ?></td>
                            <td style="text-align:center;"><?php echo $value->total_usulan_ditolak; ?></td>
                            <td style="text-align:center;"><?php echo $value->total_usulan_ditangguhkan; ?></td>
                            <td style="text-align:center;"><?php echo $value->total_usulan_dibatalkan; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td style="text-align:left;" colspan="<?php echo (!empty($id_prov))?3:2; ?>"><b>TOTAL</b></td>
                            <td style="text-align:center; font-weight: bold;"><?php echo $total_pirt_terbit_data; ?></td>
                            <td style="text-align:center; font-weight: bold"><?php echo $total_usulan_ditolak_data; ?></td>
                            <td style="text-align:center; font-weight: bold"><?php echo $total_usulan_ditangguhkan_data; ?></td>
                            <td style="text-align:center; font-weight: bold"><?php echo $total_usulan_dibatalkan_data; ?></td>
                        </tr>
                    </tbody>
                </table>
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

<!-- Chart ChartJS plugin files -->
<script src="<?= base_url('assets/backend/public/') ?>vendor/chart-js/chart.bundle.min.js"></script>
<script type="text/javascript">
    
    (function($) {
    /* "use strict" */

    /* function draw() {
        
    } */

 var dzSparkLine = function(){
    let draw = Chart.controllers.line.__super__.draw; //draw shadow
    
    var screenWidth = $(window).width();
    var barChart3 = function(){
        //stalked bar chart
        if(jQuery('#barChart_3').length > 0 ){
            const barChart_3 = document.getElementById("barChart_3").getContext('2d');
            //generate gradient
            const barChart_3gradientStroke = barChart_3.createLinearGradient(50, 100, 50, 50);
            barChart_3gradientStroke.addColorStop(0, "rgba(0, 200, 50, 1)");
            barChart_3gradientStroke.addColorStop(1, "rgba(161, 240, 14, 0.5)");

            const barChart_3gradientStroke2 = barChart_3.createLinearGradient(50, 100, 50, 50);
            barChart_3gradientStroke2.addColorStop(0, "rgba(229, 23, 23, 1)");
            barChart_3gradientStroke2.addColorStop(1, "rgba(221, 45, 45, 1)");

            const barChart_3gradientStroke3 = barChart_3.createLinearGradient(50, 100, 50, 50);
            barChart_3gradientStroke3.addColorStop(0, "rgba(14, 195, 174, 1)");
            barChart_3gradientStroke3.addColorStop(1, "rgba(10, 186, 192, 1)");

             const barChart_4gradientStroke3 = barChart_3.createLinearGradient(50, 100, 50, 50);
            barChart_4gradientStroke3.addColorStop(0, "rgba(233, 154, 16, 1)");
            barChart_4gradientStroke3.addColorStop(1, "rgba(220, 164, 23, 1)");
            
            barChart_3.height = 100;

            let barChartData = {
                defaultFontFamily: 'Poppins',
                labels: <?php echo $lebals; ?>,
                datasets: [{
                    label: 'PIRT Terbit',
                    backgroundColor: barChart_3gradientStroke,
                    hoverBackgroundColor: barChart_3gradientStroke, 
                    data: <?php echo $total_pirt_terbit; ?>
                }, {
                    label: 'Usulan Ditolak',
                    backgroundColor: barChart_3gradientStroke2,
                    hoverBackgroundColor: barChart_3gradientStroke2, 
                    data: <?php echo $total_usulan_ditolak; ?>
                }, {
                    label: 'Usulan Ditangguhkan',
                    backgroundColor: barChart_3gradientStroke3,
                    hoverBackgroundColor: barChart_3gradientStroke3, 
                    data: <?php echo $total_usulan_ditangguhkan; ?>
                }, {
                    label: 'Usulan Dibatalkan',
                    backgroundColor: barChart_4gradientStroke3,
                    hoverBackgroundColor: barChart_4gradientStroke3, 
                    data: <?php echo $total_usulan_dibatalkan; ?>
                }]

            };

            new Chart(barChart_3, {
                type: 'bar',
                data: barChartData,
                options: {
                    legend: {
                        display: false
                    }, 
                    title: {
                        display: false
                    },
                    tooltips: {
                        mode: 'index',
                        intersect: false
                    },
                    responsive: true,
                    scales: {
                        xAxes: [{
                            stacked: true,
                        }],
                        yAxes: [{
                            stacked: true
                        }]
                    }
                }
            });


        }
    }
    

    /* Function ============ */
    return {
        init:function(){
        },
        
        
        load:function(){
            barChart3();    
        },
        
        resize:function(){
            barChart3(); 
        }
    }

}();

jQuery(document).ready(function(){
    dzSparkLine.load();
});
    
jQuery(window).on('load',function(){
    dzSparkLine.load();
});

jQuery(window).on('resize',function(){
    //dzSparkLine.resize();
    setTimeout(function(){ dzSparkLine.resize(); }, 1000);
});
    
})(jQuery);

document.getElementById('downloadPdf').addEventListener('click', async () => {

  const element = document.getElementById('reportArea');
  const canvasImg = await html2canvas(element, { scale: 2 });
  const imgData = canvasImg.toDataURL('image/png');
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF('p', 'mm', 'a4');
  const pageWidth = pdf.internal.pageSize.getWidth();
  const pageHeight = (canvasImg.height * pageWidth) / canvasImg.width;
  pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, pageHeight);
  pdf.save('statistik.pdf');

});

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

<!-- Library html2canvas -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

  <!-- Library jsPDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
