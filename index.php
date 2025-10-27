<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #ffd6e8, #ffe0f0, #ffe8f5, #e0d7ff, #c3e4ff);
            background-size: 400% 400%;
            animation: gradientMove 10s ease infinite;
            color: #333;
            margin: 40px;
            text-align: center;
        }

        @keyframes gradientMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        h1 {
            color: #d63384;
            margin-bottom: 20px;
            text-shadow: 2px 2px 6px rgba(255, 200, 230, 0.6);
        }

        a {
            display: inline-block;
            background: linear-gradient(45deg, #ff80bf, #ffb3d9, #ff99cc);
            color: #fff;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 25px;
            transition: 0.3s ease;
            box-shadow: 0 4px 8px rgba(255, 105, 180, 0.3);
        }

        a:hover {
            transform: scale(1.05);
            background: linear-gradient(45deg, #ff66b2, #ff99cc, #ffb3e6);
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            background-color: #fff;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        th {
            background: linear-gradient(45deg, #ffb6c1, #ffcce0, #ffd6f0);
            color: #5a004b;
            padding: 12px;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ffe6f0;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #fff4f8;
        }

        tr:hover {
            background-color: #ffe0f2;
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <h1>🌸 Data Kecamatan 🌈</h1>

    <?php
    // Koneksi ke database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "latihan_8";

    // Membuat koneksi ke database
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi ke database gagal: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM data_kecamatan";
    $result = $conn->query($sql);

    echo "<a href='input_pgweb8/index.html'>+ Input Data</a>";

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Nama Kecamatan</th>
                <th>Longitude</th>
                <th>Latitude</th>
                <th>Luas</th>
                <th>Jumlah Penduduk</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["kecamatan"] . "</td>
                    <td>" . $row["longitude"] . "</td>
                    <td>" . $row["latitude"] . "</td>
                    <td>" . $row["luas"] . "</td>
                    <td>" . $row["jumlah_penduduk"] . "</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "0 hasil";
    }

    $conn->close();
    ?>
</body>
</html>
