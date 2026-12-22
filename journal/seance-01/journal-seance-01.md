# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU003330 |
| **Nom et prénom** |Ranadison Vatosoa |
| **Date** | 21/12/2026|
| **Durée réelle** |3h|
| **Dépôt public** |https://github.com/Vats0528/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☒ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☒ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|1/4| 1 |remplissage des trous et ajout d'equipement|aucun| |
|1/4| 2 |complété et tester la validation native|aucun| |
|2| 3 |lecture documentation et ajout du bootstrap dans le code|aucun| |
|1/6| 4 |capture d'ecran de chaque page| | |
|1/3| 5 |construction du detail.html| | |
|1/2| 6 |activation du theme sombre| | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : 
            -meta viewport est necessaire pour faire en sorte que la page soit responsive pour tout types d'appareil
            -on separe thead et tbody pour mieux controller la page, c'est a dire que c'est plus facile par exemple de mettre thead directement fixée en haut que devoir tout melanger

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : 
            -id c'est pour identifier qlq choses et c'est unique pour chaque choses tandis que nom c'est le nom du champ pour le formulaire et il n'est pas forcrment unique
            -les 2 servira à php

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :
            -La navigation se replie en dessous de 992 px
            -c'est la classe navbar-expand-lg qui commande ce seuil
---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1 

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :A
- **Démarche suivie** : ajouter le bouton de theme sombre
puis on recupere la page et le bouton, et quand on clique dessus on regarde si il est noir ou blanc et apres on la change avec l'autre couleur
- **Résultat** (captures dans `journal/seance-01/captures/`) :\journal\seance-01\captures\mode_sombre.png"
- **Limites constatées** :lorsque on chamge de page ca redevient blanc mais ca reste pas noir

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> -header: l'entete d'une page, nav: regroupe les liens de navigations, main: qui contiet le contenu principale de la page, et footer qui contient le copyright 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> pour lier le texte au champ a completer

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

>  à 500 px la classe ne s'applique pas car elle est en dessous de medium qui est a 768 px.Par contre à 900 px elle la coupe en 2 car on utilise ici les 6 colonne sur 12

**4. Différence entre `container` et `container-fluid`**

> container: la largeur maximale est fixe et container-fluid la largeur n'a pas de max, elle occupe 100% de la taille de l'ecran

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> c'est style css si il est placee apres le lien de bootstrap dans head

**6. Intérêt et coût d'un framework CSS**

> C'est plus rapide sauf qu'il faut dependre d'une bibliotheque exterieur

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** : les classes, j'ai compris le concept mais y'en a bcp et j'men rappellerai pas
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 0, j'suis en vacance et la connexion est horrible
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé


j'ai une tres mauvaise connexion du coup j'ai pas pu tout commiter petit a petit mais a la fin. D'ou l'absence de la partir 3