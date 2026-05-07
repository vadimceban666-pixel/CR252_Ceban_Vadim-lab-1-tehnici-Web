<!DOCTYPE html>
<html lang="ro">
<head> 
    <meta charset="UTF-8">
    <title class="text-mental"><?php echo "Sănătate mentală"; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/avif" href="icon.avif">
</head>

<body class="mental">
  
    <h1 class="text-mental"><?php echo "Sănătate mentală"; ?></h1>
    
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

            foreach ($pagini as $fisier => $nume) {
                echo "<li><a href=\"$fisier\">$nume</a></li>";
            }
            ?>
        </ul>
    </nav>

    <section>
        <h2 class="text-mental"><?php echo "🌿 Sănătatea mentală – grădina din interiorul nostru"; ?></h2>

        <p class="text-mental">
            Mintea noastră seamănă cu o grădină. Gândurile sunt semințe, emoțiile sunt ploaia,
            iar obiceiurile sunt lumina soarelui. Dacă avem grijă de ele, în interiorul nostru
            înfloresc liniștea, încrederea și bucuria.
        </p>

        <p class="text-mental">
            Sănătatea mentală nu înseamnă să fim mereu fericiți, ci să știm să ne ascultăm pe noi înșine.
            Este curajul de a spune „nu pot astăzi”, dar și puterea de a încerca din nou mâine.
            Fiecare om are zile senine și zile cu nori, iar acest lucru este normal.
        </p>

        <h3 class="text-mental">Ce ne ajută să ne simțim mai bine:</h3>
        <ul>
            <?php
            $sfaturi_pozitive = [
                "Să vorbim cu cineva de încredere",
                "Să petrecem timp în natură",
                "Să ne odihnim suficient",
                "Să facem activități care ne aduc bucurie",
                "Să avem grijă de corpul nostru"
            ];

            foreach ($sfaturi_pozitive as $sfat) {
                echo "<li class=\"text-mental\">$sfat</li>";
            }
            ?>
        </ul>

        <h3 class="text-mental">Semne de alarmă (când e nevoie de sprijin):</h3>
        <ul>
            <?php
            $semne_alarma = [
                "Paranoia, senzația că auzi voci sau ai halucinații",
                "Sentimentul de ratare",
                "Modificări extreme în starea de spirit",
                "Izolare de familie, prieteni sau activități",
                "Oboseală, nivel scăzut al energiei sau probleme cu somnul",
                "Sentimente de furie, ostilitate, violență",
                "Schimbări bruște ale dispoziției"
            ];

            foreach ($semne_alarma as $semn) {
                echo "<li class=\"text-mental\">$semn</li>";
            }
            ?>
        </ul>

        <p>
            <a href="https://youtu.be/IY2y6kH745A" target="_blank">
                Apasă aici pentru a vedea un video informativ care te va ajuta să ai o sănătate mentală mai bună
            </a>
        </p>
    </section>

    <section class="cautare-sectiune" style="margin: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 10px; background: rgba(255,255,255,0.1);">
        <h3 class="text-mental">Introdu un termen care influenteaza sanatatea mentala</h3>
        <input type="text" id="cauta-termen" onkeyup="cautareLive()" placeholder="Scrie un termen (ex: somn, sport, stres)..." style="padding: 10px; width: 80%; border-radius: 5px; border: 1px solid #ccc;">
        <div id="rezultate-dictionar" style="margin-top: 20px; padding: 15px; border-radius: 5px; background-color: rgba(255,255,255,0.8); min-height: 20px; color: black;"></div>
    </section>

    <div class="heart">❤️</div>

    <style>
    .heart {
        font-size: 80px;
        text-align: center;
        margin-top: 100px;
        animation: beat 1s infinite;
    }

    @keyframes beat {
        0% { transform: scale(1); }
        25% { transform: scale(1.2); }
        50% { transform: scale(1); }
        75% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    </style>

   <script>
    function cautareLive() {
        var input = document.getElementById("cauta-termen").value;
        var rezultateDiv = document.getElementById("rezultate-dictionar");

        if (input.length == 0) {
            rezultateDiv.innerHTML = "";
            return;
        }

        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                rezultateDiv.innerHTML = this.responseText;
            }
        };
        xhttp.open("GET", "dictionar.php?q=" + encodeURIComponent(input), true);
        xhttp.send();
    }
</script>
</body>
</html>