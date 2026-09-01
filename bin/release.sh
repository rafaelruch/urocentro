#!/bin/sh
# Publica uma nova versão do tema (bump + commit + push + GitHub Release).
# Uso: ./bin/release.sh 1.0.1 "o que mudou"
set -e
VER="$1"; NOTES="${2:-Nova versão $1}"; REPO="rafaelruch/urocentro"
[ -z "$VER" ] && { echo "Uso: ./bin/release.sh 1.0.1 \"notas\""; exit 1; }
cd "$(dirname "$0")/.."

# Bump da versão no cabeçalho do tema (é o que o WordPress compara).
sed -i '' "s/^Version: .*/Version: $VER/" style.css

# add -A: garante que a tag do release contenha TODOS os arquivos alterados,
# não só o style.css (esse é o erro clássico — release sem as mudanças).
git add -A
git commit -m "release: v$VER — $NOTES" -m "Co-Authored-By: Claude Opus 5 <noreply@anthropic.com>"
git push origin main
git tag "v$VER"
git push origin "v$VER"
gh release create "v$VER" -R "$REPO" --verify-tag --title "v$VER" --notes "$NOTES"
echo "✅ Release v$VER publicado. Em produção: Painel → Atualizações → Verificar novamente."
