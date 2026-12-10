<div id="map" style="width: 100%; height: 800px;"></div>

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
	    center: [<?= $web['coordinat_wilayah'] ?>],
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

        var wilayah = L.geoJSON(<?= $detailwilayah['geojson'] ?>, {
            fillColor: '<?= $detailwilayah['warna'] ?>',
            fillOpacity: 0.5,
        }).addTo(map)
        .bindPopup("<b><?= $detailwilayah['nama_wilayah'] ?></b>")
		.openPopup();
        

		map.fitBounds(wilayah.getBounds());

		<?php foreach ($rumah as $key => $value) { ?>
	var Icon = L.icon({
    iconUrl: '<?= base_url('marker/'. $value['marker'])?>',
    iconSize:     [35, 50], // size of the icon
});

        L.marker([<?= $value['coordinat'] ?>], {
			icon: Icon
		})
		.bindPopup("<img src='<?= base_url('foto/'. $value['foto']) ?>' width='150px' height='100px'><br>" +
		"<b><?= $value['nama'] ?></b><br>" +
		"Keterangan <?= $value['keterangan'] ?><br>" +
		"Mata Pencaharian : <?= $value['mata_pencaharian'] ?><br>" +
        "Jenis Bantuan : <?= $value['jenis_bantuan'] ?><br><br>" +
		"<a href='<?= base_url('Home/DetailRumah/'. $value['id_rumah']) ?>' class='btn btn-primary btn-xs text-white'>Detail</a>") 
        .addTo(map);
    <?php } ?>
</script>