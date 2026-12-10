<div class="col-md-12">
            <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title"><?= $judul ?></h3>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
              <?php 
              session();
              $validation = \Config\Services::validation();
              ?>
              <?php echo form_open_multipart('Rumah/UpdateData/'. $rumah['id_rumah']) ?>

                <div class="row">
                    <div class="col-sm-6">
                    <div class="form-group">
                <label>Nama Kepala Keluarga</label>
                <input name="nama" value="<?= $rumah['nama'] ?>" placeholder="Nama Kepala Keluarga" class="form-control">
                <p class="text-danger"><?= $validation->hasError('nama') ? $validation->getError('nama') : '' ?></p>
              </div>
                    </div>

                    <div class="col-sm-4">
                    <div class="form-group">
                <label>NIK</label>
                <input name="nik" value="<?= $rumah['nik'] ?>" placeholder="NIK" class="form-control">
                <p class="text-danger"><?= $validation->hasError('nik') ? $validation->getError('nik') : '' ?></p>
              </div>
                    </div>

                    <div class="col-sm-2">
                    <div class="form-group">
                <label>Keterangan</label>
                <select name="id_keterangan" class="form-control">
                  <option value="">--Pilih Keterangan--</option>
                  <?php foreach ($keterangan as $key => $value) { ?>
                    <option value="<?= $value['id_keterangan'] ?>" <?= $value['id_keterangan'] == $rumah['id_keterangan'] ? 'selected' : '' ?>><?= $value['keterangan'] ?></option>
                  <?php } ?>

                </select>
                <p class="text-danger"><?= $validation->hasError('id_keterangan') ? $validation->getError('id_keterangan') : '' ?></p>
            </div>                        
                    </div>
                </div>

                <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                <label>Mata Pencaharian</label>
                <input name="mata_pencaharian" value="<?= $rumah['mata_pencaharian'] ?>" placeholder="Mata Pencaharian" class="form-control">
                <p class="text-danger"><?= $validation->hasError('mata_pencaharian') ? $validation->getError('mata_pencaharian') : '' ?></p>
              </div>
                    </div>

                <div class="col-sm-2">
                    <div class="form-group">
                <label>Jenis Atap</label>
                <select name="jenis_atap" class="form-control">
                  <option value="<?= $rumah['jenis_atap'] ?>"><?= $rumah['jenis_atap'] ?></option>
                  <option value="Genteng">Genteng</option>
                  <option value="Seng">Seng</option>
                  <option value="Polycarbonate">Polycarbonate</option>
                  <option value="Metal Roof">Metal Roof</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('jenis_atap') ? $validation->getError('jenis_atap') : '' ?></p>
            </div>
                  </div>

                  <div class="col-sm-2">
                    <div class="form-group">
                <label>Jenis Dinding</label>
                <select name="jenis_dinding" class="form-control">
                  <option value="<?= $rumah['jenis_dinding'] ?>"><?= $rumah['jenis_dinding'] ?></option>
                  <option value="Tembok">Tembok</option>
                  <option value="Kayu">Kayu</option>
                  <option value="GRC">GRC</option>
                  <option value="Triplek">Triplek</option>
                  <option value="Bata Ringan">Bata Ringan</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('jenis_dinding') ? $validation->getError('jenis_dinding') : '' ?></p>
            </div>
                  </div>

                  <div class="col-sm-2">
                    <div class="form-group">
                <label>Jenis Lantai</label>
                <select name="jenis_lantai" class="form-control">
                  <option value="<?= $rumah['jenis_lantai'] ?>"><?= $rumah['jenis_lantai'] ?></option>
                  <option value="Tanah">Tanah</option>
                  <option value="Semen">Semen</option>
                  <option value="Ubin">Ubin</option>
                  <option value="Keramik">Keramik</option>
                  <option value="Granit">Granit</option>
                  <option value="Marmer">Marmer</option>
                  <option value="Vinyl">Vinyl</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('jenis_lantai') ? $validation->getError('jenis_lantai') : '' ?></p>
            </div>
                  </div>
                  </div>

                  <div class="row">
                  <div class="col-sm-2">
                    <div class="form-group">
                <label>Ventilasi</label>
                <select name="ventilasi" class="form-control">
                  <option value="<?= $rumah['ventilasi'] ?>"><?= $rumah['ventilasi'] ?></option>
                  <option value="Baik">Baik</option>
                  <option value="Buruk">Buruk</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('ventilasi') ? $validation->getError('ventilasi') : '' ?></p>
            </div>
                  </div>

                  <div class="col-sm-2">
                    <div class="form-group">
                <label>Pencahayaan</label>
                <select name="pencahayaan" class="form-control">
                  <option value="<?= $rumah['pencahayaan'] ?>"><?= $rumah['pencahayaan'] ?></option>
                  <option value="Baik">Baik</option>
                  <option value="Buruk">Buruk</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('pencahayaan') ? $validation->getError('pencahayaan') : '' ?></p>
            </div>
                  </div>

                  <div class="col-sm-3">
                    <div class="form-group">
                <label>Air Bersih</label>
                <select name="air_bersih" class="form-control">
                  <option value="<?= $rumah['air_bersih'] ?>"><?= $rumah['air_bersih'] ?></option>
                  <option value="Pipanisasi">Pipanisasi</option>
                  <option value="PDAM">PDAM</option>
                  <option value="Sumur">Sumur</option>
                  <option value="Sungai">Sungai</option>
                  <option value="Mata Air">Mata Air</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('air_bersih') ? $validation->getError('air_bersih') : '' ?></p>
            </div>
                  </div>

                  <div class="col-sm-3">
                    <div class="form-group">
                <label>Sanitasi</label>
                <select name="sanitasi" class="form-control">
                  <option value="<?= $rumah['sanitasi'] ?>"><?= $rumah['sanitasi'] ?></option>
                  <option value="Wc Pribadi">Wc Pribadi</option>
                  <option value="Wc Umum">Umum</option>
                  <option value="Sungai">Sungai</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('sanitasi') ? $validation->getError('sanitasi') : '' ?></p>
            </div>
                  </div>

                  <div class="col-sm-2">
                    <div class="form-group">
                  <label>Jenis Bantuan</label>
                <select name="jenis_bantuan" class="form-control">
                    <option value="<?= $rumah['jenis_bantuan'] ?>"><?= $rumah['jenis_bantuan'] ?></option>
                    <option value="BSPS">BSPS</option>
                    <option value="PKRS">PKRS</option>
                    <option value="PBRS">PBRS</option>
                </select>
                <p class="text-danger"><?= $validation->hasError('jenis_bantuan') ? $validation->getError('jenis_bantuan') : '' ?></p>
            </div>
                  </div>
                  </div>

                <div class="form-group">
                <label>Coordinat Rumah</label>
                <div id="map" style="width: 100%; height: 500px;"></div>
                <input name="coordinat" id="Coordinat" value="<?= $rumah['coordinat'] ?>" placeholder="Coordinat Rumah" class="form-control" readonly>
                <p class="text-danger"><?= $validation->hasError('coordinat') ? $validation->getError('coordinat') : '' ?></p>
            </div>
            
            <div class="row">
            <div class="col-sm-4">
                    <div class="form-group">
                <label>Provinsi</label>
                <select name="id_provinsi" id="id_provinsi" class="form-control select2" style="width: 100%;">
                  <option value="">--Pilih Provinsi---</option>
                  <?php foreach ($provinsi as $key => $value) { ?>
                    <option value="<?= $value['id_provinsi'] ?>" <?= $value['id_provinsi'] == $rumah['id_provinsi'] ? 'selected' : '' ?>><?= $value['nama_provinsi'] ?></option>                    
                  <?php } ?>
                </select>
                <p class="text-danger"><?= $validation->hasError('id_provinsi') ? $validation->getError('id_provinsi') : '' ?></p>
                      </div>                        
                    </div>
                    <div class="col-sm-4">
                    <div class="form-group">
                <label>Kabupaten</label>
                <select name="id_kabupaten" id="id_kabupaten" class="form-control select2">
                  <option value="<?= $rumah['id_kabupaten'] ?>"><?= $rumah['nama_kabupaten'] ?></option>
                </select>
                <p class="text-danger"><?= $validation->hasError('id_kabupaten') ? $validation->getError('id_kabupaten') : '' ?></p>
                      </div>                        
                    </div>
                    <div class="col-sm-4">
                    <div class="form-group">
                <label>Kecamatan</label>
                <select name="id_kecamatan" id="id_kecamatan" class="form-control select2">
                <option value="<?= $rumah['id_kecamatan'] ?>"><?= $rumah['nama_kecamatan'] ?></option>
                </select>
                <p class="text-danger"><?= $validation->hasError('id_kecamatan') ? $validation->getError('id_kecamatan') : '' ?></p>
                      </div>                        
                    </div>
                  </div>

                  <div class="row">
                  <div class="col-sm-8">
                  <div class="form-group">
                <label>Alamat</label>
                <input name="alamat" value="<?= $rumah['alamat'] ?>" placeholder="Alamat Rumah" class="form-control">
                <p class="text-danger"><?= $validation->hasError('alamat') ? $validation->getError('alamat') : '' ?></p>
            </div>
            </div>

            <div class="col-sm-4">
            <div class="form-group">
                <label>Wilayah Bantuan</label>
                <select name="id_wilayah" class="form-control">
                <option value="">--Pilih Wilayah Bantuan---</option>
                  <?php foreach ($wilayah as $key => $value) { ?>
                    <option value="<?= $value['id_wilayah'] ?>" <?= $value['id_wilayah'] == $rumah['id_wilayah'] ? 'selected' : '' ?>><?= $value['nama_wilayah'] ?></option>                    
                  <?php } ?>
                </select>
                <p class="text-danger"><?= $validation->hasError('id_wilayah') ? $validation->getError('id_wilayah') : '' ?></p>
                      </div>                        
                    </div>
            </div>

            <div class="form-group">
                <label>Ganti Foto Rumah</label>
                <input type="file" accept=".jpg*" name="foto" value="<?= old('foto') ?>" class="form-control">
                <small class="text-danger">Ganti foto jika ingin diganti</small>
                <p class="text-danger"><?= $validation->hasError('foto') ? $validation->getError('foto') : '' ?></p>
            </div>
            
            
            <button class="btn btn-primary btn-flat" type="submit">Simpan</button>
            <a href="<?= base_url('Rumah') ?>"class="btn btn-success btn-flat">Kembali</a>

              <?php echo form_close() ?>

        </div>
    </div>
</div>

<script>
  $(document).ready(function() {
    //Initialize Select2 Elements
    $('.select2').select2();

    $('#id_provinsi').change(function() {
      var id_provinsi = $('#id_provinsi').val();
      $.ajax({
        type: "POST",
        url: "<?= base_url('Rumah/Kabupaten') ?>",
        data: {
          id_provinsi: id_provinsi,
        },
        success: function(response) {
          $('#id_kabupaten').html(response);
        }
      });
    });

    $('#id_kabupaten').change(function() {
      var id_kabupaten = $('#id_kabupaten').val();
      $.ajax({
        type: "POST",
        url: "<?= base_url('Rumah/Kecamatan') ?>",
        data: {
          id_kabupaten: id_kabupaten,
        },
        success: function(response) {
          $('#id_kecamatan').html(response);
        }
      });
    });
  });
</script>

<script>
    var peta1 = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
});

var peta2 = L.tileLayer(
    'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community'
    });

var peta3 = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; <a href="https://carto.com/">CARTO</a>'
});

var peta4 = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; <a href="https://carto.com/">CARTO</a>'
});

    const map = L.map('map', {
	    center: [<?= $rumah['coordinat'] ?>],
	    zoom: <?= $web['zoom_view'] ?>,
	    layers: [peta1]
});

    const baseMaps = {
	    'OpenStreetMap': peta1,
	    'satelite': peta2,
        'streets': peta3,
        'night': peta4
    };

    var layerControl = L.control.layers(baseMaps).addTo(map);

    <?php foreach ($wilayah as $key => $value) { ?>
        L.geoJSON(<?= $value['geojson'] ?>, {
            fillColor: '<?= $value['warna'] ?>',
            fillOpacity: 0.7,
        })
        .bindPopup("<b><?= $value['nama_wilayah'] ?></b>")
        .addTo(map);
    <?php } ?>


    var coordinatInput = document.querySelector("[name=coordinat]");
    var curLocation = [<?= $rumah['coordinat'] ?>];
    map.attributionControl.setPrefix(false);
    var marker = new L.marker(curLocation, {
      draggable : 'true',
      });

      //mengambil coordinat saat marker di geser
      marker.on('dragend', function(e) {
        var position = marker.getLatLng();
        marker.setLatLng(position,{
          curLocation
        }).bindPopup(position).update();
        $("#Coordinat").val(position.lat + "," + position.lng);
      });

      //mengambil coordinat saat map onclick
      map.on("click", function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;
        if (!marker) {
          marker = L.marker(e.latlng).addTo(map);
        } else {
          marker.setLatLng(e.latlng);
        }
        coordinatInput.value = lat + ','+ lng;
      }); 
      map.addLayer(marker);
</script>
