<?php
if(isset($_POST["submit"])){
    $nama_lengkap = $_POST["nama"];
    $tanggal_lahir = $_POST["ttl"];
    $jenis_kelamin = $_POST["jk"];
    $pekerjaan = $_POST["pekerjaan"];
    $agama = $_POST["agama"];
    $alamat_Lengkap = $_POST["alamat"];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Biodata Sederhana (PHP Dasar)</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=BBH+Sans+Bartle&family=Bitcount+Prop+Double+Ink:wght@100..900&family=Bitcount+Prop+Single+Ink:wght@100..900&family=DM+Serif+Display:ital@0;1&family=Poller+One&family=Quicksand:wght@300..700&family=Roboto+Slab:wght@100..900&display=swap');
        
        body {
            font-family: "Quicksand", serif;
            margin: 30px;2
            background-color: #f7f7f7;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            padding: 25px;
            max-width: 500px;
            margin: auto;
        }
        h2 {
            color: #ff4297ff;
            text-align: center;
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.5);
        }
        h3 {
            color: #ff4297ff;
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.5);
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #000;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
            color: #333;
        }
        input[type="text"],select,textarea {
            width: 96%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
       input[list] {
            width: 96%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
       }
        input[type="date"] {
            width: 96%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
       }

        input[type="radio"] {
            margin-right: 5px;
        }
        button {
            margin-top: 15px;
            background-color: #ff419dff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #c21a65ff;
        }
        .hasil {
            background: #e9ffe9;
            border: 1px solid #ff7ccdff;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📑FORM BIODATA</h2>
    <hr>
    <h3>💌Isi Biodata Kalian💌</h3>

    <form method="post" action="">
        <label>🌸Nama Lengkap:</label>
        <input type="text" name="nama" required>

        <label>Tanggal Lahir:</label>
        <input type="date" name="ttl" required>

        <label>Jenis Kelamin:</label>
        <input type="radio" name="jk" value="Laki-laki" required> ♂️Laki-laki
        <input type="radio" name="jk" value="Perempuan" required> ♀️Perempuan

        <label for="pekerjaan">💼Pekerjaan:</label>
        <input list="daftarPekerjaan" name="pekerjaan" id="pekerjaan" placeholder="Ketik atau pilih...">
        <datalist id="daftarPekerjaan">
        <option value="Pelajar">
            <option value="Mahasiswa">
            <option value="Wiraswasta">
            <option value="Swasta">
            <option value="PNS">
            <option value="TNI">
            <option value="Pensiunan">
        </datalist>

        <label>💫Agama:</label>
        <select name="agama" required>
            <option value="">-- Pilih Agama --</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Katolik">Katolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Buddha">Buddha</option>
            <option value="Konghucu">Konghucu</option>
        </select>

        <label>📍Alamat Lengkap:</label>
        <textarea name="alamat" rows="3" required></textarea>

        <button type="submit" name="submit">Kirim dan Tampilkan Biodata</button>
    </form>

    <div>
        <?php 
        if(isset($_POST["submit"])){
            echo "<p>Nama Lengkap Saya :".htmlspecialchars($nama_lengkap)."</p>";
            echo "<p>Tanggal Lahir :".htmlspecialchars($tanggal_lahir)."</p>";
            echo "<p>Jenis Kelamin :".htmlspecialchars($jenis_kelamin)."</p>";
            echo "<p>Pekerjaan :".htmlspecialchars($pekerjaan)."</p>";
            echo "<p>Agama :".htmlspecialchars($agama)."</p>";
            echo "<p>Alamat Lengkap :".htmlspecialchars($alamat_Lengkap)."</p>";
        }
      
        ?>
    </div>
</div>
</body>
</html>