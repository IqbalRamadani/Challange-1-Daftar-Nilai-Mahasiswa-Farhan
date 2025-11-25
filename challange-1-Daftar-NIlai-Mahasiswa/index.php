<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: left;
  }
  th {
    background-color: #f2f2f2;
  }
</style>
<?php
$mahasiswa = [
     [
        "nama" => "Ahmad Fauzan",
        "nim" => "23100123",
        "email" => "ahmad.fauzan@example.com",
        "jurusan" => "Teknik Informatika",
        "gambar" => "https://i.pinimg.com/736x/8d/95/03/8d9503a77e4c21ebf0ced6c252819a0e.jpg"
    ],
    [
        "nama" => "Siti Rahmawati",
        "nim" => "23100456",
        "email" => "siti.rahma@example.com",
        "jurusan" => "Sistem Informasi",
        "gambar" => "https://i.pinimg.com/736x/4b/58/25/4b5825bb2c8b9d536e8f939276936525.jpg"
    ],
    [
        "nama" => "Budi Santoso",
        "nim" => "23100789",
        "email" => "budi.santoso@example.com",
        "jurusan" => "Teknik Elektro",
        "gambar" => "https://i.pinimg.com/736x/eb/76/a4/eb76a46ab920d056b02d203ca95e9a22.jpg"
    ],
    [
        "nama" => "Dimas Budianto",
        "nim" => "23100435",
        "email" => "dimas.budianto@example.com",
        "jurusan" => "Teknik Mesin ",
        "gambar" => "https://i.pinimg.com/1200x/11/75/f7/1175f7e986d41b697174bd6319ef7ad6.jpg"
    ],
    [
        "nama" => "Sahroni",
        "nim" => "23100892",
        "email" => "sahroni.ganteng@example.com",
        "jurusan" => "Kedokteran",
        "gambar" => "https://i.pinimg.com/736x/76/a8/d8/76a8d8a8e1db43906aaf7a06c3bb611c.jpg"
    ]
];
?>


<body>
    <table >
        <tr>
            <th>NAMA</th>
            <th>NIM</th>
            <th>EMAIL</th>
            <th>JURUSAN</th>
            <th>GAMBAR</th>
        </tr>
        <?php foreach ($mahasiswa as $mhs) : ?>
            <tr>
                <td><?= $mhs["nama"]; ?> </td>
                <td><?= $mhs["nim"]; ?> </td>
                <td><?= $mhs["email"]; ?> </td>
                <td><?= $mhs["jurusan"]; ?> </td>
                <td><img src="<?= $mhs["gambar"]; ?>" alt="image" width="60"> </td>
              
            </tr>
        <?php endforeach?>
        
    </table>


</body>
</html>