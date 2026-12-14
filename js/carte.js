// Carte interactive avec la bibliothèque Leaflet.
// Les lieux sont écrits dans le HTML (liste .lieu) : on lit leurs coordonnées
// et on place un marqueur pour chacun.

// 1. On crée la carte dans la div #carte, centrée sur la région, avec un zoom de 8.
const carte = L.map("carte").setView([31.6, 34.9], 8);

// 2. On ajoute le fond de carte OpenStreetMap (les "tuiles" = les images de la carte).
L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 18,
    attribution: '&copy; contributeurs <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(carte);

// 3. Pour chaque lieu de la liste, on crée un marqueur.
const lieux = document.querySelectorAll(".lieu");

lieux.forEach(function (lieu) {
    // Les coordonnées sont dans data-lat et data-lng (du texte, qu'on transforme en nombre).
    const latitude = parseFloat(lieu.dataset.lat);
    const longitude = parseFloat(lieu.dataset.lng);

    // Le titre (h3) sert d'infobulle, le titre + le texte servent de fenêtre (popup).
    const titre = lieu.querySelector("h3").textContent;
    const texte = lieu.querySelector("p").textContent;

    // Par défaut, l'épingle est posée sur le vrai lieu.
    let positionEpingle = [latitude, longitude];

    // Cas spécial (Rafah et Kerem Shalom, trop proches) : si le lieu a data-epingle-lat,
    // on pose l'épingle un peu plus loin, et on la relie au vrai lieu.
    if (lieu.dataset.epingleLat) {
        positionEpingle = [parseFloat(lieu.dataset.epingleLat), parseFloat(lieu.dataset.epingleLng)];

        // Un petit point bleu sur la position exacte (on ne peut pas cliquer dessus)
        L.circleMarker([latitude, longitude], { radius: 4, color: "#00689D", fillOpacity: 1, interactive: false }).addTo(carte);

        // Un trait en pointillés entre l'épingle et le point exact
        L.polyline([positionEpingle, [latitude, longitude]], { color: "#00689D", weight: 2, dashArray: "4 4", interactive: false }).addTo(carte);
    }

    const marqueur = L.marker(positionEpingle, { title: titre, alt: titre }).addTo(carte);
    marqueur.bindPopup("<strong>" + titre + "</strong><br>" + texte);
});
