<?php
/**
 * Components page views.
 *
 * @package TailPress
 */

$tp_registry = tailpress_components_registry();

$tp_overview = tailpress_components_page_view(null);
foreach ($tp_registry as $slug => $entry) {
    tp_assert_contains(esc_html($entry['title']), $tp_overview, "overview lists {$slug} title");
    tp_assert_contains('?component=' . $slug, $tp_overview, "overview links {$slug}");
}

$tp_detail = tailpress_components_page_view('accordion');
$tp_accordion = $tp_registry['accordion'];
tp_assert_contains(esc_html($tp_accordion['title']), $tp_detail, 'detail has title');
tp_assert_contains('Block available', $tp_detail, 'detail has block badge');
tp_assert_contains('role="tablist"', $tp_detail, 'detail has tablist');
tp_assert_contains('<table', $tp_detail, 'detail has args table');
$tp_code = esc_html(tailpress_components_code('accordion', $tp_accordion['examples'][0]['args']));
tp_assert(preg_match('#<pre[^>]*><code[^>]*>' . preg_quote($tp_code, '#') . '</code></pre>#', $tp_detail) === 1, 'detail code panel holds generated code');
tp_assert_contains('data-copy-target', $tp_detail, 'detail has copy button');

$tp_button = tailpress_components_page_view('button');
tp_assert_not_contains('Block available', $tp_button, 'component-only entry has no block badge');

foreach ($tp_registry as $slug => $entry) {
    $view = tailpress_components_page_view($slug);
    tp_assert(substr_count($view, 'aria-current="page"') === 1, "{$slug}: one aria-current in sidebar");
    tp_assert(preg_match('#aria-current="page"[^>]*>\s*' . preg_quote(esc_html($entry['title']), '#') . '#', $view) === 1
        || preg_match('#href="[^"]*component=' . $slug . '"[^>]*aria-current="page"#', $view) === 1, "{$slug}: active link marked");
    foreach ($tp_registry as $other => $o) {
        tp_assert_contains('component=' . $other, $view, "{$slug}: sidebar lists {$other}");
    }
}

foreach (['nope', '"><script>alert(1)</script>'] as $bad) {
    $view = tailpress_components_page_view($bad);
    tp_assert($view === $tp_overview, 'unknown slug falls back to overview');
    tp_assert_not_contains('<script>alert', $view, 'unknown slug is never echoed raw');
}
