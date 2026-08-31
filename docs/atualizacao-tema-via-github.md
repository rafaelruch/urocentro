# Atualizar o tema pelo botão "Atualizar" (via GitHub Releases)

Faz o tema `uro-centro` aparecer em *Painel → Atualizações* / *Aparência → Temas*
com "Atualização disponível" e ser atualizado pelo **botão Atualizar** do
WordPress — sem plugin pago, sem FTP.

> Padrão reutilizável da RUCH. Implementado antes no tema `lahr-editorial`
> (`rafaelruch/drraphaellahr`). Aqui: repo público **`rafaelruch/urocentro`**.

---

## 1. Como funciona

```
GitHub Release (tag vX.Y.Z)  ──►  o tema lê a API do GitHub
        ▲                                   │
        │ você publica com bin/release.sh    ▼
   git push + gh release create   WP mostra "Atualização disponível"
                                            │  cliente clica em "Atualizar"
                                            ▼
                            WP baixa o zip do release e reinstala o tema
```

| Peça | Papel |
|------|-------|
| Cabeçalhos do `style.css` | `Version:` (o WP compara com a tag) e `Update URI:` |
| `inc/theme-updater.php` | injeta a atualização + corrige o nome da pasta do zip |
| `bin/release.sh` | bumpa a versão, commita, push e cria o GitHub Release |

Requisitos: **repositório público** (sem token) e **GitHub CLI** (`gh`) autenticado
na máquina de quem publica. O cliente não precisa de nada — só clicar em Atualizar.

---

## 2. Constantes deste tema

```php
define( 'URO_UPDATE_SLUG',   'uro-centro' );           // pasta do tema
define( 'URO_UPDATE_REPO',   'rafaelruch/urocentro' ); // usuario/repo público
define( 'URO_UPDATE_PREFIX', 'urocentro-' );           // zip extrai como <repo>-<tag>/
```

`style.css` precisa ter:

```css
Version: 1.0.0
Update URI: https://github.com/rafaelruch/urocentro
```

A tag `vX.Y.Z` precisa ser **maior** que a `Version:` instalada para aparecer
atualização. `Update URI:` evita que o WordPress.org "sequestre" o slug.

---

## 3. Publicar uma nova versão

```sh
cd wp-content/themes/uro-centro
./bin/release.sh 1.0.1 "o que mudou"
```

O script faz: bump da `Version:` no `style.css` → `git add -A` → commit → push →
tag → `gh release create`.

> **Regra de ouro:** a tag do release precisa apontar para um commit que contenha
> **todos** os arquivos alterados. Por isso o script usa `git add -A` (o modelo
> original usava só `git add style.css`, o que gerava release sem as mudanças).

Depois disso, em produção: *Painel → Atualizações* → **Verificar novamente**
(o cache é de 6h) → marcar o tema → **Atualizar temas**.

---

## 4. O que **NÃO** vem no update

O update troca **arquivos do tema (código)**. Ele **não** traz:

- **Conteúdo/config em ACF** (textos, imagens, campos) — mora no **banco** de cada
  ambiente. Local e produção divergem; conteúdo se edita no **admin de produção**.
- Uploads da Biblioteca de Mídia.
- `wp-config.php` e segredos (ex.: `URO_UAZAPI_TOKEN`) — nunca versionados.
- O **plugin `uro-leads`** — é outro pacote; deploy separado.

Ou seja: **código sobe por release; conteúdo se edita em produção**.

---

## 5. Primeira instalação em produção (uma vez só)

O updater só funciona se ele **já estiver dentro** do tema em produção. Então:

1. Baixe o zip do release (`.../archive/refs/tags/v1.0.0.zip`) ou gere um zip da pasta.
2. *Aparência → Temas → Adicionar novo → Enviar tema* (substituindo o atual).
3. A partir daí, todo novo release aparece como atualização automaticamente.

---

## 6. Referência rápida

- **API:** `GET https://api.github.com/repos/rafaelruch/urocentro/releases/latest`
- **Zip:** `https://github.com/rafaelruch/urocentro/archive/refs/tags/<tag>.zip`
- **Cache:** transient `uro_update_release`, 6h (2h em erro); zerado por
  force-check e ao concluir um update.
- **Comparação:** `version_compare( tag_sem_v, Version_instalada, '>' )`.
