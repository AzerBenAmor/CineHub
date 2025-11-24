<?php
// src/Service/SmsGenerator.php
namespace App\Service;

use Twilio\Rest\Client;

class SmsGenerator
{
    public function sendSms(string $number, string $name, ): void
    {
        $accountSid = $_ENV['twilio_account_sid']; // Identifiant du compte Twilio
        $authToken = $_ENV['twilio_auth_token']; // Token d'authentification Twilio
        $fromNumber = $_ENV['twilio_from_number']; // Numéro Twilio

        $toNumber = $number; // Le numéro de la personne qui reçoit le message
        $message = "$name, votre paiement s'effectue avec succès"; // Message à envoyer

        // Initialisation du client Twilio
        $client = new Client($accountSid, $authToken);

        // Envoi du SMS
        $client->messages->create(
            $toNumber,
            [
                'from' => $fromNumber,
                'body' => $message,
            ]
        );
    }
}
