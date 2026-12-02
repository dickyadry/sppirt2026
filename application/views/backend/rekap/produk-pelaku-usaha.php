<!-- <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                
            </div>
        </div>
    </div>
</div> -->
<div style="text-align: right; margin-bottom: 10px;">
    <button class="btn btn-success" onclick="history.back()">Kembali</button>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dt-menu-jenis_kemasan" class="display table table-striped" width="100%">
                        <thead>
                            <tr> 
                                <th>No.</th>
                                <th>Nomor SPPIRT</th>
                                <th>Nama Produk Pangan</th>
                                <th>NIB</th>
                                <th>Nama Pelaku Usaha</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Detail</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1; foreach ($datas as $key => $value) : ?>
                          <tr>
                            <td><?= $no++ ?></td>
                            <td><?php echo $value->no_sppirt; ?></td>
                            <td><?php echo $value->nama_produk_pangan; ?></td>
                            <td><?php echo $value->nib; ?></td>
                            <td><?php echo $value->nama_pelaku_usaha; ?></td>
                            <td><?= date('d-m-Y', strtotime($value->created_at)) ?></td>
                            <td><a href="<?php echo base_url('backend/irtp/detail/') . encrypt_decrypt('encrypt', $value->id_pengajuan); ?>" title="Lihat detail data SPPIRT" class="btn btn-info shadow btn-xs sharp mr-1"><i class="fa fa-eye"></i></a></td>
                          </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>