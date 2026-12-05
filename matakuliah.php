<?php
// Koneksi ke database (sesuaikan jika password MySQL kamu tidak kosong)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_praktikum";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Soal 3: data diurutkan berdasarkan semester, lalu kode mata kuliah
$query  = "SELECT * FROM matakuliah ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($conn, $query);

// Soal 4: total SKS menggunakan fungsi SUM
$q_total   = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$r_total   = mysqli_query($conn, $q_total);
$row_total = mysqli_fetch_assoc($r_total);
$total_sks = $row_total['total_sks'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mata Kuliah</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th    { background-color: #e0e0e0; }
        td.c  { text-align: center; }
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
            echo "<tr>";
            echo "<td class='c'>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['kode_mk']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";
            echo "<td class='c'>" . $row['sks'] . "</td>";
            echo "<td class='c'>" . $row['semester'] . "</td>";
            echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <p><strong>Total SKS seluruh mata kuliah: <?php echo $total_sks; ?> SKS</strong></p>
</body>
</html>
<?php mysqli_close($conn); ?>