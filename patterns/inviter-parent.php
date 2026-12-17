<?php
/**
 * Title: Inviter un parent
 * Slug: jouetvie-child/inviter-parent
 * Categories: Jouet&amp;Vie
 * Description: Carte d'invitation : envoi par e-mail, message modifiable, lien à copier et boutons de partage.
 * Inserter: false
 */

/*
 * ============================================================
 * SQUELETTE À COMPLÉTER — écran Figma « Inviter un parent »
 * ============================================================
 * Ce fichier ne contient encore AUCUN bloc : seulement le plan.
 * Quand la composition est prête :
 *   1. montez les blocs dans l'éditeur (page de test) ;
 *   2. copiez le code des blocs (⋮ › Copier) sous la balise ?> en bas du fichier ;
 *   3. supprimez la ligne « Inserter: false » ci-dessus pour la rendre visible ;
 *   4. supprimez ce commentaire.
 *
 * Classes CSS déjà disponibles : voir assets/css/components/parcours.css,
 * compte.css, formulaire.css, card.css, sections.css.
 *
 * PLAN DES BLOCS (de haut en bas)
 * ------------------------------------------------------------
 * Couverture (bannière ≈ 560 px, comme la page recherche)
 * Groupe .eco-carte (≈ 1120 px)
 *  ├ Paragraphe « Plus on est de familles, plus les jouets circulent ! Invite un(e) ami(e)… »
 *  ├ HTML personnalisé — formulaire
 *  │   ├ <label> + <input type="email">  (icône @)
 *  │   └ <button> « Envoyer l'invitation » (icône envoyer)
 *  ├ Paragraphe « Aperçu du message (modifiable) : »
 *  ├ HTML : <textarea> « Coucou ! Je donne et je trouve des jouets gratuits… »
 *  │         + bouton « Copier ce texte »
 *  ├ Paragraphe « OU PARTAGE TON LIEN »
 *  ├ HTML : <input readonly> (le lien) + <button> « Copier »
 *  ├ Groupe en ligne — 3 boutons : WhatsApp · Messenger · SMS
 *  └ Paragraphe « Chaque invitation, c'est un jouet de moins à la poubelle. »
 * ------------------------------------------------------------
 * À NE PAS METTRE ICI : en-tête, pied de page (template parts)
 * et « Appel au don » (composition section-don, déjà existante).
 *
 * Les boutons « Copier » demandent un peu de JavaScript (navigator.clipboard) dans main.js.
 * Accessibilité : chaque champ a un <label>, même s'il est visuellement masqué.
 * Figma à corriger : le champ du lien est nommé « Champ e-mail ».
 */
?>
