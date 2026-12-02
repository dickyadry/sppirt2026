<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <ol>
          <li><a href="index.html">Home</a></li>
          <li>Cek SPPIRT</li>
        </ol>
        <h2>Cek SPPIRT</h2>

      </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Team Section ======= -->
    <section id="team" class="contact">
      <div class="container mb-4">
        <form class="form" action="<?php echo base_url('cek-sppirt') ?>">

          <input type="hidden" id="csrf_token" name="<?=$this->security->get_csrf_token_name();?>" value="<?php echo $this->security->get_csrf_hash();?>" />
          
          <div class="row">
            <div class="form-group col-xl-3 col-sm-12">
              <label for="key" class="form-label">Cari Berdasarkan</label>
              <select name="key" class="form-control" required>
                <option value="no_sppirt" <?php echo $this->input->get("key") == "no_sppirt" ? "selected" : "" ?>>No. SPPIRT</option>
                <!-- <option value="nomor_izin" <?php echo $this->input->get("key") == "nomor_izin" ? "selected" : "" ?>>No. Izin</option> -->
                <option value="nib" <?php echo $this->input->get("key") == "nib" ? "selected" : "" ?>>NIB</option>
                <option value="nama_usaha" <?php echo $this->input->get("key") == "nama_usaha" ? "selected" : "" ?>>Nama Usaha</option>
                <option value="nama_produk_pangan" <?php echo $this->input->get("key") == "nama_produk_pangan" ? "selected" : "" ?>>Nama Produk</option>
                <!-- <option value="nama_pelaku_usaha" <?php echo $this->input->get("key") == "nama_pelaku_usaha" ? "selected" : "" ?>>Nama Pelaku Usaha</option> -->
              </select>
            </div>
            <div class="form-group col">
              <label for="q" class="form-label">Kata Kunci</label>
              <input type="text" name="q" class="form-control" placeholder="Masukan kata kunci pencarian..." value="<?php echo isset($_GET['q'])?htmlspecialchars(stripslashes($_GET['q'])):''; ?>" required>
            </div>
            <div class="form-group col-12">
              <?php echo $widget;?>
              <?php echo $script;?>
            </div>
            <div class="form-group col-12">
                <button type="submit" class="btn btn-primary px-4">Cari</button>
            </div>
          </div>
        </form>
      </div>
      <div id="load-cek-sppirt">
        <?php echo isset($search_list) ? $search_list : "" ?>
      </div>
    </section><!-- End Team Section -->
    <div class="modal fade" tabindex="-1" data-modal>
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Detail Produk</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" data-modal-body></div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
  </main><!-- End #main -->

  <script>
    function getSPPIRTDetail(id) {
      $.ajax({
        url: "<?php echo base_url("cek-sppirt/") ?>" + id,
        type: "GET",
        success: function(response) {
          $("[data-modal-body]").html(response);
          $("[data-modal]").modal("show");
        },
        error: function(error) {
          console.error(error)
        }
      });
    }

    $(document).ready(function() {
      
    })
  </script>