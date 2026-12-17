<?php
/**
 * Title: Formulaire « Donner un jouet »
 * Slug: jouetvie-child/formulaire-don
 * Categories: Jouet&amp;Vie
 */
?>
<!-- wp:html -->
<form class="eco-don" onsubmit="return false">
<div>
<fieldset><legend>Photos</legend>
<div class="eco-photos">
<label class="eco-photo"><input type="file" accept="image/*" aria-label="Ajouter une photo"><span>📷<br>Ajouter</span></label>
<label class="eco-photo"><input type="file" accept="image/*" aria-label="Ajouter une photo"><span>📷<br>Ajouter</span></label>
<label class="eco-photo"><input type="file" accept="image/*" aria-label="Ajouter une photo"><span>📷<br>Ajouter</span></label>
</div>
<small>Jusqu'à 3 photos à la lumière du jour</small>
</fieldset>
<label class="eco-champ">Titre de l'annonce<input type="text" name="titre" placeholder="Cuisine en bois" required></label>
<label class="eco-champ">Catégorie<select name="categorie"><option>Il était une fois !</option><option>Autre catégorie (à compléter)</option></select></label>
<div class="eco-duo">
<label class="eco-champ">Âge<select name="age"><option>0-2 ans</option><option>3-5 ans</option><option>6-8 ans</option><option>9-12 ans</option></select></label>
<label class="eco-champ">État<select name="etat"><option>Neuf</option><option>Très bon état</option><option>Bon état</option></select></label>
</div>
<fieldset><legend>Type d'annonce</legend>
<div class="eco-duo">
<label class="eco-puce"><input type="radio" name="type" value="Don" checked><span>Don</span></label>
<label class="eco-puce"><input type="radio" name="type" value="Échange"><span>Échange</span></label>
</div></fieldset>
<label class="eco-champ">Description<textarea name="description" rows="4" maxlength="300" placeholder="Cuisine en bois bien entretenue, avec quelques accessoires."></textarea></label>
</div>
<div>
<label class="eco-champ">Lieu de retrait<input type="text" name="lieu" placeholder="Place Verboekhoven, 1030 Schaerbeek" required></label>
<small>Choisis un lieu public, c'est plus sûr.</small>
<fieldset><legend>Mes disponibilités</legend>
<small>Indique quand tu es souvent disponible.</small>
<p>Jours</p><div class="eco-puces">
<label class="eco-puce"><input type="checkbox" name="jours[]" value="Lun"><span>Lun</span></label>
<label class="eco-puce"><input type="checkbox" name="jours[]" value="Mar"><span>Mar</span></label>
<label class="eco-puce"><input type="checkbox" name="jours[]" value="Mer"><span>Mer</span></label>
<label class="eco-puce"><input type="checkbox" name="jours[]" value="Jeu"><span>Jeu</span></label>
<label class="eco-puce"><input type="checkbox" name="jours[]" value="Ven"><span>Ven</span></label>
<label class="eco-puce"><input type="checkbox" name="jours[]" value="Sam" checked><span>Sam</span></label>
<label class="eco-puce"><input type="checkbox" name="jours[]" value="Dim" checked><span>Dim</span></label>
</div>
<p>Moments</p><div class="eco-puces">
<label class="eco-puce"><input type="checkbox" name="moments[]" value="Matin 9 h-12 h" checked><span>Matin 9 h-12 h</span></label>
<label class="eco-puce"><input type="checkbox" name="moments[]" value="Après-midi 14 h-18 h"><span>Après-midi 14 h-18 h</span></label>
<label class="eco-puce"><input type="checkbox" name="moments[]" value="Soir 18 h-20 h"><span>Soir 18 h-20 h</span></label>
</div>
</fieldset>
<button type="submit" class="wp-element-button">Publier mon annonce</button>
</div>
</form>
<!-- /wp:html -->
