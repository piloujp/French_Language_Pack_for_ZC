<?php
/**
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: lat9 2026 Mar 17 Modified in v2.2.1 $
*/
$define = [
    'HEADING_TITLE' => 'Gestionnaire de plugins',

    'ERROR_CANT_REMOVE_DIR' => 'Impossible de supprimer le répertoire : %s',
    'ERROR_INVALID_SYNTAX' => 'Le tableau ne peut pas être identifié car la syntaxe n’est pas valide dans : ',
    'ERROR_NOT_FOUND_IN_SQL_FUNCTIONS_MAP' => 'Vérifiez votre instruction SQL. Une carte de fonctions SQL est introuvable pour : ',
    'ERROR_PLUGIN_MINIMUM_ZC_VERSION' => 'Ce plugin nécessite Zen Cart v%1$s ou une version ultérieure ; ce site utilise la version v%2$s.',
    'ERROR_PLUGIN_MINIMUM_ZC_VERSION_INVALID' => 'Ce plugin indique une version minimale de Zen Cart non valide (%s) ; il ne peut donc pas être installé. Veuillez contacter l’auteur du plugin.',
    'ERROR_REMOVE_FILES_CANT_DELETE' => 'Impossible de supprimer le fichier : %s',
    'ERROR_REMOVE_FILES_CONTEXT' => 'Contexte fourni (%s) invalide ; il doit s’agir soit de « catalog », soit de « admin ».',
    'ERROR_SQL_PATCH' => 'Erreur lors du traitement de l’installation SQL.',
    'ERROR_UNKNOWN_FAILURE' => 'Le plugin a refusé l’action %s, mais n’a fourni aucun message indiquant la raison.',
        'ERROR_UNKNOWN_FAILURE_DISABLE' => 'désactiver',
        'ERROR_UNKNOWN_FAILURE_ENABLE' => 'activer',
        'ERROR_UNKNOWN_FAILURE_INSTALL' => 'installer',
        'ERROR_UNKNOWN_FAILURE_UNINSTALL' => 'désinstaller',
        'ERROR_UNKNOWN_FAILURE_UPGRADE' => 'mettre à jour',

    'TABLE_HEADING_FILE_SPACE' => 'Espace fichier',
    'TABLE_HEADING_KEY' => 'Clé du plugin',
    'TABLE_HEADING_NAME' => 'Nom',
    'TABLE_HEADING_VERSION_INSTALLED' => 'Version',

    'TEXT_ALL_STATUSES' => 'Tous',
    'TEXT_CLEANUP' => 'Nettoyer',
    'TEXT_CLEANUP_ERROR' => 'Veuillez vérifier les autorisations des fichiers. Certains répertoires n’ont pas été supprimés',
    'TEXT_CLEANUP_SUCCESS' => 'Répertoires supprimés avec succès',
    'TEXT_CONFIRM' => 'Confirmer',
    'TEXT_CONFIRM_DISABLE' => 'Êtes-vous sûr de vouloir désactiver ce plugin ?',
    'TEXT_CONFIRM_ENABLE' => 'Êtes-vous sûr de vouloir activer ce plugin ?',
    'TEXT_CONFIRM_UNINSTALL' => 'Êtes-vous sûr de vouloir désinstaller ce plugin ?',
    'TEXT_CONFIRM_UPGRADE' => 'Êtes-vous sûr de vouloir mettre à jour ce plugin ?',
    'TEXT_DISABLE' => 'Désactiver',
    'TEXT_DISABLE_SUCCESS' => 'Plugin désactivé avec succès',
    'TEXT_ENABLE' => 'Activer',
    'TEXT_ENABLE_SUCCESS' => 'Plugin activé avec succès',
    'TEXT_INFO_CLEANUP' => 'Supprimer les répertoires de versions de plug-in indésirables',
    'TEXT_INFO_CONFIRM_CLEAN' => 'Confirmer les répertoires de versions à nettoyer/supprimer',
    'TEXT_INFO_DESCRIPTION' => '<strong>Description du plugin :</strong>',
    'TEXT_INFO_SELECT_CLEAN' => 'Sélectionnez les versions que vous souhaitez supprimer',
    'TEXT_INFO_UPGRADE' => 'Veuillez sélectionner la version vers laquelle vous souhaitez mettre à jour.',
    'TEXT_INFO_UPGRADE_CONFIRM' => 'Mettre à jour la version %s',
    'TEXT_INFO_UPGRADE_WARNING' => '',
    'TEXT_INSTALL' => 'Installer',
    'TEXT_INSTALL_SUCCESS' => 'Plugin installé avec succès',
    'TEXT_INSTALLED_DISABLED' => 'Installé (désactivé)',
    'TEXT_INSTALLED_ENABLED' => 'Installé (activé)',
    'TEXT_LABEL_STATUS' => 'Status : ',
    'TEXT_NEW_PLUGIN_DOWNLOAD_AVAILABLE' => 'Une nouvelle version %1$s est disponible en téléchargement dans la <a target="_blank" rel="noreferrer" href="https://www.zen-cart.com/downloads.php?do=file&id=%2$s">librairie de plugins</a>',
    'TEXT_NOT_INSTALLED' => 'Non installé',
    'TEXT_PLUGIN_AUTHOR' => '<strong>Auteur :</strong> %s',
    'TEXT_PLUGIN_DOWNLOAD_PAGE' => '<a target="_blank" rel="noreferrer" href="https://www.zen-cart.com/downloads.php?do=file&id=%s">Page de téléchargement du plugin</a>',
    'TEXT_UNINSTALL' => 'Désinstaller',
    'TEXT_UNINSTALL_SUCCESS' => 'Plugin désinstallé avec succès',
    'TEXT_UPGRADE' => 'Mettre à jour',
    'TEXT_UPGRADE_AVAILABLE' => 'Mise à jour disponible',
    'TEXT_UPGRADE_SUCCESS' => 'Plugin mis à jour avec succès',
    'TEXT_VERSION_INSTALLED' => '<strong>Version installée :</strong> %s',

    'WARNING_NONENCAPSULATED_REMOVAL' => '<b>Remarque :</b> L’installation de ce plugin entraînera (le cas échéant) la suppression <b>définitive</b> des fichiers fournis par une version non encapsulée !',
    'WARNING_TEMPLATE_IS_ACTIVE' => 'Ce plugin contient le modèle actuellement sélectionné par l’outil <a href="%1$s">%2$s</a>. Désinstaller le plugin avant de sélectionner un autre modèle aura des conséquences indésirables !',
    'WARNING_TEMPLATE_IS_ACTIVE_PARENT' => 'Ce plugin contient un modèle qui est le parent d’un ou plusieurs modèles actuellement sélectionnés par l’outil <a href="%1$s">%2$s</a>. Désinstaller le plugin avant de sélectionner un autre modèle aura des conséquences indésirables !',
];

return $define;
