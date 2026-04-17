// Ce script change automatiquement le titre et le logo de l'onglet
document.title = "AS Esthetic : institut de beauté";

var link = document.querySelector("link[rel~='icon']");
if (!link) {
    link = document.createElement('link');
    link.rel = 'icon';
    document.getElementsByTagName('head')[0].appendChild(link);
}
// Le chemin vers ton logo (ajuste si besoin)
link.href = '/1x/Plan de travail 1.png';