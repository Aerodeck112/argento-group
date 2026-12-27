<?php

/**
 * Lista de corecturi „text vechi → text nou” pentru conținutul care a ajuns deja în baza de date a site-urilor instalate.
 *
 *   php tools/release/corecturi.php <ref-git-vechi> <fișier-ieșire.php> <fișier.php>...
 *
 * Compară șirurile literale, inclusiv heredoc/nowdoc (token cu token), din fiecare fișier PHP, între versiunea din <ref-git-vechi> și cea de pe
 * disc. Structura trebuie să fie aceeași (același număr de șiruri, în aceeași ordine): se schimbă doar textul.
 * Se păstrează doar perechile în care textul vechi are cel puțin 4 caractere și conține o literă; rezultatul e un
 * fișier PHP `return [vechi => nou, ...];`, folosit de migrarea de corectură.
 */
if ($argc < 4) {
    fwrite(STDERR, "Utilizare: php tools/release/corecturi.php <ref> <ieșire.php> <fișiere.php...>\n");
    exit(1);
}
[$_, $ref, $out] = $argv;
$files = array_slice($argv, 3);
$root = trim((string) shell_exec('git rev-parse --show-toplevel'));

function literals(string $code): array
{
    $out = [];
    $doc = null; // heredoc/nowdoc în curs: textul lui, token cu token
    foreach (token_get_all($code) as $t) {
        $id = is_array($t) ? $t[0] : null;
        $text = is_array($t) ? $t[1] : $t;
        if ($doc !== null) {
            $doc .= $text;
            if ($id === T_END_HEREDOC) {
                $out[] = $doc."\n";
                $doc = null;
            }
        } elseif ($id === T_START_HEREDOC) {
            $doc = $text;
        } elseif ($id === T_CONSTANT_ENCAPSED_STRING) {
            $out[] = $text;
        }
    }

    return $out;
}

function value(string $literal): string
{
    return eval('return '.$literal.';'); // un singur literal PHP, din depozit
}

$map = [];
$problems = 0;
foreach ($files as $file) {
    $abs = realpath($file) ?: $file;
    $rel = ltrim(substr($abs, strlen($root)), '/');
    $old = shell_exec('git -C '.escapeshellarg($root).' show '.escapeshellarg($ref.':'.$rel).' 2>/dev/null');
    if (! is_string($old) || $old === '') {
        fwrite(STDERR, "  (nou sau lipsă în {$ref}) {$rel}\n");

        continue;
    }
    $a = literals($old);
    $b = literals((string) file_get_contents($abs));
    if (count($a) !== count($b)) {
        fwrite(STDERR, "  STRUCTURĂ DIFERITĂ: {$rel} (".count($a).' → '.count($b)." șiruri)\n");
        $problems++;

        continue;
    }
    $n = 0;
    foreach ($a as $i => $lit) {
        if ($lit === $b[$i]) {
            continue;
        }
        $from = value($lit);
        $to = value($b[$i]);
        if (mb_strlen($from) < 4 || ! preg_match('/\p{L}/u', $from)) {
            continue;
        }
        if (isset($map[$from]) && $map[$from] !== $to) {
            fwrite(STDERR, "  CONFLICT pentru „".mb_substr($from, 0, 60)."”\n");
            $problems++;
        }
        $map[$from] = $to;
        $n++;
    }
    fwrite(STDERR, "  {$rel}: {$n} texte corectate\n");
}
ksort($map);
file_put_contents($out, "<?php\n\n// Generat de tools/release/corecturi.php (față de {$ref}). Nu se editează manual.\nreturn ".var_export($map, true).";\n");
fwrite(STDERR, 'Total: '.count($map).' corecturi'.($problems ? ", {$problems} probleme" : '')."\n");
exit($problems ? 2 : 0);
