# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU003330|
| **Nom et prénom** |Ranadison Vatosoa|
| **Date** |22/12/26|
| **Durée réelle** |4|
| **Dépôt public** |https://github.com/Vats0528/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** |windows/php8.5|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|1/4| 1 |remplissage des trous|j'ai pas vu le trou dans 1.3 et ca a fait une erreur|j'ai mis exec a la ligne mentionnee avec l'erreur affichee par php init.php|
|1/4| 2 |remplir les trous et mettre une boucle pour pouvoir differencier les pastilles de couleur| | |
|2| 3 |faire marcher le formulaire avrc toutes les verifications|la verification des dates|j'ai fait une fonction|
|1/3| 4 |dynamisqer detail.php| | |
|1/4| 5 | header et footer| | |
|1/2| 6 |experience:injection sql et faille xss| | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
            -la premiere fois elle se cree normalement mais la 2e fois rien car le fichier existe deja et les instruction a l'interieur ont deja ete faite
            - `PDO::ERRMODE_EXCEPTION` elle permet d'afficher les erreurs 
            -sqlite n'est pas versionnee car c'est un binaire et non un texte, en plus il est dans gitignore

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : 
            -<?= ... ?> c'est pour lorque on ecrit en php et <?php echo ... ?> c'est pour afficher une variable en php
            -int devant $eq['id'] c'est une double verification pour que ca soit exactement un int et non un autre type

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : apres l'actualisation d'un enregistrement, on voit la liste, non c'est pas pareil sans redirection

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : je pense a peu pres une 15taine etait pareil.Include inclus un fichier mais require ne marche pas si le fichier n'est pas la 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |ca dit veuillez renseigner ce champ|oui|
| E-mail invalide |veuillez inclure @|oui|
| Retour antérieur à la sortie |Le retour prévu ne peut pas précéder la date de sortie.
|oui|
| Prêt valide : prêt enregistré, état de l'équipement modifié |affichage de la liste|oui|
| Actualisation (F5) après enregistrement |rien| |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |L'équipement choisi n'est pas disponible.
 |oui|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :"SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";
- **Recherche normale** (valeur saisie et résultat) : valeur saisi= cam, resultat=camera
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference. Resultat = tout les equipements s'affiche
- **Correction appliquée** (copiez la ligne de code) :SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'
- **Résultat après correction** :Aucun équipement trouvé.


### Expérience B : faille XSS

- **Ligne de code sans échappement** :<?= $pret['emprunteur'] ?>  
- **Valeur enregistrée** :`<script>alert('XSS')</script>
- **Comportement observé dans la page** : c'est ecrit javascript de http://localhost:8000 xss
- **Explication** :le navigateur l'a enregistree comme ca dans la base dcp lorque on affiche le navigateur croit que c'est un script
- **Correction appliquée et résultat** :<?= e($pret['emprunteur']) ?>, resultat: ceci devient un nom normal <script>alert('XSS')</script>  et ca redirige vers les details

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :partie 2, niveau1
- **Essai seul avant le prompt** (durée, résultat) :10mn, erreur
- **Prompt envoyé** : corrige ma boucle pour afficher les pastille de couleur
- **Réponse retenue** (résumé) :pas de if/else mais directement si etat=== dispo par exemple on affiche ce span, et pareil pour les autres
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) : pas besoin de if/else, on peut juste comparer un par un

### Échange n° 2

- **Partie / niveau** :partie 3/ niveau 2
- **Essai seul avant le prompt** : j'arrivais pas a verifir les dates correctement et j'ai pas fait de transaction pour le pret et l'etat de l'equipement
- **Prompt envoyé** : dis moi ce qui manque pour faire fonctionner ce formulaire
- **Réponse retenue** :faire une fonction dateValide et il fait que le insert et le update soit une transaction
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :B
- **Démarche suivie** : ajout d'un champ designation et d'une liste etat en GET avec une requete preparee
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :pas de recherche par reference et la recherche est sensible aux accents

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> get c'est pour recuperer les donnees et post c'est pour inserer ou modifier les donnees

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> pour eviter les injection sql, les donnees ne sont jamais lu comme du sql

**3. Rôle de `htmlspecialchars`, et faille évitée**

> ca affiche le code comme du texte donc ca evite les faille xss

**4. Pourquoi rediriger après un POST réussi ?**

> pour ne pas enregistrer 2 fois si on actualise la page

**5. Différence entre `include` et `require`**

> si le fichier n'est pas la ca marche toujours avec include mais avec require, ca marche pas si il  est pas la

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> le php, le sql et le html sont melangee 

---

## 9. Bilan

- **Une notion maintenant claire** : post et get
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :20%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
