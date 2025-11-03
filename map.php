<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaflet Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
    <style>
        #map { height: 100vh; }
    </style>
</head>
<body>

<div id="map"></div>

<script>
    var map = L.map('map').setView([-7.7956, 110.3695], 13);

    var openstreetmap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    var esri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
	attribution: 'Tiles &copy; Esri &mdash; Source: Esri, DeLorme, NAVTEQ, USGS, Intermap, iPC, NRCAN, Esri Japan, METI, Esri China (Hong Kong), Esri (Thailand), TomTom, 2012'
});

    var esriimagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
	attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
});

    var stadia = L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png', {
	maxZoom: 20,
	attribution: '&copy; <a href="https://stadiamaps.com/">Stadia Maps</a>, &copy; <a href="https://openmaptiles.org/">OpenMapTiles</a> &copy; <a href="http://openstreetmap.org">OpenStreetMap</a> contributors'
});

    var baseMaps = {
        "OpenStreetMap": openstreetmap,
        "Esri WorldStreetMap": esri,
        "Esri World Imagery": esriimagery,
        "Stadia Maps": stadia
    };

    L.control.layers(baseMaps).addTo(map);

    <?php
        // Koneksi ke database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "pgwebacara8";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Cek koneksi
        if ($conn->connect_error) {
            die("<p class='no-data'>Koneksi ke surga gagal: " . $conn->connect_error . "</p>");
        }

        // Query ambil data
        $sql = "SELECT kecamatan, luas, jumlah_penduduk, longitude, latitude FROM data_kecamatan";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Tampilkan setiap baris data
            while ($row = $result->fetch_assoc()) {
                $popupContent = "<b>Kecamatan:</b> {$row['kecamatan']}<br>"
                                . "<b>Luas:</b> {$row['luas']} km&sup2;<br>"
                                . "<b>Jumlah Penduduk:</b> {$row['jumlah_penduduk']}<br>"
                                . "<b>Longitude:</b> {$row['longitude']}<br>"
                                . "<b>Latitude:</b> {$row['latitude']}";
                echo "L.marker([{$row['latitude']}, {$row['longitude']}]).addTo(map).bindPopup('{$popupContent}');";
            }
        }

        $conn->close();
    ?>
</script>

</body>
</html>
