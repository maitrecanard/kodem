<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Destinataire des notifications du formulaire de contact
    |--------------------------------------------------------------------------
    |
    | Adresse qui reçoit chaque message soumis depuis /contact. Par défaut on
    | retombe sur l'adresse admin déjà utilisée par le module Audits, pour ne
    | pas dupliquer la configuration sur les installations existantes.
    |
    */

    'notify_email' => env('CONTACT_NOTIFY_EMAIL', env('AUDITS_ADMIN_EMAIL')),

    /*
    | Adresse supplémentaire en copie (associé, boîte partagée). Laisser vide
    | pour n'envoyer qu'au destinataire principal.
    */

    'notify_cc' => env('CONTACT_NOTIFY_CC'),

    /*
    | Accusé de réception envoyé au visiteur. Désactivable sans toucher au code
    | (utile en recette, ou si le volume de spam qui passe le honeypot augmente :
    | un accusé automatique répond alors à des adresses usurpées).
    */

    'send_acknowledgement' => (bool) env('CONTACT_SEND_ACK', true),

    /*
    | Seule adresse publiée sur le site (pages, pied de page, JSON-LD). Une seule
    | boîte, testée en réception le jour de la mise en ligne : la changer ici la
    | change partout.
    */

    'public_email' => 'mathieu.siaudeau@kodem.fr',

    /*
    | Domaines d'adresse e-mail refusés par le formulaire (spam constaté).
    | Le domaine et tous ses sous domaines sont bloqués, sans tenir compte de
    | la casse. Le message est écarté en silence, comme pour le honeypot.
    */

    'blocked_email_domains' => [
        'lemail.my.id',
        'probox.my.id',
    ],

];
