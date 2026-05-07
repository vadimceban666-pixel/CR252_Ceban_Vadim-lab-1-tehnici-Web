<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?php echo "Factori nocivi"; ?></title>

    <link rel="stylesheet" href="style.css">

   <link rel="icon" type="image/avif" href="icon.avif">
</head>

<body class="nocivi">

<h1><?php echo "Factori nocivi pentru sănătate"; ?></h1>

<nav>
    <ul class="small">
        <?php
        $navigatie = [
            'index.php' => 'Acasă',
            'alimentatie.php' => 'Alimentație',
            'activitate.php' => 'Activitate fizică',
            'sanatate-mentala.php' => 'Sănătate mentală',
            'prevenitie.php' => 'Prevenție'
        ];

        foreach ($navigatie as $url => $nume) {
            echo "<li><a href=\"$url\">$nume</a></li>";
        }
        ?>
    </ul>
</nav>

<p class="white-text">
Igiena personală, controalele medicale regulate și evitarea obiceiurilor nocive ajută la menținerea sănătății.
Consumul de droguri, fumatul și alcoolul afectează grav sănătatea fizică și mentală a oamenilor.
Aceste obiceiuri pot provoca boli grave, dependență și chiar moarte prematură.
</p>

<p class="white-text">
Fumatul este una dintre principalele cauze de îmbolnăvire la nivel mondial. Tutunul conține mii de substanțe
chimice toxice, dintre care multe sunt cancerigene. Fumatul poate provoca cancer pulmonar, boli de inimă,
accident vascular cerebral și boli respiratorii cronice.
</p>

<p class="white-text">
Consumul excesiv de alcool afectează ficatul, creierul și sistemul cardiovascular. Poate duce la ciroză hepatică,
hipertensiune și tulburări mintale. În timp, poate crea dependență și distruge viața socială și familială.
</p>

<p class="white-text">
Drogurile sunt extrem de periculoase deoarece afectează direct creierul și sistemul nervos.
Ele pot provoca halucinații, pierderea controlului și tulburări psihice severe.
</p>

<p class="white-text">
În concluzie, fumatul, alcoolul și drogurile reprezintă factori majori de risc pentru sănătate.
Evitarea acestor obiceiuri contribuie la o viață mai lungă și mai sănătoasă.
</p>

<h2 class="white-text decese-titlu">
<?php echo "Decese anuale cauzate de fumat, alcool și droguri"; ?>
</h2>

<table>
    <tr>
        <th>Cauză</th>
        <th>Număr de decese/an</th>
        <th>Domeniu (Global)</th>
    </tr>
    <?php
    $statistici = [
        ["Fumat / consum de tutun", "~8 milioane", "Global"],
        ["Alcool", "~2,6–3 milioane", "Global"],
        ["Droguri – substanțe psihoactive", "~600 000", "Global"]
    ];

    foreach ($statistici as $rand) {
        echo "<tr>";
        echo "<td class=\"white-text\"><strong>{$rand[0]}</strong></td>";
        echo "<td class=\"white-text\">{$rand[1]}</td>";
        echo "<td class=\"white-text\">{$rand[2]}</td>";
        echo "</tr>";
    }
    ?>
</table>

<div class="cigarette">
  <img src="Tigara.png" class="cig-img">
  <div class="smoke"></div>
  <div class="smoke"></div>
  <div class="smoke"></div>
</div>

<p><?php echo "Fumatul dăunează grav sănătății"; ?> </p>

<style>
.cigarette {
  position: relative;
  width: 170px;
  margin: 50px;
}

.smoke {
  position: absolute;
  bottom: 45px;  
  left: 27px;    
  width: 12px;
  height: 14px;
  background: gray;
  border-radius: 50%;
  opacity: 0.7;
  animation: rise 2s infinite;
}

.smoke:nth-child(3) {
  animation-delay: 1s;
}
.smoke:nth-child(4) {
  animation-delay: 2s;
}

@keyframes rise {
  0% {
    transform: translateY(0) scale(1);
    opacity: 0.7;
  }
  100% {
    transform: translateY(-100px) scale(2);
    opacity: 0;
  }
}
</style>

</body>
</html>