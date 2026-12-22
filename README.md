# 🌿 FloraDesk — Gestion de Pépinière & Météo Agricole

## 📌 Description du projet

FloraDesk est une application web Front-End responsive développée en **JavaScript Vanilla** (sans framework) pour digitaliser la gestion de l'inventaire de la pépinière FloraDesk (plantes ornementales, aromatiques et fruitières).

Les données initiales des plantes sont chargées depuis un fichier JSON local (`plants.json`) puis gérées en mémoire. L'application consomme l'API météo publique **Open-Meteo** pour afficher la météo de la pépinière selon la ville choisie.

- 🔗 **Application en ligne :** [https://github.com/Fertaqfatimaezzahra/SC-FloraDesk-Nursery-Management-Agricultural-Weather](#)
- 📋 **Tableau de suivi (Jira / GitHub Projects) :** [https://github.com/users/Fertaqfatimaezzahra/projects/5](#)

---

## ✨ Fonctionnalités

### 📊 Tableau de bord & KPIs
- Nombre total de références (espèces en stock)
- Quantité globale d'unités en stock
- Valeur financière totale de l'inventaire (en DH)
- Calcul dynamique avec `reduce` et `filter`

### 🌦️ Widget Météo par ville
- Sélection ou saisie d'une ville (Rabat, Agadir, Casablanca, Marrakech…)
- Affichage de la température, du vent / des précipitations
- Conseil d'entretien selon la météo (ex. « Risque de pluie : réduire l'arrosage extérieur »)
- Loader pendant le chargement et message d'erreur clair (réseau / ville introuvable)

### 🪴 Gestion de l'inventaire (CRUD)
- Chargement initial depuis `plants.json`
- Grille responsive de cartes, sans rechargement de page
- **Ajout** via un formulaire accessible validé par Regex
- **Modification** avec formulaire / modale pré-rempli
- **Suppression** avec confirmation préalable
- Badge **« Stock critique »** lorsque la quantité est ≤ 5

### 🔎 Recherche, Filtrage & Tri
- Recherche dynamique par nom commun ou scientifique
- Filtrage par catégorie (Plante d'intérieur, Aromatique, Arbre fruitier, Succulente…)
- Tri par nom (A-Z / Z-A), prix (croissant / décroissant) et quantité
- Empty state lorsque l'inventaire est vide ou qu'aucun résultat ne correspond

### ⭐ Bonus
- [ ] Persistance avec `localStorage` (inventaire + dernière ville)
- [ ] Déploiement en ligne
- [ ] Suivi d'arrosage / vente rapide / export CSV

---

## 🛠️ Technologies utilisées

- **HTML5** sémantique
- **CSS3** / **Tailwind CSS** (Flexbox, CSS Grid, variables CSS)
- **JavaScript Vanilla (ES6+)** : `fetch`, `async/await`, `map`, `filter`, `reduce`, `find`, `sort`, Regex
- **API Open-Meteo** : Geocoding API + Forecast API (sans clé API)
- **Git / GitHub** — commits conventionnels
- **Jira / GitHub Projects** — suivi Agile

---

## 📸 Captures d'écran

### Desktop (1440px)
![Desktop](./screenshots/desktop.png)

### Tablette (768px)
![Tablette](./screenshots/tablet.png)

### Mobile (375px)
![Mobile](./screenshots/mobile.png)

---

## 🚀 Instructions de lancement

1. Cloner le dépôt :
   ```bash
   git clone https://github.com/<votre-username>/floradesk.git
   ```
2. Ouvrir le dossier du projet :
   ```bash
   cd floradesk
   ```
3. Lancer le projet avec un serveur local (nécessaire pour charger `plants.json` via `fetch`) :
   - Avec l'extension **Live Server** de VS Code : clic droit sur `index.html` → *Open with Live Server*
4. Ouvrir l'application dans le navigateur.

---

## 👤 Auteur

**Nom Prénom** — YouCode 2026-2027