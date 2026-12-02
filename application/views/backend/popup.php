<style>
    .label-active {
        color: white;
        background-color: green;
        padding: 5px;
        border-radius: 3px;
    }

    .label-inactive {
        color: white;
        background-color: gray;
        padding: 5px;
        border-radius: 3px;
    }
</style>

<div class="row">
    <div class="col-12 text-right mb-2">
        <button type="button" id="btn-tambah" class="btn btn-xs btn-primary pull-right"><i class="fa fa-plus"></i> Tambah Pop-Up</button>
    </div>
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dt-menu-popup" class="display" width="100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Judul Pop-Up</th>
                                <th>Deskripsi PopUp</th>
                                <th>Gambar PopUp</th>
                                <th>Tanggal Dibuat</th>
                                <th>Status</th>
                                <th>Aktif</th>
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

<div class="modal fade" id="modal-form">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 65vh; overflow-y: auto;">
                <form id="form">
                    <div class="form-group">
                        <label for="judul_popup">Judul Pop-Up</label>
                        <input type="hidden" name="id_popup" id="id_popup">
                        <input type="text" name="judul_popup" class="form-control" id="judul_popup" placeholder="Judul popup">
                        <span class="judul_popup_error text-danger"></span>
                    </div>
                    <div class="form-group">
                        <label for="deksripsi_popup">Deskripsi Pop-Up</label>
                        <textarea name="deskripsi_popup" class="form-control" id="deskripsi_popup" placeholder="Deskripsi popup"></textarea>
                        <span class="deksripsi_popup_error text-danger"></span>
                    </div>
                    <div class="form-group">
                        <label for="gambar_popup">Gambar Pop-Up</label>
                        <div id="show_gambar_popup" class="text-center">

                        </div>
                        <input type="file" name="gambar_popup" class="form-control" id="gambar_popup" placeholder="File slider">
                        <span class="gambar_popup_error text-danger"></span>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-submit">Submit</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function() {
    loadData();

    $('#dt-menu-popup tbody').on('click', '.status-radio', function() {
        var id = $(this).data('id');
        updateStatus(id);
    });

});

function loadData() {
    dt = $('#dt-menu-popup').DataTable({
        "processing": true,
        "serverSide": true,
        "destroy": true,
        "ajax": {
            "url": base_url + "backend/PopUp/getDataPopUp",
            "type": "POST",
        },
        "columnDefs": [{
                targets: [0, 5, 6, 7],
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

function updateStatus(id) {
    $.ajax({
        url: base_url + 'backend/PopUp/updateStatus',
        type: 'POST',
        data: {id_popup: id},
        success: function(response) {
            dt.ajax.reload();
        }
    });
}

    $('#btn-tambah').click(function() {
        aksi = 'tambah';
        $('#form')[0].reset()
        $('#modal-form').modal('show')
        $('.modal-title').text('Tambah Pop-Up')
        $('.text-danger').empty()
        $('.is-invalid').removeClass('is-invalid')
        $('.is-valid').removeClass('is-valid')
    })


    function ButtonEdit(id) {
        aksi = 'ubah'
        // $('#form')[0].reset()

        $('.text-danger').empty()
        $('.is-invalid').removeClass('is-invalid')
        $('.is-valid').removeClass('is-valid')
        $('#modal-form').modal('show')
        $('.modal-title').text('Ubah Pop-Up')
        $.ajax({
            url: base_url + 'backend/PopUp/getDataById/' + id,
            dataType: 'json',
            success: function(response) {
                var data = response.data;
                $('#id_popup').val(data.id_popup)
                $('#judul_popup').val(data.judul_popup)
                $('#deskripsi_popup').text(data.deskripsi_popup)
                $('#show_gambar_popup').html(`
					              <img src="${base_url}uploads/popup/${data.gambar_popup}" width="25%" height="25%"/>`)

            }
        })
    }


    $('.btn-submit').click(function() {
        var formData = new FormData($('#form')[0]);
        $.ajax({
            url: base_url + 'backend/PopUp/' + aksi + 'popup',
            dataType: 'json',
            type: 'POST',
            contentType: false,
            processData: false,
            data: formData,
            success: (response) => {

                if (response.status) {
                    sukses(response.alert);
                    $('#modal-form').modal('hide')
                    dt.ajax.reload()
                } else {
                    var error = response.error
                    $.each(error, function(key, value) {

                        $('.' + key + '_error').html(value.length > 0 ? `<i class="fa fa-exclamation"> ${value}</i>` : value)
                        $('#' + key).removeClass('is-invalid').addClass(value.length > 0 ? 'is-invalid' : 'is-valid').find('.text-danger').remove()
                    })
                }
            }
        })
    })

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
                    url: base_url + 'backend/PopUp/delete/' + id,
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