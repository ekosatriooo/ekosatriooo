<!-- ./col -->
<div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-indigo">
              <div class="inner">
                <h3><?= $jmlrumah ?></h3>

                <p>Penerima Bantuan</p>
              </div>
              <div class="icon">
                <i class="fas fa-users"></i>
              </div>
              <a href="<?= base_url('Rumah')?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
<!-- Small boxes (Stat box) -->
          <div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $jmlwilayah ?></h3>

                  <p>Wilayah</p>
                </div>
                <div class="icon">
                  <i class="fas fa-map-location-dot"></i>
                </div>
                <a href="<?= base_url('Wilayah') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

<?php
$db = \Config\Database::connect();
foreach ($keterangan as $key => $value) {
    $jml = $db->table('tbl_rumah')->where('id_keterangan', $value['id_keterangan'])->countAllResults();
    ?>
    <!-- ./col -->
<div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box <?php if ($value['id_keterangan'] == 1) {
                                        echo 'bg-success';
                                    } else {
                                        echo 'bg-danger';
                                    } ?>">
              <div class="inner">
                <h3><?= $jml ?></h3>

                <p><?= $value['keterangan'] ?></p>
              </div>
              <div class="icon">
                <?php if ($value['id_keterangan'] == 1): ?>
                    <i class="fas fa-house-circle-check"></i>
                <?php else: ?>
                    <i class="fas fa-house-circle-xmark"></i>
                <?php endif; ?>
            </div>
              <a href="<?= base_url('Rumah/Keterangan/' . $value['id_keterangan']) ?>" class="small-box-footer">
    More info <i class="fas fa-arrow-circle-right"></i>
</a>
            </div>
          </div>
<?php } ?>