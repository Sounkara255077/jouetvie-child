<?php
/**
 * Title: Connexion
 * Slug: jouetvie-child/connexion
 * Categories: Jouet&amp;Vie
 */
?>
<!-- wp:cover {"dimRatio":70,"overlayColor":"texte","minHeight":300,"align":"full"} --><div class="wp-block-cover alignfull" style="min-height:300px"><span aria-hidden="true" class="wp-block-cover__background has-texte-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1,"className":"eco-titre-banniere"} --><h1 class="wp-block-heading eco-titre-banniere">Connecte-toi pour plus de découvertes</h1><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"fond"} --><p class="has-fond-color has-text-color">Retrouve tes échanges, tes favoris et les jouets près de chez toi.</p><!-- /wp:paragraph -->
</div></div><!-- /wp:cover -->
<!-- wp:html -->
<form class="eco-compte eco-connexion" method="post" action="/wp-login.php">
<h2 class="eco-h">Heureux de vous retrouver !</h2>
<p>Entre ton e-mail pour te connecter.</p>
<label class="eco-label">Adresse e-mail<input type="email" placeholder="camille@exemple.be" name="log" autocomplete="username" required></label>
<label class="eco-label">Mot de passe<input type="password" placeholder="" name="pwd" autocomplete="current-password" required></label>
<div class="eco-options"><label class="eco-case"><input type="checkbox" name="rememberme" value="forever"> Rester connecté</label><a href="/wp-login.php?action=lostpassword">Mot de passe oublié ?</a></div>
<input type="hidden" name="redirect_to" value="/">
<button type="submit" class="eco-bouton eco-bouton--jaune">Se connecter</button>
<p class="eco-bas">Pas encore de compte ? <a href="/inscription/">Créer son compte</a></p>
</form>
<!-- /wp:html -->
