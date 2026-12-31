<?php

if (untrailingslashit(get_option('home')) !==
    'https://staging.eritajcomunidad.cl') {
    WP_CLI::error('La instalacion no es staging.');
}

$id = (int) get_option('page_on_front');
$page = get_post($id);

if (!$id || !$page || $page->post_type !== 'page') {
    WP_CLI::error('No se encontro la pagina de inicio.');
}

$content = json_decode(get_post_meta($id, '_elementor_data', true));

if (!is_array($content)) {
    WP_CLI::error('No se encontraron datos validos de Elementor.');
}

$data = [
    'title' => $page->post_title,
    'slug' => $page->post_name,
    'page_settings' => get_post_meta($id, '_elementor_page_settings', true),
    'content' => $content
];

$json = wp_json_encode(
    $data,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if ($json === false) {
    WP_CLI::error('Error al generar el JSON.');
}

$file = getenv('HOME') . '/eritaj-git/elementor/pages/home.snapshot.json';
$temp = tempnam(dirname($file), '.home-');

if (!$temp || file_put_contents($temp, $json . PHP_EOL) === false
    || !rename($temp, $file)) {
    WP_CLI::error('Error al guardar el archivo.');
}

WP_CLI::success('Home exportada correctamente.');
