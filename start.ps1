param(
    [int]$Port = 8124,
    [string]$HostAddress = '127.0.0.1',
    [switch]$NoBrowser
)

# PHP potrafi wypisywać ostrzeżenia startowe na stderr; nie przerywajmy z tego
# powodu uruchamiania serwera.
$ErrorActionPreference = 'Continue'
Set-Location -LiteralPath $PSScriptRoot

if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host 'Nie znaleziono PHP w PATH. Zainstaluj PHP 8.4+ i dodaj go do zmiennej PATH.' -ForegroundColor Red
    exit 1
}

$version = (& php -r 'echo PHP_VERSION;' 2>$null)
$version = (($version | Out-String).Trim() -split "`n" | Select-Object -Last 1)

$compiler = (& php scripts/compiler-info.php 2>$null)
$compiler = (($compiler | Out-String).Trim() -split "`n" | Select-Object -Last 1)

$url = "http://${HostAddress}:${Port}/"

Write-Host ''
Write-Host '  CppQuest - interaktywna akademia C++' -ForegroundColor Cyan
Write-Host "  PHP $version - $url" -ForegroundColor DarkGray
if ($compiler -eq 'BRAK' -or [string]::IsNullOrWhiteSpace($compiler)) {
    Write-Host '  Kompilator C++: nie znaleziono (zadania nie będą działać)' -ForegroundColor Yellow
    Write-Host '  Zainstaluj Visual Studio z obciążeniem C++ lub MinGW-w64 / LLVM.' -ForegroundColor DarkGray
} else {
    Write-Host "  Kompilator C++: $compiler" -ForegroundColor DarkGray
}
Write-Host '  Zatrzymanie serwera: Ctrl+C' -ForegroundColor DarkGray
Write-Host ''

if (-not $NoBrowser) {
    Start-Job -ScriptBlock {
        param($target)
        Start-Sleep -Milliseconds 1200
        Start-Process $target
    } -ArgumentList $url | Out-Null
}

& php -S "${HostAddress}:${Port}" -t public
