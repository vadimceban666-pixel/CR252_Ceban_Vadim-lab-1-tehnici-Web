<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Sănătatea</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/avif" href="icon.avif">
</head>

<body class="index">

    <h1 class="main-title">
        Sănătatea și cum să ai un stil de viață sănătos
    </h1>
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
<button id="ajax-button">Schimbă culoarea</button>
    <section class="text-Java">
        <h3>Introdu numele si prenumele:</h3>
        
        <input type="text" id="nume-utilizator" placeholder="Numele de familie">
        <input type="text" id="prenume-utilizator" placeholder="Prenumele">
        
        <br><br>
        
        <button onclick="Okey()">OK</button>

        <p id="rezultat-salut" style="font-size: 1.2em; margin-top: 15px;"></p>
    </section>

    <script src="JavaScript.js"></script>





    <section id="chestionar-sanatate" style="text-align: center; margin: 40px auto; padding: 30px; max-width: 650px; border-radius: 20px; background: #ffffff; border: 2px solid #3498db; box-shadow: 0 8px 15px rgba(0,0,0,0.1);">
    <h3 style="color: #2980b9;">📋 Evaluare a nivelului de sanatate</h3>
    
    <div style="text-align: left; margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 10px;">
      
        <p><strong>1. Câtă apă ai băut astăzi?</strong></p>
        <input type="radio" name="q1" value="0"> Sub 1 litru <br>
        <input type="radio" name="q1" value="1"> 1 - 2 litri <br>
        <input type="radio" name="q1" value="2"> Peste 2 litri <br>
        
     
        <p><strong>2. Ai mâncat fructe sau legume la mesele principale?</strong></p>
        <input type="radio" name="q2" value="0"> Deloc <br>
        <input type="radio" name="q2" value="1"> Puțin <br>
        <input type="radio" name="q2" value="2"> Da, la fiecare masă <br>

       
        <p><strong>3. Câte ore ai dormit azi-noapte?</strong></p>
        <input type="radio" name="q3" value="0"> Sub 6 ore <br>
        <input type="radio" name="q3" value="1"> 6 - 7 ore <br>
        <input type="radio" name="q3" value="2"> 8 ore sau mai mult <br>

      
        <p><strong>4. Cât timp ai alocat mișcării/sportului azi?</strong></p>
        <input type="radio" name="q4" value="0"> Deloc <br>
        <input type="radio" name="q4" value="1"> 15 - 30 minute <br>
        <input type="radio" name="q4" value="2"> Peste 30 minute <br>

        <p><strong>5. Cum ți-ai descrie nivelul de stres de acum?</strong></p>
        <input type="radio" name="q5" value="2"> Scăzut / Relaxat <br>
        <input type="radio" name="q5" value="1"> Moderat <br>
        <input type="radio" name="q5" value="0"> Ridicat <br>
    </div>

    <button onclick="trimiteChestionar()" style="padding: 12px 30px; background-color: #3498db; color: white; border: none; border-radius: 50px; cursor: pointer; font-weight: bold;">
        Vezi Rezultatul
    </button>

    <div id="raspuns-chestionar" style="margin-top: 20px; font-weight: bold; font-size: 1.1em;"></div>
</section>


</body>
</html>