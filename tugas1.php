<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Nilai Ujian</title>
</head>
<body>
    <h2>Form Nilai Ujian</h2>

    <form method="POST" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Nilai Ujian:</label><br>
        <input type="number" name="nilai" required><br><br>

        <input type="submit" name="submit" value="Kirim">
    </form>

    <hr>

    <?php
    // Jika tombol submit ditekan
    if (isset($_POST['submit'])) {
        // Ambil data dari form
       
// Array asosiatif dari data POST
$data = array(
    "Nama"  => "Feri Ardiansyah",
    "Email" => "feriardi888@gmail.com",
    "Nilai" => 90
);

// Tampilkan data
echo "<h3>Data yang Diterima:</h3>";
foreach ($data as $kunci => $nilai) {
    echo "$kunci : $nilai <br>";
}

echo "<br><br>";

// Struktur kendali: menentukan status kelulusan
echo "<h3>Status Kelulusan:</h3>";
if ($data["Nilai"] > 70) {
    echo "Status: Lulus";
} else {
    echo "Status: Remedial";
}
    }
?>

    
</body>
</html>



