<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $scor = 0;
    for ($i = 1; $i <= 5; $i++) {
        $scor += isset($_POST["q$i"]) ? (int)$_POST["q$i"] : 0;
    }

    echo "Scorul tău de sănătate: <strong>$scor / 10</strong><br><br>";

    if ($scor >= 8) {
        echo "<span style='color: #2ecc71;'>👑 Ești un model de urmat! Stilul tău de viață este extrem de sănătos.</span>";
    } elseif ($scor >= 5) {
        echo "<span style='color: #f39c12;'>👍 Destul de bine, dar echilibrul tău poate fi îmbunătățit.</span>";
    } else {
        echo "<span style='color: #e74c3c;'>⚠️ Corpul tău îți cere ajutorul! Încearcă să faci mici schimbări începând de azi.</span>";
    }
}
?>