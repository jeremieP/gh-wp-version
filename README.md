# Thème WordPress Golden Hornets

Le thème se trouve dans le dossier [`golden-hornets/`](golden-hornets). Il ne demande ni compilation ni extension.

**Prérequis :** WordPress 6.6 ou plus récent, PHP 7.4 ou plus récent.

Le dépôt contient aussi l'extension de consentement aux cookies : [`golden-hornets-cookies/`](golden-hornets-cookies).

## Installer

1. Compressez le dossier `golden-hornets` en `.zip`, puis envoyez-le dans **Apparence > Thèmes > Ajouter > Téléverser un thème**.
2. Activez le thème. Si les galeries renvoient une erreur 404, ouvrez **Réglages > Permaliens** et enregistrez.

## Configurer

| À régler | Où |
| --- | --- |
| Logo | Personnaliser > Identité du site |
| Barre d'information, bouton d'en-tête, icônes compte et panier, réseaux sociaux, e-mail du pied de page, nombre d'éléments par page, maintenance | Personnaliser > Golden Hornets |
| Menu de l'en-tête (avec sous-menus) et deux colonnes du pied de page | Apparence > Menus. Le nom d'un menu de pied de page est affiché comme titre de colonne. |
| Page d'accueil et page des actualités | Réglages > Lecture |

Un élément d'en-tête ou de pied de page sans adresse renseignée ne s'affiche pas.

## Rédiger

**Pages.** Le bandeau reprend le titre, l'extrait (introduction) et l'image mise en avant. Le sur-titre jaune est le titre de la page parente, sauf si le champ « Sur-titre » du panneau « Bandeau » est rempli. La page d'accueil et le modèle « Pleine page (sans bandeau) » n'ont pas de bandeau.

**Articles.** Même bandeau, avec la catégorie et les boutons de partage. Trois autres articles sont proposés en bas de page.

**Galeries.** Menu **Galeries > Ajouter une galerie** : donnez un titre, une photo de couverture, puis déposez les photos dans le bloc Galerie. Le texte placé hors de ce bloc (crédits) s'affiche sous le titre. La grille alterne trois portraits et deux paysages, et chaque photo s'ouvre dans la visionneuse. La liste est à l'adresse `/galeries/`.

**Compositions.** Dans l'éditeur, **+ > Compositions > Golden Hornets** : sections des maquettes prêtes à remplir (introduction, bannière, coches, actualités, FAQ, équipe, pôles, tarifs, étapes, encarts) et cinq pages complètes.

**Blocs et styles ajoutés**

- Blocs « Actualités » et « Dernières galeries », mis à jour automatiquement.
- Styles : sur-titre (Paragraphe), cartes (Groupe, Média et texte), coches (Liste).
- Réglage « Icône » sur les blocs Bouton et Titre.

Les titres H2 placés directement dans la page sont centrés par défaut, comme sur les maquettes. L'alignement choisi dans l'éditeur reste prioritaire.

## Maintenance

Activez le mode dans Personnaliser > Golden Hornets > Mode maintenance. Le compte à rebours suit la date indiquée. Le formulaire « Me notifier » s'affiche quand vous collez le code court de votre extension de newsletter.

## Structure

- `theme.json` : couleurs, typographies, espacements.
- `assets/css/blocks.css` : styles des blocs, communs au site et à l'éditeur.
- `assets/css/main.css` : en-tête, pied de page, bandeaux, listes, visionneuse.
- `inc/` : réglages, menus, galeries, maintenance.
- `patterns/` : compositions. `blocks/` : blocs dynamiques.

## Licences

Thème : GPL v2 ou ultérieure. Police [Plus Jakarta Sans](https://github.com/tokotype/PlusJakartaSans) : SIL OFL 1.1. Icônes [coolicons](https://github.com/krystonschwarze/coolicons) : CC BY 4.0. Logos des réseaux sociaux [Simple Icons](https://simpleicons.org) : CC0.
