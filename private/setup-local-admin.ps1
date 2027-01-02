$ErrorActionPreference = 'Stop'
$ext = Join-Path (Split-Path (php -r "echo PHP_BINARY;")) ext
$env:TRAVODIAS_LOCAL = '1'
try {
    $env:TRAVODIAS_ADMIN_USER = Read-Host 'Username (3-50 letters, digits or underscores)'
    $env:TRAVODIAS_ADMIN_EMAIL = Read-Host 'Email'
    $secret = Read-Host 'Password (15-72 bytes)' -AsSecureString
    $env:TRAVODIAS_ADMIN_PASSWORD = [System.Net.NetworkCredential]::new('', $secret).Password
    if ($env:TRAVODIAS_ADMIN_PASSWORD.Trim() -cne $env:TRAVODIAS_ADMIN_PASSWORD) {
        throw 'Avoid leading or trailing spaces in your password.'
    }
    php -d "extension_dir=$ext" -d extension=pdo_sqlite (Join-Path $PSScriptRoot 'create-admin.php')
} finally {
    $env:TRAVODIAS_ADMIN_PASSWORD = $null
    $env:TRAVODIAS_ADMIN_EMAIL = $null
    $env:TRAVODIAS_ADMIN_USER = $null
    if ($secret) { $secret.Dispose() }
}
