<?php
$curiozitati = [
    "Sportul crește volumul hipocampului, partea din creier responsabilă pentru memoria pe termen lung.",
    "Doar 20 de minute de mișcare pot îmbunătăți concentrarea imediată mai eficient decât o ceașcă de cafea.",
    "Activitatea fizică stimulează neurogeneza, adică procesul de creare a unor noi celule nervoase.",
    "Mușchii produc molecule numite 'proteine de speranță' care ajută creierul să fie mai rezistent la stres.",
    "Exercițiile fizice regulate pot reduce riscul de declin cognitiv cu până la 30% la vârsta adultă.",
    "Sportul în echipă dezvoltă inteligența socială și capacitatea de a rezolva probleme complexe sub presiune."
];
$indexAleatoriu = array_rand($curiozitati);
echo $curiozitati[$indexAleatoriu];
?>