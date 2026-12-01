// Filtres de la chronologie : on affiche seulement les événements
// qui correspondent à la période ET au type choisis.

const filtrePeriode = document.getElementById("filtre-periode");
const filtreType = document.getElementById("filtre-type");
const evenements = document.querySelectorAll(".evenement");
const compteur = document.getElementById("compteur");
const aucunResultat = document.getElementById("aucun-resultat");

function filtrer() {
    const periode = filtrePeriode.value;
    const type = filtreType.value;
    let nbAffiches = 0;

    evenements.forEach(function (evenement) {
        const bonnePeriode = periode === "tout" || evenement.dataset.periode === periode;
        const bonType = type === "tout" || evenement.dataset.type === type;

        if (bonnePeriode && bonType) {
            evenement.hidden = false;
            nbAffiches++;
        } else {
            evenement.hidden = true;
        }
    });

    compteur.textContent = nbAffiches + " événement(s) affiché(s) sur " + evenements.length + ".";
    aucunResultat.hidden = nbAffiches > 0;
}

filtrePeriode.addEventListener("change", filtrer);
filtreType.addEventListener("change", filtrer);

// Premier affichage du compteur au chargement de la page
filtrer();
