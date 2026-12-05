
<?php
include "koneksi.php";

// Mengambil semua data mata kuliah
$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";

$result = mysqli_query($koneksi, $query);

// Menghitung total SKS menggunakan SUM
$query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$result_sks = mysqli_query($koneksi, $query_sks);

$data_sks = mysqli_fetch_assoc($result_sks);
$total_sks = $data_sks['total_sks'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h2 {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #ddd;
        }

        .total {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>Daftar Mata Kuliah</h2>

<table>
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Jenis</th>
        <th>Dosen Pengampu</th>
    </tr>

    <?php
    $no = 1;

    while ($row = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($row['kode_mk']); ?></td>
        <td><?php echo htmlspecialchars($row['nama_mk']); ?></td>
        <td><?php echo $row['sks']; ?></td>
        <td><?php echo $row['semester']; ?></td>
        <td><?php echo htmlspecialchars($row['jenis']); ?></td>
        <td><?php echo htmlspecialchars($row['dosen_pengampu']); ?></td>
    </tr>

    <?php
    }
    ?>

</table>

<p class="total">
    Total SKS Seluruh Mata Kuliah: <?php echo $total_sks; ?> SKS
</p>

</body>
</html>
