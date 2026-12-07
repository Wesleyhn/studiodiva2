<?php
const SD_VITE_SERVER = 'http://localhost:5173';
const SD_VITE_ENTRY  = 'src/main.tsx';

function sd_vite_is_dev(): bool {
    if (!defined('VITE_DEV') || !VITE_DEV) {
        return false;
    }
    // ?vite=build força os arquivos de dist/ mesmo em desenvolvimento (para testar o build)
    return ($_GET['vite'] ?? '') !== 'build';
}

add_action('wp_head', function () {
    if (sd_vite_is_dev()) {
        $s = SD_VITE_SERVER;
        // Preamble obrigatório do React Fast Refresh
        echo <<<HTML
<script type="module">
  import RefreshRuntime from '{$s}/@react-refresh'
  RefreshRuntime.injectIntoGlobalHook(window)
  window.\$RefreshReg\$ = () => {}
  window.\$RefreshSig\$ = () => (type) => type
  window.__vite_plugin_react_preamble_installed__ = true
</script>
<script type="module" src="{$s}/@vite/client"></script>
<script type="module" src="{$s}/src/main.tsx"></script>
HTML;
        return;
    }

    $manifest_path = get_theme_file_path('dist/.vite/manifest.json');
    if (!file_exists($manifest_path)) {
        // Sem build o site sai sem CSS/JS: deixa o motivo visível no código-fonte
        echo "\n<!-- studiodiva: dist/.vite/manifest.json não encontrado. Rode `npm run build` e envie a pasta dist/ (inclusive a pasta oculta .vite). -->\n";
        return;
    }

    $manifest = json_decode(file_get_contents($manifest_path), true);
    $entry    = $manifest[SD_VITE_ENTRY] ?? null;
    if (!$entry) {
        echo "\n<!-- studiodiva: entrada " . esc_html(SD_VITE_ENTRY) . " não está no manifest. Rode `npm run build` de novo. -->\n";
        return;
    }

    foreach ($entry['css'] ?? [] as $css) {
        printf('<link rel="stylesheet" href="%s">', esc_url(get_theme_file_uri("dist/$css")));
    }
    printf('<script type="module" src="%s"></script>', esc_url(get_theme_file_uri("dist/{$entry['file']}")));
});