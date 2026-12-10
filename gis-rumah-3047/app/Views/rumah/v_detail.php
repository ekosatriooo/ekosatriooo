<div class="col-md-12">
            <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title"><?= $judul ?></h3>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                    <div id="map" style="width: 100%; height: 500px;"></div>     
                    </div>

                    <div class="col-sm-6">
                      <img src="<?= base_url('foto/'.  $rumah['foto'] ) ?>" width="100%" height="500px">  
                    </div>

                    <div class="col-sm-12">
                        <table class="table table-bordered">
                            <tr>
                                <th>Nama Kepala Keluarga</th>
                                <th width="30px">:</th>
                                <td><?= $rumah['nama'] ?></td>
                            </tr>
                            <tr>
                                <th>NIK</th>
                                <th width="30px">:</th>
                                <td><?= $rumah['nik'] ?></td>
                            </tr>
                            <tr>
                                <th>Keterangan Rumah</th>
                                <th>:</th>
                                <td><?= $rumah['keterangan'] ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Bantuan</th>
                                <th>:</th>
                                <td><?= $rumah['jenis_bantuan'] ?></td>
                            </tr>
                            <tr>
                                <th>Mata Pencaharian</th>
                                <th>:</th>
                                <td><?= $rumah['mata_pencaharian'] ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Atap</th>
                                <th>:</th>
                                <td><?= $rumah['jenis_atap'] ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Dinding</th>
                                <th>:</th>
                                <td><?= $rumah['jenis_dinding'] ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Lantai</th>
                                <th>:</th>
                                <td><?= $rumah['jenis_lantai'] ?></td>
                            </tr>
                            <tr>
                                <th>Ventilasi</th>
                                <th>:</th>
                                <td><?= $rumah['ventilasi'] ?></td>
                            </tr>
                            <tr>
                                <th>Pencahayaan</th>
                                <th>:</th>
                                <td><?= $rumah['pencahayaan'] ?></td>
                            </tr>
                            <tr>
                                <th>Air Bersih</th>
                                <th>:</th>
                                <td><?= $rumah['air_bersih'] ?></td>
                            </tr>
                            <tr>
                                <th>Sanitasi</th>
                                <th>:</th>
                                <td><?= $rumah['sanitasi'] ?></td>
                            </tr>
                            <tr>
                                <th>Alamat Rumah</th>
                                <th>:</th>
                                <td><?= $rumah['alamat'] ?>, Kec. <?= $rumah['nama_kecamatan'] ?>, Kab. <?= $rumah['nama_kabupaten'] ?>, Prov. <?= $rumah['nama_provinsi'] ?></td>
                            </tr>
                        </table>
                        <a href="<?= base_url('Rumah') ?>"class="btn btn-success btn-flat">Kembali</a>
                    </div>
                </div>

        </div>
    </div>
</div>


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

    L.geoJSON(<?= $rumah['geojson'] ?>, {
            fillColor: '<?= $rumah['warna'] ?>',
            fillOpacity: 0.7,
        })
        .bindPopup("<b><?= $rumah['nama_wilayah'] ?></b>")
        .addTo(map);

    var icon = L.icon({
    iconUrl: '<?= base_url('marker/'. $rumah['marker']) ?>',

    iconSize: [30, 40], // size of the icon
    });
    L.marker([<?= $rumah['coordinat'] ?>], {
        icon: icon
    }).addTo(map);
</script>