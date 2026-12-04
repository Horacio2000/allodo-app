<?php

namespace App\Services\Payments;

/**
 * Contrat que devra respecter chaque agrégateur Mobile Money (V2, specs section 5).
 *
 * Une interface, c'est une liste de méthodes sans leur code. On écrira une classe
 * FedaPayGateway et/ou KkiaPayGateway qui l'« implémentent ». Le reste de
 * l'application ne parlera qu'à PaymentGateway : changer d'agrégateur
 * ne touchera donc qu'une seule classe.
 *
 * Squelette : les méthodes seront précisées au début de la V2.
 */
interface PaymentGateway
{
    /**
     * Demande à l'agrégateur de créer une transaction.
     * Renvoie la référence de la transaction chez l'agrégateur.
     */
    public function createTransaction(string $reference, int $amountFcfa, string $phone): string;

    /** Vérifie que le webhook vient bien de l'agrégateur (signature). */
    public function verifyWebhookSignature(string $payload, string $signature): bool;

    /** Interroge l'agrégateur pour connaître le statut réel d'une transaction. */
    public function fetchStatus(string $reference): string;
}
