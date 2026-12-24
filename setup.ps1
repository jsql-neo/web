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
