<?php $dt = new DateTime($result['created_at']) ?>
<div class="container">
    <div class="row">
        <div class="col-xl-6 col-sm-12">
            <div class="form-group">
                <label class="mb-1">No. SPPIRT</label>
                <p class="font-weight-bold"><?php echo $result['no_sppirt'] ?></p>
                <?php if ($result['status_ptsp_product'] == '1'): ?>
                    <span class="badge badge-danger">Produk Dibatalkan</span><br>
                    <!-- <small><i>Alasan: <?php echo $result['alasan_pembatalan'] ?></i></small> -->
                <?php endif; ?>
            </div>
            <!-- <div class="form-group">
                <label class="mb-1">No. Izin</label>
                <p class="font-weight-bold"><?php echo $result['nomor_izin'] ?></p>
            </div> -->
            <div class="form-group">
                <label class="mb-1">Nama Produk</label>
                <p class="font-weight-bold"><?php echo $result['nama_produk_pangan'] ?></p>
            </div>
            <div class="form-group">
                <label class="mb-1">Kategori Produk</label>
                <p class="font-weight-bold"><?php echo $result['kategori_jenis_pangan']['nama_kategori_jenis_pangan'] ?></p>
            </div>
            <div class="form-group">
                <label class="mb-1">Jenis Produk</label>
                <p class="font-weight-bold"><?php echo $result['jenis_pangan']['nama_jenis_pangan'] ?></p>
            </div>
            <div class="form-group">
                <label class="mb-1">Kemasan Produk</label>
                <p class="font-weight-bold"><?php echo $result['kemasan']['nama_kemasan'] ?></p>
            </div>
            <div class="form-group">
                <label class="mb-1">Tanggal Terbit</label>
                <p class="font-weight-bold"><?php echo $dt->format("d F Y") ?></p>
            </div>
            <div class="form-group">
                <label class="mb-1">Masa Berlaku</label>
                <p class="font-weight-bold"><?php echo $dt->modify("+5 years")->format("d F Y") ?></p>
            </div>
        </div>
        <div class="col-xl-6 col-sm-12">
            <!-- <div class="form-group">
                <label class="mb-1">NIB</label>
                <p class="font-weight-bold"><?php echo $result['nib'] ?></p>
            </div> -->
            <div class="form-group">
                <label class="mb-1">Nama Pelaku Usaha</label>
                <p class="font-weight-bold"><?php echo $result['nama_pelaku_usaha'] ?></p>
            </div>
            <div class="form-group">
                <label class="mb-1">Provinsi</label>
                <p class="font-weight-bold"><?php echo $result['user']['nama_prov'] ?></p>
            </div>
            <div class="form-group">
                <label class="mb-1">Kabupaten/Kota</label>
                <p class="font-weight-bold"><?php echo $result['user']['nama_kota'] ?></p>
            </div>
            <div class="form-group">
                <?php if ($result['status_ptsp_product'] != '1'): ?>
                    <?php if ($result['status_verifikasi_product'] == '1' && $result['status_verifikasi_label'] == '1' && $result['user']['status_verifikasi_pkp'] == '1' && $result['user']['status_verifikasi_cara_pembuatan'] == '1'): ?>
                        <span class="badge badge-success">Telah Memenuhi Komitmen</span>
                    <?php else: ?>
                        <span class="badge badge-warning">Dalam Proses Pemenuhan Komitmen</span>
                    <?php endif; ?>
                <?php endif;?>
            </div>
            <?php if ($result['user']['status_dikembalikan'] == '1'): ?>
                <div class="form-group">
                    <span class="badge badge-danger">Dalam Pembekuan Akun</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>