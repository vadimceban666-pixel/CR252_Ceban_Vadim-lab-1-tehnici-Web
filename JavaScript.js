function Okey() {
    let nume = document.getElementById("nume-utilizator").value;
    let prenume = document.getElementById("prenume-utilizator").value;

    if (nume === "" || prenume === "") {
        alert("Nu ai introdus numele si prenumele!");
        return; 
    }
    let mesajComplet = "Salut, " + prenume + " " + nume + "! Aici avem un site informativ despre cum sa mentii o viata sanatoasa , fa un click pe butoanele de mai sus:)";

    let afisaj = document.getElementById("rezultat-salut");
    afisaj.innerText = mesajComplet;
    afisaj.style.color = "black";
    afisaj.style.fontWeight = "bold";
}
function calculeazaIMC() {
   
    let g = document.getElementById("greutate").value;
    let h = document.getElementById("inaltime").value;
    let afisaj = document.getElementById("rezultat-imc");

    if (g === "" || h === "" || h <= 0) {
        alert("Nu ai introdus greutatea si înălțimea!");
        return;
    }

    let imc = g / (h * h);
    imc = imc.toFixed(1);

    let mesaj = "";
    let culoare = "";

    if (imc < 18.5) {
        mesaj = "IMC-ul tău este " + imc + " Subponderal";
        culoare = "#dff214";
    } else if (imc >= 18.5 && imc <= 24.9) {
        mesaj = "IMC-ul tău este " + imc + " Greutate normală";
        culoare = "#2ecc71";
    } else if (imc >= 25 && imc <= 29.9) {
        mesaj = "IMC-ul tău este " + imc + " Supraponderal";
        culoare = "#e67e22"; 
    } else {
        mesaj = "IMC-ul tău este " + imc + " Obezitate";
        culoare = "#e74c3c"; 
    }

    afisaj.innerText = mesaj;
    afisaj.style.backgroundColor = culoare;
    afisaj.style.color = "white";
}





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




function trimiteChestionar() {
    let raspunsuri = {};
    let valid = true;

    for (let i = 1; i <= 5; i++) {
        let q = document.querySelector('input[name="q' + i + '"]:checked');
        if (!q) {
            valid = false;
            break;
        }
        raspunsuri['q' + i] = q.value;
    }

    if (!valid) {
        alert("Te rugăm să răspunzi la toate cele 5 întrebări!");
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("raspuns-chestionar").innerHTML = this.responseText;
        }
    };

    xhttp.open("POST", "proceseaza_scor.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    let dataStr = Object.keys(raspunsuri).map(key => key + "=" + raspunsuri[key]).join("&");
    xhttp.send(dataStr);
}

// ... restul codului tău de mai sus (Okey, calculeazaIMC, etc.) ...

window.addEventListener('DOMContentLoaded', (event) => {
    var btnAjax = document.getElementById('ajax-button');
    
    if (btnAjax) {
        btnAjax.addEventListener('click', function() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'schimba_culoare.php', true);

            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    try {
                        var date = JSON.parse(xhr.responseText);
                        
                        // --- AICI ADAUGI CELE DOUĂ LINII NOI ---
                        document.body.style.backgroundColor = date.cod_culoare;
                        document.body.style.backgroundBlendMode = "multiply"; 
                        // --------------------------------------
                        
                        console.log("Culoare primită și aplicată peste fundal: " + date.cod_culoare);
                    } catch (e) {
                        console.error("Eroare la procesarea răspunsului: ", e);
                    }
                }
            };
            xhr.send();
        });
    }
});