<?php
/**
 * Title: Choix de créneau
 * Slug: jouetvie-child/choix-creneau
 * Categories: Jouet&amp;Vie
 * Description: Bannière, liste des créneaux proposés (boutons radio) et récapitulatif du jouet avec le bouton de confirmation.
 * Inserter: false
 */

/*
 * ============================================================
 * SQUELETTE À COMPLÉTER — écran Figma « Choix de créneau »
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
 * (Étapier : composition etapier, avec .eco-actif sur « 2 Créneau »)
 * Couverture pleine largeur, image + voile  (même réglage que panier.php)
 *  ├ H1 .eco-titre-banniere « Choisis ton créneau »
 *  └ Paragraphe « Choisis le moment qui te convient pour récupérer la trottinette de Leïla. »
 * Groupe .eco-fiche  (2 colonnes, ≈ 620 px / 406 px dans Figma)
 *  ├ Groupe — colonne gauche
 *  │   ├ H2 .eco-h « Créneaux proposés par Leïla »
 *  │   ├ HTML personnalisé : <fieldset class="eco-creneaux"> + 4 <label class="eco-creneau">
 *  │   │     avec <input type="radio" name="creneau">  (sam. 24 oct. 14 h · dim. 25 oct. 16 h ·
 *  │   │     sam. 31 oct. 17 h · dim. 1er nov. 10 h)
 *  │   └ Paragraphe + lien (icône mail) « Aucune date ne convient ? Écris à Leïla »
 *  └ Groupe .eco-carte — colonne droite
 *      ├ Image (photo trottinette)
 *      ├ Paragraphe .eco-don-badge « DON »
 *      ├ H2 .eco-h « Trottinette 3 roues »
 *      ├ Groupe en ligne : image ronde + « Donné par Leïla »
 *      ├ Paragraphe .eco-sep « Lieu de retrait »
 *      ├ « Place Colignon » + Paragraphe .eco-lieu « Lieu public » + « 1030 Schaerbeek »
 *      ├ Paragraphe petit « L'adresse exacte est partagée après confirmation. »
 *      ├ Paragraphe encadré « Ton créneau : samedi 24 octobre · 14 h 00 »
 *      └ Bouton « Confirmer ma réservation » → /confirmation/
 * ------------------------------------------------------------
 * À NE PAS METTRE ICI : en-tête, pied de page (template parts)
 * et « Appel au don » (composition section-don, déjà existante).
 *
 * CSS DÉJÀ PRÊT : assets/css/components/creneaux.css. Utilisez SES classes :
 *   .jv-banniere (couverture) · .jv-etapes (étapier) · .jv-creneau + .jv-date + .jv-heure
 *   (cartes ; .jv-creneau--choisi = état Sélectionné) · .jv-recap (carte de droite) · .jv-contact (lien).
 *   → Les classes .eco-… du plan ci-dessus sont à remplacer par celles-ci sur cette page.
 *   À décider : .jv-creneau--choisi se pose à la main ; avec des boutons radio,
 *   .jv-creneau:has(input:checked) ferait le changement d'état tout seul.
 * Cohérence : la date doit être la même que dans confirmation.php.
 */
?>
