<?php
if (isset($_GET["q"])) {
    $q = strtolower($_GET["q"]);
    
    $articole = [
        "somn" => "<h3>🌙 Somnul</h3><p>Somnul este pilonul central al echilibrului psihic, acționând ca un sistem de „mentenanță” pentru creier. În timpul odihnei, mintea procesează emoțiile și consolidează memoria, transformând experiențele zilei în învățare. O noapte pierdută nu aduce doar oboseală fizică, ci și o stare de „ceață mentală”, iritabilitate crescută și dificultăți de concentrare. Pe termen lung, somnul insuficient devine un factor de risc major pentru anxietate și depresie, deoarece privează creierul de capacitatea sa naturală de a se curăța de toxine și de a regla răspunsul la stres.</p>",
        
        "sport" => "<h3>🏃 Activitatea Fizică</h3><p>Sportul reprezintă unul dintre cele mai eficiente „medicamente” naturale pentru minte, având capacitatea de a reduce stresul și anxietate prin eliberarea de endorfine și serotonină. Această descărcare de substanțe chimice în creier nu doar că îmbunătățește imediat starea de spirit, dar ajută și la reglarea somnului, oferind o claritate mentală mai bună. Chiar și o activitate fizică moderată, precum o plimbare zilnică, contribuie la creșterea încrederii în sine și la dezvoltarea rezilienței emoționale în fața provocărilor cotidiene. Pe termen lung, mișcarea constantă protejează funcțiile cognitive și acționează ca un scut împotriva declinului mental, menținând creierul activ și sănătos.</p>",
        
        "stres" => "<h3>⚖️ Stresul</h3><p>Stresul este reacția naturală a organismului la provocări sau amenințări, însă atunci când devine cronic, acesta afectează profund echilibrul mental. O stare de tensiune prelungită menține corpul într-o alertă constantă, epuizând resursele cognitive și ducând la dificultăți de concentrare, pierderi de memorie și o stare de iritabilitate persistentă. Netratat, stresul cronic modifică modul în care creierul procesează emoțiile, fiind unul dintre principalii factori care contribuie la apariția anxietății și a epuizării emoționale (burnout). Gestionarea eficientă a acestuia prin tehnici de relaxare și stabilirea unor limite sănătoase este esențială pentru a preveni degradarea stării de bine și pentru a menține claritatea mentală.</p>",
        
        "relatii" => "<h3>🤝 Relațiile Sociale</h3><p>Oamenii sunt ființe sociale prin natura lor, iar conexiunile autentice cu ceilalți funcționează ca un scut protector împotriva stresului și a problemelor emoționale. Relațiile sănătoase cu familia, prietenii sau comunitatea oferă un sentiment de apartenență și siguranță, elemente esențiale pentru stima de sine. Schimbul de idei, sprijinul reciproc în momente dificile și simplul fapt de a fi ascultat reduc semnificativ riscul de izolare și depresie. În absența acestor legături, singurătatea poate deveni un factor de risc major, afectând atât claritatea mentală, cât și sănătatea fizică, motiv pentru care menținerea unui cerc social activ este o investiție vitală în starea noastră de bine.</p>",
        
        "genetica" => "<h3>🧬 Factorii genetici și istoricul personal</h3><p>Sănătatea mentală are și o componentă biologică. Predispoziția genetică poate face ca anumite persoane să fie mai sensibile la factorii de stres externi. De asemenea, experiențele din copilărie și traumele trecute modelează modul în care creierul nostru reacționează la provocări la vârsta adultă.</p>",
        
        "mediul" => "<h3>🌳 Mediul inconjurator</h3><p>Expunerea la lumina naturală și timpul petrecut în spații verzi reduc nivelul de cortizol (hormonul stresului). Lumina soarelui ajută la reglarea ritmului circadian și la producția de vitamina D, esențială pentru prevenirea tulburărilor afective sezoniere. Chiar și designul spațiului în care locuiești sau lucrezi — ordinea, culorile și prezența plantelor — îți poate influența nivelul de liniște interioară.</p>"
    ];

    $gasit = false;
    foreach ($articole as $cheie => $continut) {
        if (strpos($cheie, $q) !== false && $q !== "") {
            echo "<div style='background: #e3f2fd; padding: 15px; border-left: 5px solid #2196f3; color: black;'>$continut</div>";
            $gasit = true;
        }
    }
    
    if (!$gasit && $q !== "") { 
        echo "<p style='color: gray;'>Nu am găsit rezultate. Încearcă: somn, sport, stres, relatii, genetica sau mediul.</p>"; 
    }
}
?>