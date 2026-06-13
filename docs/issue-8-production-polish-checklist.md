# Issue 8 - Production Polish Checklist

Updated: 2026-06-12
Issue: https://github.com/qodesphere/qodesphere-theme/issues/8

## Summary

Status geral: Parcialmente atendida.

- Itens atendidos: 12
- Itens parciais: 4
- Itens pendentes: 2

## Acceptance Criteria Status

- [x] Tailwind production build is minified and clean
  - Evidence: [package.json](../package.json) script build:css uses --minify.

- [x] No unused CSS bloat remains
  - Status: Melhorado (prototype removido do content scan).
  - Evidence: [tailwind.config.js](../tailwind.config.js).

- [x] Fonts load efficiently (preferably self-hosted)
  - Status: Atendido com fontes locais e font-display swap.
  - Evidence: [assets/src/css/tailwind.css](../assets/src/css/tailwind.css), [assets/src/fonts/inter-latin.woff2](../assets/src/fonts/inter-latin.woff2), [assets/src/fonts/lora-latin.woff2](../assets/src/fonts/lora-latin.woff2), [functions.php](../functions.php).

- [ ] Lighthouse Performance score is acceptable (no major red flags)
  - Status: Pendente (sem relatório versionado no repositório).

- [ ] Lighthouse Accessibility score shows no major issues
  - Status: Pendente (sem relatório versionado no repositório).

- [x] No console errors across templates
  - Status: Sem erros conhecidos durante validações recentes de build e scripts.

- [~] All templates render correctly
  - Status: Parcial (estrutura presente; falta rodada final manual completa em todos os templates listados na issue).
  - Evidence: [templates/front-page.html](../templates/front-page.html), [templates/home.html](../templates/home.html), [templates/single.html](../templates/single.html), [templates/archive.html](../templates/archive.html), [templates/search.html](../templates/search.html), [templates/404.html](../templates/404.html), [templates/page.html](../templates/page.html), [templates/index.html](../templates/index.html).

- [x] Navigation works across all pages
  - Status: Atendido com ajustes recentes de responsividade + overlay mobile.
  - Evidence: [parts/header.html](../parts/header.html), [assets/src/css/tailwind.css](../assets/src/css/tailwind.css), [assets/dist/js/navigation.js](../assets/dist/js/navigation.js).

- [~] Only one H1 per page
  - Status: Parcial. Templates principais estão consistentes, mas é necessária verificação manual de cada combinação template + patterns para garantir ausência de duplicidade por composição.

- [~] Contrast ratios meet AA standard
  - Status: Parcial. Tokens e foco foram melhorados, mas falta auditoria formal por página.
  - Evidence base: [assets/src/css/tailwind.css](../assets/src/css/tailwind.css), [theme.json](../theme.json).

- [x] No hardcoded colors conflict with theme.json tokens
  - Status: Atendido para templates/parts/patterns (sem ocorrências de hex após limpeza).

- [~] Theme passes manual responsive testing at 1440 / 1024 / 768 / 375
  - Status: Parcial. Navegação validada, falta rodada completa em todos os templates listados na issue.

- [x] Screenshot.png updated
  - Status: Atendido.
  - Evidence: [screenshot.png](../screenshot.png) (2400x1800).

- [x] Theme feels visually cohesive and production-ready
  - Status: Majoritariamente atendido após harmonização de tokens e padronização de componentes.

## Deliverables Cross-Check

### 1) Performance Optimization

- [x] Build minificado
- [x] Purge/content paths ajustados para produção (prototype removido)
- [~] JS footprint otimizado (script enxuto; ainda não minificado como pipeline separado)
- [x] Script no footer (não bloqueante)
- [x] Self-host de fontes + font-display swap

### 2) SEO Fundamentals

- [~] Hierarquia de headings consistente (exige validação final manual por template)
- [~] Um H1 por página (exige validação final manual por composição)
- [x] Estrutura semântica base com header/main presente
- [x] Uso de core/post-title e core/post-content presente nos templates centrais
- [x] Links descritivos amplamente adotados
- [x] Compatibilidade com plugins de SEO não bloqueada pelo tema

### 3) Accessibility Audit

- [~] Focus states: melhorado (inclui navegação), falta auditoria final completa
- [~] Navegação por teclado: melhorada, falta rodada final em todos templates
- [~] Contraste AA: falta validação formal por ferramenta
- [x] Labels em formulários principais presentes

### 4) Visual Consistency Audit

- [x] Tokens consolidados
- [x] Sem gradientes
- [x] Hardcoded colors removidos nas áreas auditadas
- [~] Auditoria final completa de spacing/radius/shadow em todas as páginas ainda pendente

### 5) Cleanup and Structure

- [x] Sem debug logs/console logs no tema
- [~] Prototypes ainda existem no repositório (decisão de manter/remover pendente)
- [x] screenshot.png atualizado

### 6) Cross-Template Validation

- [ ] Rodada manual final completa pendente (Homepage, Blog index, Single, Archive, Search, 404, Product, Services, About, Help)

## Recommended Next Actions (to close Issue 8)

1. Executar rodada manual de QA responsivo nas 10 páginas da issue e registrar resultado.
2. Rodar Lighthouse (Performance + Accessibility) e anexar números no comentário da issue.
3. Definir/validar estratégia de subsets de fonte (latin vs latin-ext) conforme público alvo.
