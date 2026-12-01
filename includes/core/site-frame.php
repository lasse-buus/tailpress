<?php
/**
 * Helpers for the site header and footer.
 */

if (!function_exists('tailpress_site_logo')) {
    function tailpress_site_logo(string $class = ''): string
    {
        $id = (int) get_field('logo', 'option');
        if (!$id) {
            return '';
        }
        $alt = trim((string) get_post_meta($id, '_wp_attachment_image_alt', true));

        return (string) wp_get_attachment_image($id, 'medium', false, [
            'class' => $class,
            'alt' => $alt !== '' ? $alt : get_bloginfo('name'),
        ]);
    }
}

if (!function_exists('tailpress_header_cta')) {
    function tailpress_header_cta(): ?array
    {
        $cta = get_field('header_cta', 'option');

        return is_array($cta) && !empty($cta['url']) ? $cta : null;
    }
}

if (!function_exists('tailpress_footer_columns')) {
    function tailpress_footer_columns(): array
    {
        $locations = get_nav_menu_locations();
        if (empty($locations['footer'])) {
            return [];
        }
        $items = wp_get_nav_menu_items($locations['footer']);
        if (!$items) {
            return [];
        }

        $columns = [];
        foreach ($items as $item) {
            if ((int) $item->menu_item_parent === 0) {
                $columns[(int) $item->ID] = [
                    'title' => $item->title,
                    'url' => $item->url,
                    'links' => [],
                ];
            }
        }
        foreach ($items as $item) {
            $parent = (int) $item->menu_item_parent;
            if ($parent && isset($columns[$parent])) {
                $columns[$parent]['links'][] = [
                    'title' => $item->title,
                    'url' => $item->url,
                    'target' => (string) $item->target,
                ];
            }
        }

        return array_values($columns);
    }
}

if (!function_exists('tailpress_contact_details')) {
    function tailpress_contact_details(): array
    {
        $out = [];
        $address = trim((string) get_field('address', 'option'));
        $mail = trim((string) get_field('mail', 'option'));
        $phone = trim((string) get_field('phone', 'option'));

        if ($address !== '') {
            $out[] = ['type' => 'address', 'label' => $address, 'href' => null];
        }
        if ($mail !== '') {
            $out[] = ['type' => 'mail', 'label' => $mail, 'href' => 'mailto:' . antispambot($mail)];
        }
        if ($phone !== '') {
            $out[] = ['type' => 'phone', 'label' => $phone, 'href' => 'tel:' . preg_replace('/[^\d+]/', '', $phone)];
        }

        return $out;
    }
}
