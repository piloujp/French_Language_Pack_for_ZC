<?php
$define = [
    'NAVBAR_TITLE_1' => 'Connexion',
    'NAVBAR_TITLE_2' => 'Mot de passe oublié',
    'HEADING_TITLE' => 'Mot de passe oublié',
    'TEXT_MAIN' => 'Saisissez votre adresse e-mail ci-dessous et nous vous enverrons des instructions pour réinitialiser votre mot de passe.',
    'EMAIL_PASSWORD_REMINDER_SUBJECT' => STORE_NAME . ' - Nouveau du mot de passe',
    'EMAIL_PASSWORD_REMINDER_BODY' => 'Une réinitialisation du mot de passe a été demandée par ' . $_SERVER['REMOTE_ADDR'] . '.' . "\n\n" . 'Votre nouveau mot de passe pour \'' . STORE_NAME . '\' est :' . "\n\n" . '   %s' . "\n\nUne fois connecté(e) à l'aide du nouveau mot de passe, vous pouvez le modifier en vous rendant dans la rubrique « Mon compte ».",
    'SUCCESS_PASSWORD_SENT' => 'Merci. Si cette adresse e-mail se trouve dans notre système, nous l’utiliserons pour envoyer des instructions de récupération de mot de passe (n’oubliez pas de vérifier votre dossier Spam).',
];

return $define;
