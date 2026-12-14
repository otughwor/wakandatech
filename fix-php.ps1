$phpDir = 'C:\Users\USER\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe'
$ini = Join-Path $phpDir 'php.ini'
$developmentIni = Join-Path $phpDir 'php.ini-development'

if (-not (Test-Path $ini)) {
    Copy-Item $developmentIni $ini
}

$required = @('openssl', 'pdo_sqlite', 'sqlite3', 'mbstring', 'dom', 'filter', 'libxml', 'xmlwriter', 'tokenizer')
$content = Get-Content $ini
$content = $content | ForEach-Object {
    if ($_ -match '^;?extension_dir\s*=') {
        'extension_dir = "' + (Join-Path $phpDir 'ext') + '"'
    } elseif ($_ -match '^;?extension=([a-zA-Z0-Z_-]+)$') {
        $name = $matches[1]
        if ($required -contains $name) {
            'extension=' + $name
        } else {
            $_
        }
    } else {
        $_
    }
}
Set-Content $ini $content

php --ini
php -m | Select-String 'openssl|sqlite|mbstring|dom|filter|libxml|xmlwriter|tokenizer|PDO'
