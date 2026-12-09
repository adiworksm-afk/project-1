
<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'codingbee';

$koneksi = new mysqli($host,$username,$password,$database);

if($koneksi->connect_error) {
    die("Connection failed". $koneksi->connect_error);
}

// Create
if(isset($_POST['create'])) {
    $name = $_POST['nama'];
    $no_hp = $_POST['no_hp'];

    $query = "INSERT INTO dataguru (nama,nomorhp) VALUES ('$name','$no_hp')";
    $koneksi->query($query);

    header("Location: index.php");
    exit;
}

// Edit
$row = [];

if(isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $koneksi->query("SELECT * FROM dataguru WHERE id='$id'");
    $row = $edit->fetch_assoc() ?? [];
}

// Update
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['nama'];
    $no_hp = $_POST['no_hp'];

    $query = "UPDATE dataguru SET nama='$name', nomorhp='$no_hp' WHERE id='$id'";
    $koneksi->query($query);

    header("Location: index.php");
    exit;
}

// Delete
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $koneksi->query("DELETE FROM dataguru WHERE id='$id'");

    header("Location: index.php");
    exit;
}

// Read
$data = $koneksi->query("SELECT * FROM dataguru");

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

        <input type="hidden" name="id"
        value="<?= $row['id'] ?? '' ?>">

        <input type="text" name="nama"
        placeholder="Nama"
        value="<?= $row['nama'] ?? '' ?>">

        <input type="number" name="no_hp"
        placeholder="Nomor HP"
        value="<?= $row['nomorhp'] ?? '' ?>">

        <?php if(isset($_GET['edit'])) { ?>
            <button type="submit" name="update">Update</button>
        <?php } else { ?>
            <button type="submit" name="create">Create</button>
        <?php } ?>

    </form>

    <br>

    <table>
        <tr>
            <th>Nama</th>
            <th>Nomor HP</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = $data->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['nomorhp'] ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                <a href="?delete=<?= $row['id'] ?>"
                onclick="return confirm('Yakin ingin menghapus?')">Delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>
