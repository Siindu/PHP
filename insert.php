<?php
include "koneksi.php";

$mie   = "Indomie Goreng";
$telur = "Telur Ayam";
$beras = "Beras Premium";

$sql = "INSERT INTO bahan (Mie, Telur, Beras) 
        VALUES ('$mie', '$telur', '$beras')";

if(mysqli_query($conn, $sql)){
    echo " Data berhasil ditambah!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
