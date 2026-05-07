<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?php echo "Activitate fizică"; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/avif" href="icon.avif">
</head>

<body class="activitate">

<div class="flex-container">
    <div class="flex-text">
        <h2><?php echo "Utilitatea activității fizice"; ?></h2>
        <?php 
        $paragrafe = [
            "Activitatea fizică reprezintă unul dintre cei mai importanți factori pentru menținerea sănătății. Prin practicarea regulată a sportului, corpul devine mai rezistent, mușchii se dezvoltă armonios, iar sistemul imunitar este întărit. Mișcarea ajută la o circulație mai bună a sângelui și la funcționarea corectă a inimii.",
            "Sportul are un rol esențial și pentru sănătatea mentală. Exercițiile fizice reduc stresul, îmbunătățesc starea de spirit și ajută la creșterea încrederii în sine. Persoanele active se concentrează mai bine, au mai multă energie și un somn mai odihnitor.",
            "Indiferent de vârstă, activitatea fizică trebuie să facă parte din viața fiecăruia. Fie că este vorba de fotbal, alergare, înot sau simple plimbări, sportul ne ajută să avem un stil de viață echilibrat și sănătos."
        ];

        foreach ($paragrafe as $text) {
            echo "<h3>$text</h3>";
        }
        ?>
    </div>

    <div class="flex-image">
        <img src="gif sport.gif" alt="Activitate fizică">
    </div>
</div>

<nav>
    <ul>
        <?php
        $navigatie = [
            'index.php' => 'Acasă',
            'alimentatie.php' => 'Alimentație',
            'activitate.php' => 'Activitate fizică',
            'sanatate-mentala.php' => 'Sănătate mentală',
            'prevenitie.php' => 'Prevenție'
        ];

        foreach ($navigatie as $link => $titlu) {
            echo "<li><a href=\"$link\">$titlu</a></li>";
        }
        ?>
    </ul>
</nav>

<nav>
</nav>

<section class="curiozitate-sectiune" style="
    text-align: center; 
    margin: 40px auto; 
    padding: 30px; 
    max-width: 700px;
    border-radius: 20px; 
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); 
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);">
    
    <h3 style="color: #ecf0f1; margin-bottom: 15px;">Curiozitati despre utilitatea spotului pentru sanatate 🧠✨</h3>
    
    <p id="mesaj-curiozitate" style="font-style: italic; font-size: 1.2em; min-height: 60px; margin-bottom: 20px; line-height: 1.5;">
        Apasă butonul pentru o informație uimitoare despre sport!
    </p>
    
    <button onclick="incarcaCuriozitate()" style="
        padding: 12px 30px; 
        background-color: #f39c12; 
        color: white; 
        border: none; 
        border-radius: 50px; 
        font-weight: bold;
        font-size: 1em;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);">
        Află ceva nou
    </button>
</section>

<div id="ball"></div>

<style>
#ball {
  width: 60px;
  height: 60px;
  background-image: url("https://upload.wikimedia.org/wikipedia/commons/7/7a/Basketball.png");
  background-size: cover;
  background-position: center;
  position: fixed;
}
</style>

<script>

function incarcaCuriozitate() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            
            document.getElementById("mesaj-curiozitate").innerHTML = this.responseText;
        }
    };
    xhttp.open("GET", "curiozitati.php", true);
    xhttp.send();
}


let x = 100;
let y = 100;
let dx = 4; 
let dy = 4;

function moveBall() {
  let ball = document.getElementById("ball");
  if(!ball) return;
  
  x += dx;
  y += dy;

  let width = window.innerWidth;
  let height = window.innerHeight;

  if (x + 50 > width || x < 0) dx = -dx;
  if (y + 50 > height || y < 0) dy = -dy;

  ball.style.left = x + "px";
  ball.style.top = y + "px";
}

setInterval(moveBall, 20);


</script>

</body>
</html>