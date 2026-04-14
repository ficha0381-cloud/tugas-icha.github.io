<?php
// Array buah
$buah = ['rambutan', 'apel', 'mangga', 'pir', 'jeruk'];

// 1. is_array()
if(is_array($buah)){
    echo "Variabel adalah array \n\n";
}

// 2. count()
$jumlah = count($buah);
echo "Jumlah buah: $jumlah \n\n";

// 3. sort() -> urutkan array
sort($buah);
echo "Array setelah diurutkan: \n";
foreach($buah as $b){
    echo "$b \n";
}
echo "\n";

// 4. shuffle() -> acak array
shuffle($buah);
echo "Array setelah diacak: \n";
foreach($buah as $b){
    echo "$b \n";
}
?>