<?php

declare(strict_types=1);

namespace Application\Controllers\SendMail;

require_once('utils/Mailer.php');

use Application\Utils\Mailer\Mailer;

class SendMail
{
    public function execute(array $input): void
    {
        $mailer = new Mailer();

        $message = "Nouveau message de ${input['name']} (${input['email']}) :\n\n${input['message']}";

        $ok = $mailer->send('nanalues@gmail.com', 'Nouveau message du formulaire de contact', $message); // TODO : Remplacer par l'adresse email de Lucie
        if ($ok) {
            echo 'Message envoyé.';
        } else {
            echo 'Erreur lors de l\'envoi du mail.';
        }
    }
}