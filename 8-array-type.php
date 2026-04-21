<?php

$nmes = ["juna", "junaedi", "junaedi"];

$status = array("sudah menikah", "belum menikah", "jomblo");

$nmes[1] = "junaedi";

// nemabahkan data ke array yang lama
$nmes[] = "junaedi";


// hallo nama saya juna, status saya sudah menikah

echo "hallo nama saya $nmes[4], status saya $status[0]\njumlah data ada " . count($nmes) . " orang";