<?php

require_once('./Jasa.php');
require_once('./VirtualAccount.php');  
require_once('./Qris.php'); 

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

//object
$produk = new Jasa();

$produk->setkode('P00001')->setnama('Laptop')->setharga('10000000')->setstok(5);


//hasil
echo "produk: ". $produk->getnama();
echo "<br>";

echo "harga: ". $produk->getharga();
echo "<br>";

echo "stok: ". $produk->getstok();
echo "<br>";

echo "pajak: ". $produk->pajak(). "%";
echo "<br>";

echo "total harga setelah pajak: ". $produk->total();

echo "<br/>";
echo "Metode pembayaran: ". $produk->payment(new VirtualAccount());

echo "<br/>";
echo "Metode pembayaran: ". $produk->payment(new Qris());