<?php

// membuat array dasar
$barang = array("buku gambar", "penghapus", "spidol");

// menampilkan array
echo $barang[2]. "<br>";
echo $barang[0]. "<br>";
echo $barang[1]. "<br>";

// menghapus isi array
unset($barang[2]);  //menghapus penghapus

// menambahkan isi pada array
$barang[3] = "pensil";  //menambahkan isi pada indeks ke 3
$barang[] = "penggaris";  //menambahkan isi pada indeks terakhir

// mencetak array dengan perulangan
echo "<hr>";
foreach($barang as $barang){
    echo $barang. "<br>";
}
?>
