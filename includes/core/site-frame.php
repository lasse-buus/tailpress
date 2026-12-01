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

if (!function_exists('tailpress_footer_grid_classes')) {
    /**
     * Footer grid classes for a given number of menu columns.
     *
     * Literal class strings so Tailwind generates them. Brand column sits
     * beside the menu columns from md; at lg the brand gets 2fr and each menu
     * column 1fr. Five or more columns wrap in rows of four beside the brand.
     *
     * @return array{grid:string,brand:string}
     */
    function tailpress_footer_grid_classes(int $count): array
    {
        $templates = [
            1 => 'lg:grid-cols-[2fr_repeat(1,minmax(0,1fr))]',
            2 => 'lg:grid-cols-[2fr_repeat(2,minmax(0,1fr))]',
            3 => 'lg:grid-cols-[2fr_repeat(3,minmax(0,1fr))]',
            4 => 'lg:grid-cols-[2fr_repeat(4,minmax(0,1fr))]',
        ];

        if ($count <= 0) {
            return ['grid' => '', 'brand' => ''];
        }

        return [
            'grid' => 'md:grid-cols-2 ' . $templates[min($count, 4)],
            'brand' => $count > 4 ? 'lg:row-span-2' : '',
        ];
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
