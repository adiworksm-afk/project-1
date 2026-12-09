<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'codingbee';

$koneksi = new mysqli($host,$username,$password,$database);

if($koneksi->connect_error) {
    die("Connection failed". $koneksi->connect_error);
}

// echo "Database Connected";

if(isset($_POST['create'])) {
    $name = $_POST['nama'];
    $no_hp = $_POST['no_hp'];

    $query = "INSERT INTO dataguru (nama,nomorhp) VALUES ('$name' , '$no_hp')";

    if ($koneksi->query($query)) {
            echo "Data berhasil ditambahkan!";
        } else {
            echo "Data gagal ditambahkan: " . $koneksi->error;
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>codingbee</title>
</head>
<body>
    <form method="post">
        <input type="text" name="nama">
        <input type="number" name="no_hp">
        <button type="submit" name="create">Create</button>
    </form>
</body>
</html>