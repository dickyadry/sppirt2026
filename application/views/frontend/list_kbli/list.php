<div class="container">
    <?php foreach ($results as $index => $result): ?>
    <div class="accordion mb-2" id="accordionExample<?php echo $index ?>">
        <div class="card">
            <div class="card-header" id="heading<?php echo $index ?>">
                <h5 class="mb-0">
                    <button class="btn" type="button" data-toggle="collapse" data-target="#collapse<?php echo $index ?>" aria-expanded="true" aria-controls="collapse<?php echo $index ?>" style="width: 100%; text-align:left">
                        <div class="row align-items-center" style="gap: 1rem;">
                            <div class="col-md-1 col-12"><span class="btn btn-danger"><?php echo $result["kode"] ?></span></div>
                            <div class="col"><?php echo $result["jenis"] ?></div>
                        </div>
                    </button>
                </h5>
            </div>
            <div id="collapse<?php echo $index ?>" class="collapse" aria-labelledby="heading<?php echo $index ?>" data-parent="#accordionExample<?php echo $index ?>">
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item list-group-item-action mb-2">
                            <?php echo $result["deskripsi"] ?>  
                        </div>
                        <div class="list-group-item list-group-item-action mb-2">
                            <p style="font-weight: bold;">Jenis Pangan</p>
                            <?php echo $result["nama_jenis_pangan"] ?? "-" ?>
                        </div>
                    </div>
                </div>
            </div>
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