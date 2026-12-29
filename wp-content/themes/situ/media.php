<?php
// Keep the originals in the Media Library and serve responsive WebP copies on the site.
function situ_webp_variants( $metadata, $id ) {
    if ( ! in_array( get_post_mime_type( $id ), array( 'image/jpeg', 'image/png' ), true ) || empty( $metadata['width'] ) ) {
        return $metadata;
    }
    $source = get_attached_file( $id );
    if ( ! $source || ! is_file( $source ) ) {
        return $metadata;
    }
    $width = (int) $metadata['width'];
    $variants = array();
    foreach ( array( 400, 768, 1280, 1440, 1920 ) as $target ) {
        $target = min( $target, $width );
        $filename = basename( $source ) . '-situ-' . $target . '.webp';
        $path = dirname( $source ) . '/' . $filename;
        $editor = wp_get_image_editor( $source );
        if ( is_wp_error( $editor ) ) {
            break;
        }
        if ( $target < $width && is_wp_error( $editor->resize( $target, null ) ) ) {
            continue;
        }
        $editor->set_quality( 74 );
        $saved = $editor->save( $path, 'image/webp' );
        if ( ! is_wp_error( $saved ) ) {
            $variants[$target] = $filename;
        }
        if ( $target === $width ) {
            break;
        }
    }
    if ( $variants ) {
        $metadata['situ_webp'] = $variants;
    }
    return $metadata;
}
add_filter( 'wp_generate_attachment_metadata', 'situ_webp_variants', 10, 2 );

add_action( 'delete_attachment', function ( $id ) {
    $metadata = wp_get_attachment_metadata( $id );
    if ( empty( $metadata['situ_webp'] ) ) {
        return;
    }
    foreach ( $metadata['situ_webp'] as $file ) {
        wp_delete_file_from_directory( dirname( get_attached_file( $id ) ) . '/' . basename( $file ), wp_get_upload_dir()['basedir'] );
    }
} );

function situ_media_sources( $id ) {
    $metadata = wp_get_attachment_metadata( $id );
    if ( empty( $metadata['situ_webp'] ) ) {
        return array();
    }
    $directory = trailingslashit( dirname( wp_get_attachment_url( $id ) ) );
    return array_map( function ( $name ) use ( $directory ) {
        return $directory . $name;
    }, $metadata['situ_webp'] );
}

function situ_photo( $id, $class = '', $sizes = '100vw', $priority = false ) {
    if ( ! $id ) {
        return '';
    }
    $attributes = array(
        'class' => $class,
        'sizes' => $sizes,
        'loading' => $priority ? 'eager' : 'lazy',
        'decoding' => 'async',
    );
    if ( $priority ) {
        $attributes['fetchpriority'] = 'high';
    }
    $sources = situ_media_sources( $id );
    if ( $sources ) {
        $candidates = array();
        foreach ( $sources as $width => $url ) {
            $candidates[] = $url . ' ' . $width . 'w';
        }
        $attributes['src'] = end( $sources );
        $attributes['srcset'] = implode( ', ', $candidates );
    }
    return wp_get_attachment_image( $id, 'full', false, $attributes );
}

function situ_photo_url( $id ) {
    $sources = situ_media_sources( $id );
    return $sources[768] ?? ( $sources ? end( $sources ) : wp_get_attachment_image_url( $id, 'full' ) );
}
