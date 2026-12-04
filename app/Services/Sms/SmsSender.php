<?php

namespace App\Services\Sms;

/**
 * Contrat d'envoi de SMS (codes de connexion, specs section 8).
 *
 * Le fournisseur (Africa's Talking ou un fournisseur local) n'est pas encore choisi :
 * grâce à cette interface, on pourra en changer sans toucher au reste du code.
 * En développement, on utilisera une version qui écrit le SMS dans les logs.
 */
interface SmsSender
{
    /**
     * @param  string  $phone  numéro au format international, par exemple +2290197000000
     */
    public function send(string $phone, string $message): void;
}
