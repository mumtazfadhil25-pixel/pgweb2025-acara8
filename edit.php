<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgwebacara8";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil id dari URL
$id = $_GET['id'];

// Query ambil data
$sql = "SELECT id, kecamatan, luas, jumlah_penduduk, longitude, latitude FROM data_kecamatan WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Surgawi</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #f0f8ff; /* AliceBlue as a fallback */
            background-image: url('https://images.pexels.com/photos/912110/pexels-photo-912110.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.85);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid #ffd700; /* Gold */
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            width: 450px;
        }

        h2 {
            font-family: 'Great Vibes', cursive;
            font-size: 3.5em;
            text-align: center;
            color: #003366; /* Dark Blue */
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        label {
            font-size: 1.1em;
            margin-bottom: 8px;
            display: block;
            color: #003366;
            font-weight: 600;
        }

        input[type="text"], input[type="hidden"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            background-color: #fff;
            color: #333;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #ffd700; /* Gold */
            box-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #ffd700, #ffec80); /* Gold Gradient */
            border: none;
            border-radius: 8px;
            color: #003366;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.2em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        input[type="submit"]:hover {
            background: linear-gradient(45deg, #ffec80, #ffd700);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.8);
        }

        #informasi {
            text-align: center;
            color: #d9534f; /* A soft red for errors */
            font-size: 1em;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Data Surgawi</h2>
        
        <form action="update.php" method="POST" onsubmit="return validateForm()">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <label for="kecamatan">Nama Kecamatan:</label>
            <input type="text" id="kecamatan" name="kecamatan" value="<?php echo $row['kecamatan']; ?>" required>
            
            <label for="luas">Luas (km²):</label>
            <input type="text" id="luas" name="luas" value="<?php echo $row['luas']; ?>" required>
            
            <label for="Jumlah_Penduduk">Jumlah Penduduk:</label>
            <input type="text" id="Jumlah_Penduduk" name="jumlah_penduduk" value="<?php echo $row['jumlah_penduduk']; ?>" required>
            
            <label for="longitude">Longitude:</label>
            <input type="text" id="longitude" name="longitude" value="<?php echo $row['longitude']; ?>" required>
            
            <label for="latitude">Latitude:</label>
            <input type="text" id="latitude" name="latitude" value="<?php echo $row['latitude']; ?>" required>
            
            <input type="submit" value="Update Data Kecamatan">
        </form>
        
        <p id="informasi"></p>
    </div>

    <script>
        function validateForm() {
            let luas = document.getElementById("luas").value;
            // Menggunakan ID "Jumlah_Penduduk" (huruf J besar) agar konsisten dengan file input.html
            let penduduk = document.getElementById("Jumlah_Penduduk").value; 
            let text = "";
        }

            if (isNaN(luas) || parseFloat(luas) < 0) {
                text = "Data Luas harus berupa angka dan tidak boleh negatif!";
                document.getElementById("informasi").innerHTML = text;
                return false;
            }

            if (isNaN(penduduk) || parseInt(penduduk) < 0) {
                text = "Jumlah Penduduk harus berupa angka dan tidak boleh negatif!";
                document.getElementById("informasi").innerHTML = text;
                return false;
            }

            return true;
    </script>
</body>
</html>

<?php
$conn->close();
?>