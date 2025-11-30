<!DOCTYPE html>
<html>
<head>
    <title>Form Data (GET)</title>
</head>
<body>

<h2>Form Input Data Mahasiswa - GET</h2>
<form action="proses_get.php" method="GET">
    NIM : <input type="text" name="nim"><br><br>
    Nama : <input type="text" name="nama"><br><br>
    Tempat Lahir : <input type="text" name="tempat_lahir"><br><br>
    Tanggal Lahir : <input type="date" name="tanggal_lahir"><br><br>
    No Hp : <input type="text" name="no hp"><br><br>
    Umur : <input type="number" name="umur"><br><br>
    Alamat : <br>
    <textarea name="alamat" rows="4" cols="30"></textarea><br><br>
    Kota : 
    <select name="kota">
        <option>Semarang</option>
        <option>Solo</option>
        <option>Salatiga</option>
        <option>Kudus</option>
        <option>Pekalongan</option>
    </select><br><br>

    Jenis Kelamin : <br>
    <input type="radio" name="jk" value="Laki-laki"> Laki-laki<br>
    <input type="radio" name="jk" value="Perempuan"> Perempuan<br><br>

    Status : <br>
    <input type="radio" name="jk" value="Kawin"> Kawin<br>
    <input type="radio" name="jk" value="Belum Kawin"> Belum Kawin<br><br>

    Pilih hobi Anda:<br>
    <input type="checkbox" name="hobi[]" value="membaca"> Membaca<br>
    <input type="checkbox" name="hobi[]" value="olahraga"> olahraga<br>
    <input type="checkbox" name="hobi[]" value="music"> Music<br>
    <input type="checkbox" name="hobi[]" value="traveling"> Traveling<br>

    Email : <input type="email" name="email"><br><br>
    <input type="submit" value="Kirim">
</form>

</body>
</html>
