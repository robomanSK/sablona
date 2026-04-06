<?php
function loadSiteConfig(): array {
  static $config = null;

  if ($config !== null) {
    return $config;
  }

  $configFile = __DIR__ . '/data/site.json';

  if (!is_file($configFile)) {
    $config = [];
    return $config;
  }

  $json = file_get_contents($configFile);
  $decoded = json_decode($json, true);

  $config = is_array($decoded) ? $decoded : [];

  return $config;
}

function getPageTitle($pageKey, $defaultTitle = 'Moja stránka') {
  $config = loadSiteConfig();

  if (isset($config['titles'][$pageKey])) {
    return $config['titles'][$pageKey];
  }

  return $defaultTitle;
}
?>