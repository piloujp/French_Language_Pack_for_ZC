<?php

/**
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: piloujp 2026 Oct 14 Modified in v3.3.0-dev $
*/

$tsReadmeUrl = 'index.php?cmd=turnstile_readme';
$tsShowReadme = true;
if (function_exists('zen_is_superuser') && defined('SUPERUSER_PROFILE')) {
    $tsShowReadme = zen_is_superuser();
}
$tsGithubUrl = 'https://github.com/dbltoe/Cloudflare_Turnstile';
$tsForumUrl = 'https://www.zen-cart.com/threads/207429?page=1#post-1347614';

$tsSettingsUrl = '';
if (defined('IS_ADMIN_FLAG') && IS_ADMIN_FLAG === true && defined('TABLE_ADMIN_PAGES')
    && isset($GLOBALS['db']) && is_object($GLOBALS['db'])) {
    $tsPage = $GLOBALS['db']->Execute(
        "SELECT main_page, page_params FROM " . TABLE_ADMIN_PAGES
        . " WHERE page_key = 'configTurnstile' LIMIT 1"
    );
    if (!$tsPage->EOF && defined($tsPage->fields['main_page'])) {
        $tsSettingsUrl = 'index.php?cmd=' . constant($tsPage->fields['main_page'])
            . '&' . $tsPage->fields['page_params'];
    }
}

$tsGap = '4px';
$tsButtonStyle = ' style="margin:0 ' . $tsGap . ' 0 0;padding-left:8px;padding-right:8px"';
$tsButton = static function ($url, $label, $newTab) use ($tsButtonStyle) {
    return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"'
        . ($newTab ? ' target="_blank" rel="noopener noreferrer"' : '')
        . ' class="btn btn-primary" role="button"' . $tsButtonStyle . '>' . $label . '</a>';
};

$tsLinks =
    '<div style="margin:10px 0 0;padding:0 0 0 ' . $tsGap . '">'
    . ($tsShowReadme ? $tsButton($tsReadmeUrl, 'Lisez-moi', true) : '')
    . ($tsSettingsUrl !== '' ? $tsButton($tsSettingsUrl, 'Réglages', false) : '')
    // Renders nothing while $tsForumUrl is empty.
    . ($tsForumUrl !== '' ? $tsButton($tsForumUrl, 'Forum', true) : '')
    . $tsButton($tsGithubUrl, 'GitHub', true)
    . '</div>';

$define = [
    'ADMIN_PLUGIN_MANAGER_NAME_FOR_TURNSTILE' => 'Tourniquet Cloudflare',
    'ADMIN_PLUGIN_MANAGER_DESCRIPTION_FOR_TURNSTILE' => 'Ajoute le système gratuit de vérification anti-bots « Turnstile » (tourmiquet) de Cloudflare à tous les formulaires de création de compte (la page de création de compte, le formulaire pour nouveaux clients sur la page de connexion, ainsi que le formulaire d’inscription lors des commandes en une seule étape) et au formulaire de contact ; toute soumission pour laquelle la vérification est absente ou échoue est rejetée. Aucun fichier de modèle (template) n’est modifié. Le module reste inactif tant qu’une clé de site (Site Key) et une clé secrète (Secret Key) n’ont pas été saisies dans la section Configuration > Tourniquet Cloudflare.'
    . $tsLinks,
// Turnstile - configuration
    'CFGTITLE_TURNSTILE_STATUS' => 'Activer le tourniquet Cloudflare ?',
    'CFGDESC_TURNSTILE_STATUS' => 'Interrupteur principal. Si réglé sur <strong>true</strong>, le système active la vérification Turnstile sur les formulaires sélectionnés ci-dessous et rejette toute soumission pour laquelle cette vérification est absente ou échoue. Aucune action n’est effectuée tant que les deux clés ci-dessous ne sont pas renseignées. Si réglé sur <strong>false</strong>, la fonctionnalité est désactivée sans être pour autant désinstallée.',
    'CFGTITLE_TURNSTILE_SITE_KEY' => 'Clé de site :',
    'CFGDESC_TURNSTILE_SITE_KEY' => 'La <strong>clé de site</strong> (Site Key) issue du tableau de bord Cloudflare (Turnstile), correspondant à un widget dont les noms d’hôte incluent le domaine de cette boutique. Elle est publique : elle apparaît sur la page.',
    'CFGTITLE_TURNSTILE_SECRET_KEY' => 'Clé secrète :',
    'CFGDESC_TURNSTILE_SECRET_KEY' => 'La <strong>clé secrète</strong> (Secret Key) correspondant au même widget. Elle est uniquement transmise à Cloudflare, depuis le serveur, afin de vérifier chaque soumission.',
    'CFGTITLE_TURNSTILE_CREATE_ACCOUNT' => 'Protéger la création de compte',
    'CFGDESC_TURNSTILE_CREATE_ACCOUNT' => 'Vérifie chaque formulaire permettant de créer un compte : la page de création de compte, le formulaire destiné aux nouveaux clients sur la page de connexion, ainsi que le formulaire de commande en une seule étape « One Page Checkout ».',
    'CFGTITLE_TURNSTILE_CONTACT_US' => 'Protéger – Nous contacter',
    'CFGDESC_TURNSTILE_CONTACT_US' => 'Vérifie le formulaire « Contactez-nous » avant l’envoi de l’e-mail.',
    'CFGTITLE_TURNSTILE_ASK_A_QUESTION' => 'Protéger – Poser une question',
    'CFGDESC_TURNSTILE_ASK_A_QUESTION' => 'Vérifiez le formulaire « Poser une question » sur une page produit avant l’envoi de l’e-mail correspondant.',
    'CFGTITLE_TURNSTILE_REVIEWS' => 'Protéger – Rédiger un avis',
    'CFGDESC_TURNSTILE_REVIEWS' => 'Vérifiez le formulaire d’avis avant que celui-ci ne soit enregistré.',
// Turnstile - configuration_group
    'CFG_GRP_TITLE_CLOUDFLARE_TURNSTILE' => '%%BOX_CONFIGURATION_TURNSTILE%%',
    'CFG_GRP_DESC_CLOUDFLARE_TURNSTILE' => 'Configuration du %%BOX_CONFIGURATION_TURNSTILE%%',
];

return $define;
