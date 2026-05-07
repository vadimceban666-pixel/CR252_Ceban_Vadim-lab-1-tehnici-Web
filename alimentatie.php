<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?php echo "Alimentație Sănătoasă"; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/avif" href="icon.avif">
</head>

<body class="alimentatie">

    <h1 class="main-title"><?php echo "Alimentație Sănătoasă"; ?></h1>

    <nav>
        <ul>
            <?php
            $pagini = [
                'index.php' => 'Acasă',
                'alimentatie.php' => 'Alimentație',
                'activitate.php' => 'Activitate fizică',
                'sanatate-mentala.php' => 'Sănătate mentală',
                'prevenitie.php' => 'Prevenție'
            ];

            foreach ($pagini as $url => $nume) {
                echo "<li><a href=\"$url\">$nume</a></li>";
            }
            ?>
        </ul>
    </nav>

    <main class="section-box">
        <h2><?php echo "Esența unei vieți echilibrate"; ?></h2>
        
        <p>
            O alimentație corectă este esențială pentru sănătatea noastră, pentru creșterea armonioasă și pentru buna funcționare a organismului. 
            Aceasta presupune consumul echilibrat de nutrienți, vitamine și minerale, astfel încât corpul să primească tot ce are nevoie pentru energie, regenerare și protecție împotriva bolilor.
        </p>

        <p>
            O alimentație sănătoasă include o varietate de alimente din toate grupele: legume și fructe proaspete, cereale integrale, proteine (carne slabă, pește, ouă, leguminoase) și produse lactate.
        </p>

        <h3>Sfaturi practice pentru o dietă mai bună:</h3>
        <ul>
            <li><strong>Hidratarea:</strong> Bea cel puțin 2 litri de apă pe zi pentru a elimina toxinele.</li>
            <li><strong>Varietatea:</strong> Încearcă să ai cât mai multe culori în farfurie (legume verzi, roșii, galbene).</li>
            <li><strong>Moderarea:</strong> Evită consumul excesiv de zahăr, sare și grăsimi saturate.</li>
            <li><strong>Mese regulate:</strong> Încearcă să nu sari peste micul dejun și să ai ore fixe pentru masă.</li>
        </ul>

        <p>
            Este important de reținut că ceea ce mâncăm nu ne influențează doar greutatea, ci și starea de spirit și nivelul de energie pe parcursul întregii zile.
        </p>
    </main>

<section class="section-box" style="margin-top: 20px; text-align: center;">
    <h3><?php echo "Calculator a Indicelui de masa corporala:"; ?></h3>
    
    <label>Introdu greutatea in kg:</label>
    <input type="number" id="greutate" placeholder="Ex: 70">
    
    <br><br>
    
    <label>Introdu înălțimea în metri:</label>
    <input type="number" id="inaltime" step="0.01" placeholder="Ex: 1.75">
    
    <br><br>
    
    <button onclick="calculeazaIMC()">Calculează IMC</button>

    <div id="rezultat-imc"></div>
</section>

<?php 
if (file_exists('JavaScript.js')) {
    echo '<script src="JavaScript.js"></script>';
}
?>

    <button onclick="anim()">Apasă-mă</button>

<script>
function anim() {
  let btn = document.querySelector("button");
  btn.style.transform = "scale(1.2)";
  
  setTimeout(() => {
    btn.style.transform = "scale(1)";
  }, 200);
}
</script>

<style>
button {
  transition: 0.2s;
}
</style>

</body>
</html>