<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function nsc_kenes_github_update( $update, $plugin_data, $plugin_file ) {
    $repository = 'VitalyFiodorov/kenes-elements';
    if ( plugin_basename( __DIR__ . '/native-speaker-card.php' ) !== $plugin_file ) {
        return $update;
    }

    $response = wp_remote_get( "https://api.github.com/repos/{$repository}/releases/latest", [
        'timeout' => 5,
        'headers' => [ 'Accept' => 'application/vnd.github+json' ],
    ] );
    if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
        return $update;
    }

    $release = json_decode( wp_remote_retrieve_body( $response ), true );
    $tag = $release['tag_name'] ?? '';
    if ( ! is_string( $tag ) || ! preg_match( '/^v([0-9]+\.[0-9]+\.[0-9]+)$/D', $tag, $matches ) ) {
        return $update;
    }

    $release_url = "https://github.com/{$repository}/releases";
    $filename = 'Kenes-Elements.zip';
    $package = "{$release_url}/download/{$tag}/{$filename}";
    foreach ( $release['assets'] ?? [] as $asset ) {
        if ( $package === ( $asset['browser_download_url'] ?? '' ) ) {
            return [
                'version' => $matches[1],
                'slug' => 'native-speaker-card',
                'url' => "{$release_url}/tag/{$tag}",
                'package' => $package,
                'requires_php' => '7.4',
            ];
        }
    }

    return $update;
}
