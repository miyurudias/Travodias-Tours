<?php
if (PHP_SAPI !== 'cli') exit;
if (!extension_loaded('pdo_sqlite')) exit("Enable pdo_sqlite first.\n");
$dir = __DIR__.'/runtime';
if (!is_dir($dir)) mkdir($dir,0700,true);
$file = "$dir/local.sqlite";
if (file_exists($file)) exit("Existing database kept.\n");
// Translate the repository's fixed MySQL seed for local preview only.
$sql = file_get_contents(__DIR__.'/database.sql');
$sql = preg_replace('/^(SET |START TRANSACTION|COMMIT|ON DUPLICATE KEY UPDATE).*$/m', '', $sql);
$sql = preg_replace('/\) ENGINE=.*?;/', ');', $sql);
$sql = str_replace(['INT AUTO_INCREMENT PRIMARY KEY','UNIQUE KEY `type_name`',"\\'"],
    ['INTEGER PRIMARY KEY','UNIQUE',"''"], $sql);
$sql = preg_replace('/\)\s*(?=--|\z)/', ");\n", $sql);
$sql = str_replace('\"', '"', $sql);
$pdo = new PDO('sqlite::memory:');
$pdo->exec($sql);
foreach (['admins','inquiries','categories','destinations','moments','packages','faqs','testimonials'] as $table) {
    echo "$table: ".$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn().PHP_EOL;
}
$pdo->exec('VACUUM INTO '.$pdo->quote($file));
