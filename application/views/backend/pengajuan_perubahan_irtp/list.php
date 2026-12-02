<div class="row">    
    <?php if ($is_pelaku_usaha): ?>
        <div class="col-12 text-right mb-2">
            <a href="<?php echo base_url('backend/pengajuan-perubahan-irtp/buat-pengajuan') ?>" class="btn btn-xs btn-primary pull-right text-white"><i class="fa fa-plus"></i> Buat Pengajuan</a>
        </div>
    <?php endif; ?>
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dt-pengajuan-perubahan-irtp" class="display" width="100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. SPPIRT</th>
                                <th>NIB</th>
                                <th>Nama Pelaku Usaha</th>
                                <th>Permohonan Perubahan</th>
                                <th>Status</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Tanggal Approved</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" >
$(document).ready(function() {
    loadData()
})

function loadData() {
    dt = $('#dt-pengajuan-perubahan-irtp').DataTable({
        // "processing": true,
        // "serverSide": true,

        "processing": true,
        "serverSide": true,
        "destroy": true,
        "ajax": {
            "url": base_url + "backend/pengajuan-perubahan-irtp/getDataPengajuanPerubahanIrtp",
            "type": "POST",
        },
        "columnDefs": [{
                targets: [-1, 0],
                orderable: false
            },
            {
                targets: [-1, 0],
                class: 'text-nowrap text-center'
            }
        ],
        "order": [],
    });
}

function ButtonDelete(id) {
    swal({
        title: "Yakin ingin menghapus data?",
        text: "Data yang sudah dihapus tidak bisa dikembalikan!!",
        type: "warning",
        showCancelButton: !0,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Ya, Hapus!!",
        closeOnConfirm: !1
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: base_url + 'backend/pengajuan-perubahan-irtp/delete/' + id,
                type: 'post',
                dataType: 'json',
                success: (response) => {
                    sukses(response.alert);
                    dt.ajax.reload()
                }
            })
        }
    })
}
</script>