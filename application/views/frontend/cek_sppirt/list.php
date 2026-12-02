<div class="container mb-4">
    <h4>Hasil Pencarian: <span class="font-weight-bold"><?php echo $q ?></span></h4>
    <div style="background-color: yellow;">
        <i><b>DISCLAIMER</b>: Data yang dapat dicek pada aplikasi ini hanya produk SPPIRT yang <b>pendaftarannya sudah melalui OSS RBA</b> (sejak November 2021). Untuk data SPPIRT yang diajukan sebelum adanya OSS RBA tidak dapat ditampilkan pada aplikasi ini.</i>
    </div>
</div>
<div class="container">
    <?php
        $limit = 10;
        $page = $this->input->get("page") ?? 1;
        $offset = $limit * ($page - 1);
    ?>
    <?php foreach ($results as $index => $result): ?>
    <div class="row border-top py-4" style="gap: 1.5rem; cursor: pointer;" onclick="getSPPIRTDetail('<?php echo encrypt_decrypt('encrypt', $result['id_pengajuan']); ?>')">
        <div class="col-1">
            <span class="btn btn-secondary"><?php echo $index+$offset+1 ?></span>
        </div>
        <div class="col-sm-12 col-xl">
            <p class="font-weight-bold mb-1"><?php echo $result['no_sppirt'] ?></p>
            <?php $dt = new DateTime($result['created_at']) ?>
            <small class="d-block text-muted">Tanggal Terbit: <?php echo $dt->format("d F Y") ?></small>
            <small class="d-block text-muted">Masa Berlaku: <?php echo $dt->modify("+5 years")->format("d F Y") ?></small>
            <?php if ($result['status_ptsp_product'] == '1'): ?>
                <span class="badge badge-danger">Produk SPPIRT ini DICABUT Izin Edarnya</span><br>
                <!-- <small><i>Alasan: <?php echo $result['alasan_pembatalan'] ?></i></small> -->
            <?php elseif ($result['status_ptsp_product'] == '0'): ?>
                    <span class="badge badge-danger">SPPIRT sedang dalam proses PENCABUTAN</span>
            <?php endif; ?>
        </div>
        <div class="col-sm-12 col-xl">
            <p class="font-weight-bold mb-1"><?php echo $result['nama_produk_pangan'] ?></p>
            <!-- <small class="d-block text-muted">No. Izin OSS: <?php echo $result['nomor_izin'] ?></small> -->
        </div>
        <div class="col-sm-12 col-xl">
            <p class="font-weight-bold mb-1"><?php echo $result['nama_pelaku_usaha'] ?></p>
            <!-- <small class="d-block text-muted">NIB:  <?php echo $result['nib'] ?></small> -->
            <?php if ($result['status_ptsp_product'] != '1'): ?>
                <?php if ($result['status_verifikasi_product'] == '1' && $result['status_verifikasi_label'] == '1' && $result['status_verifikasi_pkp'] == '1' && $result['status_verifikasi_cara_pembuatan'] == '1'): ?>
                    <span class="badge badge-success">Telah Memenuhi Komitmen</span>
                <?php else: ?>
                    <span class="badge badge-warning">Pelaku Usaha Dalam Proses Pemenuhan Komitmen</span>
                <?php endif; ?>
                <?php if ($result['status_dikembalikan'] == '1'): ?>
                    <span class="badge badge-danger">AKUN PELAKU USAHA DIBEKUKAN</span><br>
                    <!-- <small><i>Alasan Pembekuan Akun: <?php echo $result['alasan_pembatalan_cara_pembuatan'] ?></i></small> -->
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if ($total_data < 1): ?>
    <h6 class="text-center">Tidak ditemukan hasil pencarian</h6>
    <?php else: ?>
    <div class="blog blog-pagination mt-4">
        <?php echo $pagination ?>
    </div>
    <?php endif; ?>
</div>