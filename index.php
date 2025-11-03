<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Surgawi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f0f8ff; /* AliceBlue fallback */
            background-image: url('https://images.pexels.com/photos/912110/pexels-photo-912110.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');
            background-size: cover;
            animation: move-background 20s linear infinite;
            font-family: 'Poppins', sans-serif;
            color: #333;
            padding: 20px;
        }

        @keyframes move-background {
            from {
                background-position: 0 0;
            }
            to {
                background-position: 100% 0;
            }
        }

        h1 {
            font-family: 'Great Vibes', cursive;
            font-size: 4.5em;
            text-align: center;
            color: #003366; /* Dark Blue */
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid #ffd700; /* Gold */
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            margin: auto;
            width: 85%;
            max-width: 1200px;
        }

        .input-link {
            display: inline-block;
            margin-bottom: 30px;
            margin-right: 10px;
            padding: 12px 25px;
            background: linear-gradient(45deg, #ffd700, #ffec80); /* Gold Gradient */
            border: none;
            border-radius: 8px;
            color: #003366;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.2em;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .input-link:hover {
            background: linear-gradient(45deg, #ffec80, #ffd700);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.8);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 15px;
            text-align: center;
            color: #333;
            font-size: 1em;
        }

        th {
            background-color: #003366;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.1em;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f8faff;
        }

        tr:hover {
            background-color: #eaf6ff;
        }
        
        td a {
            color: #0056b3;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        td a:hover {
            color: #ffd700;
        }

        .no-data {
            text-align: center;
            font-size: 1.5em;
            color: #003366;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tabel Data Kecamatan</h1>
        <a href='input/index.html' class='input-link'>Input Data Baru</a>
<a href='map.php' class='input-link'>Lihat Peta</a><br><br>
        <?php
            // Koneksi ke database
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pgwebacara8";

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Cek koneksi
            if ($conn->connect_error) {
                die("<p class='no-data'>Koneksi ke tabel data gagal: " . $conn->connect_error . "</p>");
            }

            // Query ambil data
            $sql = "SELECT id, kecamatan, luas, jumlah_penduduk, longitude, latitude FROM data_kecamatan";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>ID</th>
                        <th>Nama Kecamatan</th>
                        <th>Luas (km\u00b2)</th>
                        <th>Jumlah Penduduk</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th>Aksi</th>
                      </tr>";

                // Tampilkan setiap baris data
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['kecamatan']}</td>
                            <td>{$row['luas']}</td>
                            <td>{$row['jumlah_penduduk']}</td>
                            <td>{$row['longitude']}</td>
                            <td>{$row['latitude']}</td>
                            <td>
                                <a href='edit.php?id={$row['id']}'>Edit</a>
                                <a href='hapus.php?id={$row['id']}'>Hapus</a>
                            </td>
                          </tr>";
                }

                echo "</table>";
            } else {
                echo "<p class='no-data'>Tidak ada data yang ditemukan.</p>";
            }

            $conn->close();
        ?>
    </div>
</body>
</html>