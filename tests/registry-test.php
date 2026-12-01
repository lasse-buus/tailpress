<?php
$code = tailpress_components_code('button', ['label' => "It's \\ </script>", 'size' => 'sm', 'disabled' => true, 'n' => 2, 'x' => null, 'list' => ['a', 'b'], 'image' => '{{example_image}}']);
tp_assert(str_starts_with($code, "<?php echo component('button', ["), 'code prefix');
tp_assert_contains("'label' => 'It\\'s \\\\ </script>'", $code, 'quotes and backslashes escaped');
tp_assert_contains("'disabled' => true", $code, 'bool literal');
tp_assert_contains("'x' => null", $code, 'null literal');
tp_assert_contains("'list' => [\n", $code, 'nested short array');
tp_assert_not_contains('0 =>', $code, 'list arrays have no keys');
tp_assert_contains("'image' => get_post_thumbnail_id()", $code, 'image placeholder printed as call');
$php = substr($code, 5, -3);
tp_assert(@eval('return function () { ' . str_replace('echo component(', 'return array(', $php) . ' };') instanceof Closure, 'generated code parses');
$resolved = tailpress_components_resolve_example(['a' => ['b' => '{{example_image}}']]);
tp_assert(is_int($resolved['a']['b']), 'placeholder resolved to int');
tp_assert(tailpress_components_example_image_id() === 0 || tailpress_components_example_image_id() > 0, 'example image id is int');
$registry = tailpress_components_registry();
tp_assert(array_keys($registry) === array_values(array_map(fn($e) => $e['slug'], $registry)), 'keyed by slug');
tp_assert(!isset($registry['html']), 'undocumented components excluded');

// Discovery: temporary docs files, removed afterwards.
$tmp = sys_get_temp_dir() . '/tp-registry-' . uniqid();
foreach (['zeta' => 'Zeta', 'alpha' => 'Alpha'] as $slug => $title) {
    mkdir("{$tmp}/{$slug}", 0777, true);
    file_put_contents("{$tmp}/{$slug}/{$slug}-docs.php", "<?php return ['title' => '{$title}', 'description' => '', 'block' => null, 'args' => [], 'examples' => []];");
}
mkdir("{$tmp}/stray", 0777, true);
file_put_contents("{$tmp}/stray/other-docs.php", "<?php return ['title' => 'Stray'];");
$found = tailpress_components_discover($tmp);
tp_assert(array_keys($found) === ['alpha', 'zeta'], 'discovery sorted by title, keyed by slug');
tp_assert(($found['alpha']['slug'] ?? '') === 'alpha', 'discovery adds slug');
tp_assert(!isset($found['stray']) && !isset($found['other']), 'docs file must be named <slug>-docs.php');
foreach (glob("{$tmp}/*/*") as $f) { unlink($f); }
foreach (glob("{$tmp}/*", GLOB_ONLYDIR) as $d) { rmdir($d); }
rmdir($tmp);

// Indexed example images: {{example_image:N}} = Nth newest image, wrapping around.
$tp_ids = tailpress_components_example_image_ids();
tp_assert(array_is_list($tp_ids) && $tp_ids === array_values(array_unique(array_map('intval', $tp_ids))), 'image ids are a unique int list');
$tp_expected = array_map('intval', get_posts([
    'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'image',
    'posts_per_page' => -1, 'orderby' => ['date' => 'DESC', 'ID' => 'DESC'], 'fields' => 'ids',
]));
tp_assert($tp_ids === $tp_expected, 'image ids ordered newest first');
if ($tp_ids) {
    $n = count($tp_ids);
    $r = tailpress_components_resolve_example(['a' => '{{example_image}}', 'b' => '{{example_image:1}}', 'c' => '{{example_image:2}}', 'd' => ['e' => '{{example_image:' . ($n + 1) . '}}']]);
    tp_assert($r['a'] === $tp_ids[0] && $r['b'] === $tp_ids[0], 'bare placeholder equals :1');
    tp_assert($r['c'] === $tp_ids[1 % $n], ':2 is second newest (wraps if only one)');
    tp_assert($r['d']['e'] === $tp_ids[0], ':count+1 wraps to newest');
}
tp_assert(tailpress_components_example_image_pick([10, 20, 30], 1) === 10, 'pick 1 newest');
tp_assert(tailpress_components_example_image_pick([10, 20, 30], 3) === 30, 'pick 3');
tp_assert(tailpress_components_example_image_pick([10, 20, 30], 4) === 10, 'pick wraps');
tp_assert(tailpress_components_example_image_pick([10, 20, 30], 8) === 20, 'pick wraps (8 -> 2)');
tp_assert(tailpress_components_example_image_pick([], 2) === 0, 'empty library gives 0');
foreach (['{{example_image:0}}', '{{example_image:x}}', '{{example_image:-1}}', '{{example_image:}}', '{{example_image:01}}', '{{example_image:1}} ', "{{example_image:1}}\n", '{{example_image:2}} foo', 'x {{example_image}}'] as $bad) {
    $r = tailpress_components_resolve_example(['v' => $bad]);
    tp_assert($r['v'] === $bad, "not a placeholder: " . json_encode($bad));
}
$code = tailpress_components_code('card', ['image_id' => '{{example_image:3}}', 'title' => '{{example_image:2}} foo', 'bad' => '{{example_image:0}}']);
tp_assert_contains("'image_id' => get_post_thumbnail_id()", $code, ':N printed as get_post_thumbnail_id()');
tp_assert_contains("'title' => '{{example_image:2}} foo'", $code, 'embedded text stays a string in code view');
tp_assert_contains("'bad' => '{{example_image:0}}'", $code, 'malformed N stays a string in code view');
