<?php

require_once('./Jasa.php');
require_once('./virtualaccount.php');
require_once('./qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\virtualaccount;
use Pbo\Marketplace\qris;

//  objek
$produk = new Jasa();

$produk->setKode('P0001')->setNama('Laptop')->setHarga(10000000)->setStok(5);

//hasil
echo"produk: " .$produk->getNama();
echo"<br>";
echo"Harga: Rp." .$produk->getHarga();
echo"<br>";
echo"stok: " .$produk->getStok();
echo"<br>";
echo"Pajak: " .$produk->pajak()."%";
echo"<br>";
echo"<br>";
echo"Total Harga setelah pajak: Rp." .$produk->total();
echo"<br>";
echo "Metode Pembayaran: ". $produk->payment(new virtualaccount());
echo"<br>";
echo "Metode Pembayaran: ". $produk->payment(new qris());