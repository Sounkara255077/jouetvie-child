<?php
/**
 * Title: Bandeau profil
 * Slug: jouetvie-child/bandeau-profil
 * Categories: Jouet&amp;Vie
 * Description: Photo, nom, commune, date d'inscription et bouton « Modifier mon profil », suivis des onglets de l'espace perso.
 * Inserter: false
 */

/*
 * ============================================================
 * SQUELETTE À COMPLÉTER — écran Figma « Bandeau profil (Profil et Mes favoris) »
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
 * Groupe pleine largeur (bandeau ≈ 188 px de haut)
 *  ├ Image ronde 80 × 80 (photo de profil)
 *  ├ Groupe — infos
 *  │   ├ Paragraphe « Mon espace »
 *  │   ├ H1 « Camille … »  (calque « Nom »)
 *  │   ├ Paragraphe avec icône « 1030 Schaerbeek »
 *  │   └ Paragraphe « Membre depuis oct. 2026 »
 *  └ Bouton (icône crayon) « Modifier mon profil »
 * Groupe en ligne — onglets
 *  ├ Lien « Mes annonces (3) »     → /profil/
 *  ├ Lien « Favoris (2) »          → /mes-favoris/
 *  └ Lien « Mes rendez-vous (2) »  → /mes-rendez-vous/
 * ------------------------------------------------------------
 * À NE PAS METTRE ICI : en-tête, pied de page (template parts)
 * et « Appel au don » (composition section-don, déjà existante).
 *
 * Pourquoi une composition à part : ce bandeau et ces onglets sont identiques
 * sur Profil et Mes favoris → on le construit une fois, on le réutilise.
 * Onglet actif : une classe (ex. .eco-actif) à placer sur la page concernée.
 */
?>
