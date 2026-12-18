<?php
declare(strict_types=1);

$totalControles = 0;
$echecs = 0;

function controle(string $nom, mixed $attendu, mixed $obtenu): void
{
    global $totalControles, $echecs;

    $totalControles++;
    $ok = $attendu === $obtenu;
    if (!$ok) {
        $echecs++;
    }

    printf(
        "%s - %s : attendu=%s, obtenu=%s\n",
        $ok ? 'OK' : 'ÉCHEC',
        $nom,
        var_export($attendu, true),
        var_export($obtenu, true)
    );
}

function bilan(): void
{
    global $totalControles, $echecs;

    printf("Bilan : %d vérification(s), %d échec(s).\n", $totalControles, $echecs);
    if ($echecs > 0) {
        exit(1);
    }
}
