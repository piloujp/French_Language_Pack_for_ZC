<?php
// The customer service number is set in the admin under Configuration > My Store. If it is blank, only the contact form is offered.
$accessibility_phone = trim((string)zen_config('STORE_TELEPHONE_CUSTSERVICE', ''));
?>
<p>Nous souhaitons que chacun puisse faire ses achats chez nous, et nous travaillons à améliorer l’accessibilité de ce site.</p>

<h2>Besoin d’aide ?</h2>
<p>Si une partie de ce site est difficile à utiliser, veuillez nous contacter. Nous pouvons vous aider concernant les informations sur les produits, les commandes, votre compte et les retours.</p>
<ul>
<?php if ($accessibility_phone !== '') { ?>
    <li>Téléphone : <?= zen_output_string_protected($accessibility_phone) ?></li>
<?php } ?>
    <li><a href="<?= zen_href_link(FILENAME_CONTACT_US, '', 'SSL') ?>">Envoyez-nous un message</a></li>
</ul>

<h2>Signaler un problème d’accessibilité</h2>
<p>Veuillez nous indiquer sur quelle page vous vous trouviez, ce que vous tentiez de faire, ainsi que toute technologie d’assistance que vous utilisiez, comme un lecteur d’écran.</p>
