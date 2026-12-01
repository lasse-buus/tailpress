<?php
$html = (string) component('button', ['label' => 'Go', 'href' => '/x']);
tp_assert_contains('bg-primary', $html, 'default variant uses primary');
tp_assert_contains('component-button--default', $html, 'default modifier class');
tp_assert_contains('h-9', $html, 'md size height');
tp_assert_not_contains('!text-white', $html, 'no important overrides');
tp_assert_contains('bg-primary', (string) component('button', ['label' => 'Go', 'variant' => 'primary']), 'primary aliases default');
tp_assert_contains('border-input', (string) component('button', ['label' => 'Go', 'variant' => 'outline']), 'outline variant');
tp_assert_contains('bg-destructive', (string) component('button', ['label' => 'Go', 'variant' => 'destructive']), 'destructive variant');
tp_assert_contains('underline-offset-4', (string) component('button', ['label' => 'Go', 'variant' => 'link']), 'link variant');
$bogus = (string) component('button', ['label' => 'Go', 'variant' => 'nope', 'size' => 'huge']);
tp_assert_contains('component-button--default', $bogus, 'unknown variant falls back to default');
tp_assert_contains('h-9', $bogus, 'unknown size falls back to md');
tp_assert_contains('rel="noopener noreferrer"', (string) component('button', ['label' => 'Go', 'href' => '/x', 'target' => '_blank']), 'blank target keeps rel');
tp_assert(trim((string) component('button', [])) === '', 'no label renders nothing');
$destructive = (string) component('button', ['label' => 'Go', 'variant' => 'destructive']);
tp_assert_contains('text-destructive-foreground', $destructive, 'destructive uses foreground token');
tp_assert_not_contains('text-white', $destructive, 'destructive has no literal white');
