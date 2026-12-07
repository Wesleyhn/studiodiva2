<?php
/**
 * Renderiza o ponto de montagem de uma ilha React (ver src/main.tsx).
 *
 * @param string $name     Nome da ilha: arquivo src/islands/<Nome>.tsx em minúsculas.
 * @param array  $props    Props passadas ao componente (serializadas em JSON).
 * @param string $fallback HTML exibido até o React carregar (e sem JavaScript).
 */
function sd_island(string $name, array $props = [], string $fallback = ''): void {
    printf(
        '<div data-island="%s" data-props="%s">%s</div>',
        esc_attr($name),
        esc_attr(wp_json_encode($props)),
        $fallback
    );
}
