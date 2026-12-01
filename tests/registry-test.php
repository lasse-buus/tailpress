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
