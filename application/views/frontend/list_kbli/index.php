<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <ol>
          <li><a href="index.html">Home</a></li>
          <li>KBLI</li>
        </ol>
        <h2>Klasifikasi Baku Lapangan Usaha Indonesia</h2>

      </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Team Section ======= -->
    <section id="team" class="contact">
      <div class="container mb-4">
        <form class="form" action="<?php echo base_url('kbli') ?>">
          <div class="row">
            <div class="form-group col">
              <label for="q" class="form-label">Kata Kunci</label>
              <div class="d-flex" style="gap: 0.5rem;">
                <input type="text" name="q" class="form-control" placeholder="Masukan kata kunci pencarian..." value="<?php echo $this->input->get("q") ?>">
                <button type="submit" class="btn btn-primary px-4">Cari</button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div id="load-list-kbli">
        <?php echo isset($search_list) ? $search_list : "" ?>
      </div>
    </section>
  </main><!-- End #main -->