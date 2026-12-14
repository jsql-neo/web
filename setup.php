<?php
/**
 * jsql-neo installer (English)
 * curl -fsSL https://jsql.vexify.top/setup | bash
 * iwr https://jsql.vexify.top/setup?ps1 | iex
 */

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Content-Type-Options: nosniff');

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

if (isset($_GET['bash']) || isset($_GET['sh'])) { output_bash(); exit; }
if (isset($_GET['ps1'])  || isset($_GET['powershell'])) { output_ps1(); exit; }

$isWindows = stripos($ua, 'Windows') !== false
          || stripos($ua, 'PowerShell') !== false
          || stripos($ua, 'Win32') !== false;

if ($isWindows) { output_ps1(); } else { output_bash(); }
exit;

function output_bash() {
echo <<<'BASH'
#!/bin/bash
set -e

echo "🚀 jsql-neo Installer"
echo "Choose install mode:"
echo "  1) Global install (use jsql anywhere)"
echo "  2) Local install (in a project dir)"
read -rp "Enter choice (1/2): " choice < /dev/tty

local_mode=false
if [ "$choice" = "2" ]; then
  local_mode=true
  read -rp "Enter project directory path: " project_dir < /dev/tty
  if [ -z "$project_dir" ]; then
    echo "❌ Directory cannot be empty"
    exit 1
  fi
  mkdir -p "$project_dir"
  cd "$project_dir"
  echo "📁 Changed to: $project_dir"
fi

echo "🔍 Checking Node.js..."

if command -v node >/dev/null 2>&1; then
  echo "✅ node found: $(node -v)"
else
  echo "⚠️  node not found, installing..."
  if [[ "$OSTYPE" == "darwin"* ]]; then
    if command -v brew >/dev/null 2>&1; then brew install node
    else echo "❌ Install Homebrew first"; exit 1; fi
  else
    curl -fsSL https://deb.nodesource.com/setup_lts.x | sudo -E bash -
    sudo apt-get install -y nodejs
  fi
  echo "✅ Node.js installed: $(node -v)"
fi

export JSQL_GHPROXY="https://gh-proxyjsql-neoworkerapi.vexify.de5.net/"
export JSQL_GHPROXY_TOKEN="NkUbD165V_1iPvEeGRcAfNEv4cqv5WRLn1NfjgBzIMpo9gq5CBH10Rl5ZPmt7RGCh3kyaZU4Nc6pLhHHbvzc9w"

echo "📦 Installing jsql-neo..."

if $local_mode; then
  [ ! -f "package.json" ] && npm init -y
  # Local install cannot use the --allow-scripts CLI flag directly
  # Write .npmrc to allow jsql-neo's postinstall
  if [ -f ".npmrc" ]; then
    grep -qF 'allow-scripts[]=jsql-neo' .npmrc || echo 'allow-scripts[]=jsql-neo' >> .npmrc
  else
    echo 'allow-scripts[]=jsql-neo' > .npmrc
  fi
  npm install jsql-neo
  echo "🎉 jsql-neo installed locally!"; echo "💡 Usage: npx jsql serve"
else
  # Global install: --allow-scripts=jsql-neo syntax is correct, keep it
  npm install -g jsql-neo --allow-scripts=jsql-neo
  echo "🎉 jsql-neo installed globally!"; echo "💡 Usage: jsql serve"
fi
BASH;
}

function output_ps1() {
echo <<<'PS1'
Write-Host "🚀 jsql-neo Installer"
Write-Host "Choose install mode:"
Write-Host "  1) Global install (use jsql anywhere)"
Write-Host "  2) Local install (in a project dir)"
$choice = Read-Host "Enter choice (1/2)"

$localMode = ($choice -eq '2')
if ($localMode) {
    $dir = Read-Host "Enter project directory path"
    if ([string]::IsNullOrWhiteSpace($dir)) { Write-Host "❌ Directory cannot be empty"; exit 1 }
    New-Item -ItemType Directory -Force -Path $dir | Out-Null
    Set-Location $dir
    Write-Host "📁 Changed to: $dir"
}

if (Get-Command node -ErrorAction SilentlyContinue) {
    Write-Host "✅ node found: $(node -v)"
} else {
    winget install --id OpenJS.NodeJS.LTS --exact --silent --accept-package-agreements --accept-source-agreements
    $env:Path = [System.Environment]::GetEnvironmentVariable("Path","Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path","User")
    Write-Host "✅ Node.js installed: $(node -v)"
}

Write-Host "📦 Installing jsql-neo..."

$env:JSQL_GHPROXY       = "https://gh-proxyjsql-neoworkerapi.vexify.de5.net/"
$env:JSQL_GHPROXY_TOKEN = "NkUbD165V_1iPvEeGRcAfNEv4cqv5WRLn1NfjgBzIMpo9gq5CBH10Rl5ZPmt7RGCh3kyaZU4Nc6pLhHHbvzc9w"

if ($localMode) {
    if (-not (Test-Path "package.json")) { npm init -y }
    # Local install: write .npmrc to allow allow-scripts
    $npmrcLine = 'allow-scripts[]=jsql-neo'
    if (Test-Path ".npmrc") {
        $content = Get-Content ".npmrc" -Raw
        if ($content -notmatch [regex]::Escape($npmrcLine)) {
            Add-Content -Path ".npmrc" -Value $npmrcLine
        }
    } else {
        Set-Content -Path ".npmrc" -Value $npmrcLine
    }
    npm install jsql-neo
    Write-Host "🎉 jsql-neo installed locally!`n💡 Usage: npx jsql serve"
} else {
    # Global install: keep --allow-scripts=jsql-neo
    npm install -g jsql-neo --allow-scripts=jsql-neo
    Write-Host "🎉 jsql-neo installed globally!`n💡 Usage: jsql serve"
}
PS1;
}
