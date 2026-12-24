# Extension Golden Hornets – Cookies

Bandeau de consentement aux couleurs du thème Golden Hornets. Aucun service extérieur, aucune compilation.

**Prérequis :** WordPress 6.6 ou plus récent, PHP 7.4 ou plus récent.

## Installer

1. Compressez le dossier `golden-hornets-cookies` en `.zip`, puis envoyez-le dans **Extensions > Ajouter > Téléverser une extension**.
2. Activez l'extension, puis ouvrez **Réglages > Cookies** et choisissez la page « Données personnelles ».
3. Si le site utilise un cache de page, videz-le après chaque changement de réglage.

## Ce qui est bloqué avant accord

| Catégorie | Contenu |
| --- | --- |
| Contenus externes | Toute iframe d'un autre domaine (YouTube, Twitch, Discord…) et les scripts des réseaux sociaux. Un encart permet d'afficher un seul contenu ou de tout accepter. |
| Mesure d'audience | Google Analytics, Matomo, Hotjar, Microsoft Clarity |
| Publicité | Meta Pixel, TikTok Pixel, LinkedIn Insight, X Ads, Google Ads, Google Tag Manager |

Seule la catégorie « Contenus externes » est proposée au départ. Les services d'une catégorie non proposée restent bloqués.

**Limites.** Un script inconnu de cette liste n'est pas bloqué : collez-le dans le champ « Code à charger après accord » de sa catégorie, ou ajoutez-le avec le filtre `ghc_services`. Un contenu ajouté à la page par un autre script après son chargement n'est pas analysé.

## Modifier ses choix

Un bouton rond reste affiché en bas à gauche. Pour le remplacer, ajoutez au menu du pied de page un lien vers `#gerer-cookies`, puis décochez le bouton dans les réglages. Le code court `[gh_cookies]` affiche la liste des cookies et un bouton « Modifier mes choix ».

## Pour les développeurs

- `ghCookies.accepte( 'mesure' )`, `ghCookies.ouvrir()` et l'événement `ghc:choix` sur `document`.
- Le cookie `ghc_consentement` contient la révision, la date et les catégories acceptées : `1.20261224.contenus`. Aucun identifiant ni journal n'est conservé.
- Le HTML est identique pour tout le monde : un cache de page (Varnish, etc.) ne pose pas de problème.
- Les choix sont transmis à l'extension WP Consent API si elle est présente.

Licence : GPL v2 ou ultérieure.
