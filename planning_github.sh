#!/usr/bin/env bash
# Planning GitHub pour le Brief 2 · FloraDesk Admin
# Crée : labels, milestones J1 à J5, une issue par US et par tâche, et un Project (board).
# A lancer UNE SEULE FOIS depuis la racine du dépôt (sinon les issues sont créées en double).
# Prérequis : GitHub CLI (gh) installé et connecté : gh auth login

set -e

if ! command -v gh >/dev/null 2>&1; then
  echo "gh n'est pas installé. Sur Mac : brew install gh, puis gh auth login"
  exit 1
fi

REPO=$(gh repo view --json nameWithOwner -q .nameWithOwner)
echo "Dépôt : $REPO"

# ---------- Labels ----------
echo "Création des labels..."
gh label create "user-story" --color "1D76DB" --description "User story du brief" --force
gh label create "bonus"      --color "FBCA04" --description "User story bonus" --force
gh label create "tâche"      --color "0E8A16" --description "Tâche technique ou organisation" --force
gh label create "sécurité"   --color "B60205" --description "Requêtes préparées, htmlspecialchars, POST" --force
gh label create "livrable"   --color "5319E7" --description "README, rendu, présentation" --force

# ---------- Milestones ----------
echo "Création des milestones..."
J1="J1 · Structure, connexion et liste des plantes"
J2="J2 · Ajouter et modifier une plante"
J3="J3 · Sécurité, suppression, filtre et recherche"
J4="J4 · Commandes et tableau de bord"
J5="J5 · Finitions, README, présentation et rendu"

for M in "$J1" "$J2" "$J3" "$J4" "$J5"; do
  gh api "repos/$REPO/milestones" -f title="$M" >/dev/null 2>&1 || echo "  (milestone déjà existant : $M)"
done

# ---------- Fonction de création d'issue ----------
URLS=()
issue() {
  # $1 titre, $2 milestone, $3 labels, $4 corps
  local url
  url=$(gh issue create --title "$1" --milestone "$2" --label "$3" --body "$4")
  echo "  $url"
  URLS+=("$url")
}

echo "Création des issues..."

# ===== J1 =====
issue "Lire le brief et remplir le tableau des user stories" "$J1" "tâche" \
"- [ ] Lire le brief en entier
- [ ] Remplir le tableau : US / Page(s) / Tables utilisées / Action
- [ ] Noter les questions et les poser avant la fin de la journée"

issue "Veille : les 9 notions du brief (veille.md)" "$J1" "tâche" \
"- [ ] Une définition avec mes mots pour chaque notion
- [ ] Un exemple FloraDesk pour chaque notion
- [ ] Un test en PHP si possible
- [ ] Savoir l'expliquer en 30 secondes"

issue "Préparer le dépôt : docker-compose, database/, structure" "$J1" "tâche" \
"- [ ] docker-compose.yml à la racine
- [ ] database/schema.sql et database/data.sql du Brief 1
- [ ] La base se lance et se charge
- [ ] Structure : config.php, src/, includes/, index.php"

issue "Connexion PDO dans config.php" "$J1" "tâche" \
"- [ ] DSN, utilisateur, mot de passe
- [ ] PDO::ERRMODE_EXCEPTION
- [ ] PDO::FETCH_ASSOC
- [ ] try / catch : message simple et arrêt du script
- [ ] Test : « Connexion OK »"

issue "US1 · Voir les plantes" "$J1" "user-story" \
"En tant qu'employé·e, je veux voir la liste des plantes avec leur catégorie, leur prix et leur stock.

- [ ] Fonction dans src/ : plantes + nom de la catégorie, triées par nom
- [ ] Tableau HTML avec foreach
- [ ] htmlspecialchars sur chaque valeur
- [ ] Stock critique (stock <= seuil) mis en évidence
- [ ] Aucun SQL dans index.php"

# ===== J2 =====
issue "Fonctions d'accès : catégories, une plante, ajout, modification" "$J2" "tâche" \
"- [ ] src/categories.php : toutes les catégories triées par nom
- [ ] Une plante par id (fetch)
- [ ] Ajouter une plante
- [ ] Modifier une plante
- [ ] prepare + execute pour chaque donnée reçue"

issue "US3 · Ajouter une plante" "$J2" "user-story" \
"En tant qu'employé·e, je veux ajouter une nouvelle plante.

- [ ] Formulaire en POST, catégorie dans une liste déroulante chargée depuis la base
- [ ] Nom, prix, stock, seuil, catégorie obligatoires ; prix > 0 ; stock et seuil >= 0
- [ ] Validation dans une fonction réutilisable
- [ ] Erreurs : messages + valeurs conservées
- [ ] Succès : redirection + message affiché une seule fois"

issue "US4 · Modifier une plante" "$J2" "user-story" \
"En tant qu'employé·e, je veux modifier une plante.

- [ ] Lien « Modifier » avec l'id
- [ ] id vérifié, plante inexistante gérée proprement
- [ ] Formulaire pré-rempli, id dans un champ caché
- [ ] Mêmes règles de validation que l'ajout
- [ ] Redirection + message"

# ===== J3 =====
issue "Vérifier la sécurité de tout le code" "$J3" "sécurité" \
"- [ ] Chaque query( / prepare( : requête préparée si donnée utilisateur
- [ ] Chaque echo / <?= : htmlspecialchars
- [ ] Corriger et commit"

issue "US5 · Supprimer une plante" "$J3" "user-story,sécurité" \
"En tant que gérante, je veux supprimer une plante que nous ne vendons plus.

- [ ] Petit formulaire POST par ligne (pas de lien GET) + confirmation
- [ ] Page de traitement : refuse le GET, vérifie l'id
- [ ] Transaction : liens fournisseurs puis plante
- [ ] Plante déjà commandée : PDOException attrapée, rollBack, message clair
- [ ] Redirection + message"

issue "US2 · Filtrer et rechercher" "$J3" "user-story" \
"En tant qu'employé·e, je veux filtrer les plantes par catégorie et les rechercher par nom.

- [ ] Formulaire GET : catégories (depuis la base) + « Toutes » + champ texte
- [ ] Requête construite par conditions + paramètres
- [ ] LIKE avec les % dans la valeur du paramètre
- [ ] Filtre et recherche utilisables ensemble
- [ ] Valeurs gardées dans le formulaire"

issue "Tester les attaques" "$J3" "sécurité" \
"- [ ] Recherche ' OR 1=1 -- : rien de plus, aucune erreur
- [ ] Plante <script>alert(1)</script> : texte affiché, aucune alerte
- [ ] Page de suppression en GET : rien n'est supprimé
- [ ] Plante commandée : message clair, plante toujours là"

# ===== J4 =====
issue "US6 · Voir les commandes" "$J4" "user-story" \
"En tant qu'employé·e, je veux voir la liste des commandes.

- [ ] Requête testée dans phpMyAdmin : client (jointure), total (SUM en SQL)
- [ ] Plus récentes en premier
- [ ] Un total vérifié à la main
- [ ] Tableau : numéro, date, client, statut, total, lien « Détail »"

issue "US7 · Voir le détail d'une commande" "$J4" "user-story" \
"En tant qu'employé·e, je veux voir le détail d'une commande.

- [ ] id vérifié, commande inexistante gérée
- [ ] Informations du client
- [ ] Lignes : plante, quantité, prix unitaire, sous-total (SQL)
- [ ] Total calculé en SQL"

issue "US8 · Tableau de bord" "$J4" "user-story" \
"En tant que gérante, je veux un tableau de bord.

- [ ] Nombre de références, unités en stock, valeur du stock
- [ ] Chiffre d'affaires (commandes livrées), COALESCE(..., 0)
- [ ] Liste des plantes en stock critique
- [ ] Tout calculé en SQL, montants formatés avec number_format"

issue "Navigation : menu dans header.php" "$J4" "tâche" \
"- [ ] Menu : Tableau de bord · Plantes · Commandes
- [ ] Chaque page inclut header et footer"

issue "US9 · Prendre une commande (bonus)" "$J4" "user-story,bonus" \
"- [ ] Formulaire : client + plantes et quantités
- [ ] Validation : client existant, au moins une plante, quantités >= 1
- [ ] beginTransaction, commande, lastInsertId, lignes, baisse du stock
- [ ] Stock insuffisant : rollBack + message ; sinon commit"

issue "US10 · Pagination des plantes (bonus)" "$J4" "user-story,bonus" \
"- [ ] LIMIT / OFFSET
- [ ] Liens de pages
- [ ] Compatible avec le filtre et la recherche"

# ===== J5 =====
issue "Test complet depuis un dossier vide" "$J5" "livrable" \
"- [ ] Cloner le dépôt dans un nouveau dossier
- [ ] Suivre uniquement le README
- [ ] Tester chaque user story
- [ ] Corriger d'abord ce qui bloque l'installation"

issue "README complet" "$J5" "livrable" \
"- [ ] Le projet
- [ ] Installation pas à pas
- [ ] Fonctionnalités (✅ / ❌)
- [ ] Sécurité
- [ ] Captures d'écran"

issue "Rendu sur Simplonline avant 12h" "$J5" "livrable" \
"- [ ] Commit et push
- [ ] Vérifier sur GitHub que tous les fichiers sont là, y compris database/
- [ ] Déposer le lien avant 12h"

issue "Préparer la présentation et le quiz" "$J5" "livrable" \
"- [ ] 3 diapositives : introduction, planification, outils
- [ ] Scénario de démo
- [ ] 3 morceaux de code : connexion PDO, requête préparée, validation
- [ ] Répétition chronométrée (10 min)
- [ ] Relire veille.md"

# ---------- Project (board) ----------
echo ""
echo "Création du Project..."
if gh project list --owner @me >/dev/null 2>&1; then
  NUM=$(gh project create --owner @me --title "FloraDesk Admin · Brief 2" --format json -q .number)
  for U in "${URLS[@]}"; do
    gh project item-add "$NUM" --owner @me --url "$U" >/dev/null
  done
  echo "Project créé (n° $NUM) avec ${#URLS[@]} issues."
else
  echo "Pas d'accès aux Projects. Lancez : gh auth refresh -s project"
  echo "Les issues et milestones sont créés quand même."
fi

echo ""
echo "Terminé : ${#URLS[@]} issues créées dans $REPO."
