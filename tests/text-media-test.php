<?php
$img = get_posts(['post_type' => 'attachment', 'post_mime_type' => 'image', 'numberposts' => 1, 'fields' => 'ids']);
$img_id = $img[0] ?? 0;
$temp_id = 0;
if (!$img_id) {
    $up = wp_upload_bits('tp-test.png', null, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4nGP4z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg=='));
    if (empty($up['error'])) {
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $temp_id = wp_insert_attachment(['post_mime_type' => 'image/png', 'post_title' => 'tp-test', 'post_status' => 'inherit'], $up['file']);
        wp_update_attachment_metadata($temp_id, wp_generate_attachment_metadata($temp_id, $up['file']));
        $img_id = $temp_id;
    }
}
$base = ['title' => 'Hello', 'kicker' => 'New', 'content' => '<script>x</script><p>Body</p>'];

$none = (string) component('text-media', $base);
tp_assert_not_contains('<figure', $none, 'no image: no figure');
tp_assert_not_contains('<script>', $none, 'content sanitised');
tp_assert_contains('<h2', $none, 'default title level 2');
tp_assert_contains('<h3', (string) component('text-media', $base + ['title_level' => 3]), 'title_level 3');
tp_assert_contains('<h2', (string) component('text-media', $base + ['title_level' => 'abc']), 'non-numeric title_level falls back to 2');
tp_assert_contains('component-button', (string) component('text-media', $base + ['actions' => [['label' => 'Go', 'url' => '/x']]]), 'actions render buttons');

if ($img_id) {
    $left = (string) component('text-media', $base + ['image' => $img_id, 'media_position' => 'left']);
    $right = (string) component('text-media', $base + ['image' => $img_id, 'media_position' => 'right']);
    $bogus = (string) component('text-media', $base + ['image' => $img_id, 'media_position' => 'nope']);
    tp_assert_contains('<img', $left, 'renders img');
    tp_assert_contains('md:order-first', $left, 'left: order-first');
    tp_assert_not_contains('md:order-first', $right, 'right: no order-first');
    tp_assert_not_contains('md:order-first', $bogus, 'unknown position behaves as right');
    foreach ([$left, $right] as $html) {
        tp_assert(strpos($html, 'Hello') < strpos($html, '<figure'), 'text column first in source');
    }
    tp_assert_contains('<figure', (string) component('text-media', $base + ['image' => ['ID' => $img_id]]), 'ACF array image');
} else {
    echo "SKIP: no image attachment\n";
}
if ($temp_id) {
    wp_delete_attachment($temp_id, true);
}
