<?php
$cuaca_cerah = true;

if ($cuaca_cerah) {
    echo "saya akan berolahraga di luar rumah.";
}
?>


<br>
<br>


<?php
$cuaca_cerah = false;

if (!$cuaca_cerah) {
    echo "maka saya akan berolahraga di dalam rumah.";
}
?>


<br>
<br>


<?php
$kondisiCuaca = "hujan";

if ($kondisiCuaca == "hujan") {
    echo "saya akan membawa payung.";
} else {
    echo "saya akan tetap beraktivitas seperti biasa.";
}
?>


<br>
<br>


<?php
$kondisiCuaca = "panas";

if ($kondisiCuaca == "sangat panas") {
    echo "Saya akan memakai topi dan minum lebih banyak air.";
}
elseif ($kondisiCuaca == "panas") {
    echo "Saya akan mencari tempat yang teduh.";
}
elseif ($kondisiCuaca == "cerah") {
    echo "Saya bisa melakukan aktivitas di luar rumah.";
}
elseif ($kondisiCuaca == "mendung") {
    echo "Saya akan tetap bersiap membawa payung.";
}
elseif ($kondisiCuaca == "hujan") {
    echo "Saya akan menggunakan payung atau jas hujan.";
}
elseif ($kondisiCuaca == "sangat dingin") {
    echo "Saya akan memakai jaket tebal.";
}
else {
    echo "Kondisi cuaca tidak diketahui, saya akan mengecek prakiraan cuaca terlebih dahulu.";
}
?>


<br>
<br>


<?php
$waktu = "pagi";
$kondisiCuaca = "cerah";

if ($waktu == "pagi") {

    if ($kondisiCuaca == "cerah") {
        echo "Saya akan berolahraga pagi.";
    }
    elseif ($kondisiCuaca == "mendung") {
        echo "Saya akan tetap berolahraga tetapi membawa payung.";
    }
    elseif ($kondisiCuaca == "hujan") {
        echo "Saya akan berolahraga di dalam rumah.";
    }
    else {
        echo "Kondisi cuaca tidak dikenali.";
    }

}
elseif ($waktu == "sore") {

    if ($kondisiCuaca == "cerah") {
        echo "Saya akan berjalan-jalan di luar rumah.";
    }
    elseif ($kondisiCuaca == "mendung") {
        echo "Saya akan tetap keluar tetapi lebih berhati-hati.";
    }
    elseif ($kondisiCuaca == "hujan") {
        echo "Saya akan tetap berada di rumah.";
    }
    else {
        echo "Kondisi cuaca tidak dikenali.";
    }

}
else {
    echo "Waktu tidak dikenali.";
}
?>


<br>
<br>


<?php
$kondisiCuaca = "cerah";
$kegiatan = "olahraga";

if ($kondisiCuaca == "cerah" && $kegiatan == "olahraga") {
    echo "Saya akan berolahraga di luar rumah.";
}
elseif ($kondisiCuaca == "cerah" && $kegiatan == "belajar") {
    echo "Saya akan belajar di teras rumah.";
}
elseif ($kondisiCuaca == "hujan" && $kegiatan == "pergi ke sekolah") {
    echo "Saya akan membawa payung.";
}
elseif ($kondisiCuaca == "hujan" && $kegiatan == "bermain") {
    echo "Saya akan bermain di dalam rumah.";
}
else {
    echo "Kegiatan dapat disesuaikan dengan kondisi cuaca.";
}
?>


<br>
<br>


<?php
$kondisiCuaca = "hujan";
$kegiatan = "bepergian";

if ($kondisiCuaca == "hujan" || $kegiatan == "bepergian jauh") {
    echo "Saya akan membawa payung.";
}
elseif ($kondisiCuaca == "panas" || $kegiatan == "olahraga") {
    echo "Saya akan membawa air minum.";
}
elseif ($kondisiCuaca == "dingin" || $kegiatan == "di luar rumah lama") {
    echo "Saya akan memakai jaket.";
}
?>