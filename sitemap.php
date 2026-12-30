<?php
require __DIR__ . '/includes/bootstrap.php';

$config = app_config();
$siteUrl = rtrim((string) ($config['site_url'] ?? ''), '/');
$parts = parse_url($siteUrl);
if (!is_array($parts) || !isset($parts['scheme'], $parts['host']) || !in_array($parts['scheme'], ['http', 'https'], true)) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Set site_url in config.local.php to the real public website URL before submitting this sitemap to search engines.');
}

$homeUrl = htmlspecialchars($siteUrl . '/', ENT_XML1 | ENT_QUOTES, 'UTF-8');
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $homeUrl ?></loc><changefreq>monthly</changefreq><priority>1.0</priority></url>
</urlset>
