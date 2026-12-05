<?php

function isHttpUrl(string $url): bool
{
    return preg_match('~^https?://~i', $url) === 1
        && filter_var($url, FILTER_VALIDATE_URL) !== false;
}

// Completa un riferimento relativo usando l'indirizzo della pagina.
function resolveUrl(string $base, string $reference): string
{
    if (preg_match('~^[a-z][a-z0-9+.-]*:~i', $reference)) {
        return $reference;
    }

    $base = explode('#', $base, 2)[0];
    $parts = parse_url($base);

    if (str_starts_with($reference, '//')) {
        return $parts['scheme'] . ':' . $reference;
    }
    if ($reference === '' || $reference[0] === '#') {
        return $base . $reference;
    }
    if ($reference[0] === '?') {
        return explode('?', $base, 2)[0] . $reference;
    }

    $origin = $parts['scheme'] . '://' . $parts['host'];
    if (isset($parts['port'])) {
        $origin .= ':' . $parts['port'];
    }
    if ($reference[0] === '/') {
        return $origin . $reference;
    }

    // Un percorso senza slash iniziale parte dalla cartella della pagina.
    $path = $parts['path'] ?? '/';
    return $origin . substr($path, 0, strrpos($path, '/') + 1) . $reference;
}

// Scarica l'HTML e restituisce anche l'indirizzo finale della pagina.
function readPage(string $url): array
{
    $context = stream_context_create(['http' => [
        'timeout' => 8,
        'follow_location' => 0,
        'ignore_errors' => true,
        'user_agent' => 'ImageCrawler/1.0',
    ]]);
    $maxBytes = 5 * 1024 * 1024;

    // Segue al massimo cinque reindirizzamenti e controlla ogni nuovo indirizzo.
    for ($redirects = 0; $redirects <= 5 && isHttpUrl($url); $redirects++) {
        $stream = @fopen($url, 'rb', false, $context);
        if ($stream === false) {
            break;
        }

        $headers = stream_get_meta_data($stream)['wrapper_data'];
        $status = (int) (explode(' ', $headers[0] ?? '', 3)[1] ?? 0);

        if ($status >= 200 && $status < 300) {
            // Legge un byte in più per capire se la pagina supera il limite.
            $html = stream_get_contents($stream, $maxBytes + 1);
            $timedOut = stream_get_meta_data($stream)['timed_out'];
            fclose($stream);

            if ($html === false || $timedOut) {
                break;
            }
            if (strlen($html) > $maxBytes) {
                throw new RuntimeException('La pagina supera il limite di 5 MiB.');
            }

            return [$html, $url];
        }

        fclose($stream);
        if (!in_array($status, [301, 302, 303, 307, 308], true)) {
            break;
        }

        $location = '';
        foreach ($headers as $header) {
            if (stripos($header, 'Location:') === 0) {
                $location = trim(substr($header, 9));
                break;
            }
        }
        if ($location === '') {
            break;
        }

        $url = resolveUrl($url, $location);
    }

    throw new RuntimeException('Impossibile leggere la pagina. Verifica che l’indirizzo sia raggiungibile.');
}

// Cerca i tag img nell'HTML e raccoglie l'indirizzo e il testo alternativo.
function extractImages(string $html, string $pageUrl): array
{
    if (trim($html) === '') {
        return [];
    }

    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    // Il tag base può indicare un indirizzo diverso da cui risolvere i percorsi relativi.
    $base = trim($xpath->evaluate('string((//base[@href])[1]/@href)'));
    $baseUrl = resolveUrl($pageUrl, $base);
    if (!isHttpUrl($baseUrl)) {
        $baseUrl = $pageUrl;
    }

    $images = [];
    foreach ($xpath->query('//img[@src or @srcset]') as $image) {
        $source = trim($image->getAttribute('src'));
        if ($source === '') {
            // Usa il primo candidato quando il tag dichiara soltanto srcset.
            $srcset = trim($image->getAttribute('srcset'));
            $pattern = str_starts_with(strtolower($srcset), 'data:') ? '/^\S+/' : '/^[^\s,]+/';
            preg_match($pattern, $srcset, $match);
            $source = rtrim($match[0] ?? '', ',');
        }
        if ($source === '') {
            continue;
        }

        $source = resolveUrl($baseUrl, $source);
        if (isHttpUrl($source) || preg_match('~^data:image/[a-z0-9.+-]+[;,]~i', $source)) {
            $images[] = ['src' => $source, 'alt' => $image->getAttribute('alt')];
        }
    }

    return $images;
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$input = $_POST['url'] ?? $_GET['url'] ?? null;
$url = is_string($input) ? trim($input) : '';
$error = '';
$images = [];

if ($input !== null) {
    if (!isHttpUrl($url)) {
        $error = 'Inserisci un URL valido che inizi con http:// o https://.';
    } else {
        try {
            [$html, $pageUrl] = readPage($url);
            $images = extractImages($html, $pageUrl);
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crawler di immagini</title>
    <style>
        body { margin: 0; background: #f3f5f8; color: #17243b; font: 1rem/1.5 system-ui, sans-serif; }
        main { width: 900px; margin: 48px auto; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        form div { display: flex; gap: 8px; }
        input, button { padding: 10px 14px; border: 1px solid #8894a5; border-radius: 6px; font: inherit; }
        input { flex: 1; }
        button { border-color: #19478c; background: #19478c; color: white; cursor: pointer; }
        .error { color: #a32020; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .grid img { display: block; width: 100%; height: 190px; object-fit: contain; background: white; border-radius: 8px; }
    </style>
</head>
<body>
<main>
    <h1>Crawler di immagini</h1>
    <form method="get">
        <label for="url">URL della pagina</label>
        <div>
            <input id="url" name="url" type="url" placeholder="https://esempio.it" value="<?= escape($url) ?>" required>
            <button type="submit">Cerca immagini</button>
        </div>
    </form>

    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?= escape($error) ?></p>
    <?php elseif ($input !== null && $images === []): ?>
        <p>Nessuna immagine trovata.</p>
    <?php elseif ($images !== []): ?>
        <p><?= count($images) ?> <?= count($images) === 1 ? 'immagine trovata' : 'immagini trovate' ?></p>
        <div class="grid">
            <?php foreach ($images as $image): ?>
                <img src="<?= escape($image['src']) ?>" alt="<?= escape($image['alt']) ?>" loading="lazy" referrerpolicy="no-referrer">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
