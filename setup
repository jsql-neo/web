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
