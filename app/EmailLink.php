<?php

declare(strict_types=1);

namespace App;

final class EmailLink
{
    public static function send(string $email, string $subject, string $path, string $token): bool
    {
        $baseUrl = rtrim(getenv('APP_URL') ?: '', '/');
        $from = getenv('MAIL_FROM') ?: '';
        if (!filter_var($baseUrl, FILTER_VALIDATE_URL)
            || !in_array(parse_url($baseUrl, PHP_URL_SCHEME), ['http', 'https'], true)
            || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            error_log('Configurez APP_URL et MAIL_FROM pour envoyer les liens par e-mail.');
            return false;
        }

        $link = $baseUrl . $path . '?token=' . rawurlencode($token);
        return @mail($email, $subject, "Ouvrez ce lien valable une heure :\n\n" . $link, [
            'From' => $from,
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
