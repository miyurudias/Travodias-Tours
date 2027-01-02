$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '../Travodias_Web')).Path
$ext = Join-Path (Split-Path (php -r "echo PHP_BINARY;")) ext
$env:TRAVODIAS_LOCAL = '1'
$phpArgs = @('-d',"extension_dir=$ext",'-d','extension=pdo_sqlite','-d','extension=fileinfo')
if (!(Test-Path (Join-Path $PSScriptRoot 'runtime/local.sqlite'))) {
    php @phpArgs (Join-Path $PSScriptRoot 'init-local.php')
}
php @phpArgs -S 127.0.0.1:8080 -t $root (Join-Path $PSScriptRoot 'router.php')
