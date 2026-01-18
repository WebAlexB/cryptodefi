<?php

declare(strict_types=1);

namespace WCTPG\Services;

use WC_Product_Simple;
use WC_Product_Variable;
use WC_Product_Variation;

if ( ! defined('ABSPATH')) {
    exit;
}

final class ProductGenerator
{
    private AttributeService $attr_service;
    private WpmlService $wpml;

    public function __construct(AttributeService $attr_service, WpmlService $wpml)
    {
        $this->attr_service = $attr_service;
        $this->wpml         = $wpml;
    }

    public function generate(array $args): int
    {
        $count        = (int)($args['count'] ?? 1);
        $type         = (string)($args['type'] ?? 'simple');
        $name_tpl     = (string)($args['name_tpl'] ?? 'Test Product {n}');
        $desc         = (string)($args['desc'] ?? '');
        $stock_qty    = (int)($args['stock_qty'] ?? 0);
        $image_id     = (int)($args['image_id'] ?? 0);
        $cat_id       = (int)($args['cat_id'] ?? 0);
        $attrs        = is_array($args['attrs'] ?? null) ? $args['attrs'] : [];
        $create_terms = ! empty($args['create_terms']);

        $stock_status  = (string)($args['stock_status'] ?? 'instock');
        $regular_price = wc_format_decimal((string)($args['regular_price'] ?? '0'));
        $sale_price    = wc_format_decimal((string)($args['sale_price'] ?? ''));

        $wpml_lang = (string)($args['wpml_lang'] ?? '');

        $created = 0;

        for ($i = 1; $i <= $count; $i++) {
            $name = str_replace('{n}', (string)$i, $name_tpl);

            if ($type === 'variable') {
                $product_id = $this->create_variable(
                    $name,
                    $desc,
                    $stock_qty,
                    $image_id,
                    $cat_id,
                    $attrs,
                    $create_terms,
                    $stock_status,
                    $regular_price,
                    $sale_price
                );
            } else {
                $product_id = $this->create_simple(
                    $name,
                    $desc,
                    $stock_qty,
                    $image_id,
                    $cat_id,
                    $stock_status,
                    $regular_price,
                    $sale_price
                );
            }

            // NEW: WPML language
            if ($product_id && $wpml_lang !== '') {
                $this->wpml->set_post_language($product_id, $wpml_lang);
            }

            if ($product_id) {
                $created++;
            }
        }

        return $created;
    }

    private function create_simple(
        string $name,
        string $desc,
        int $stock_qty,
        int $image_id,
        int $cat_id,
        string $stock_status,
        string $regular_price,
        string $sale_price
    ): int {
        $p = new WC_Product_Simple();
        $p->set_name($name);
        $p->set_description($desc);
        $p->set_status('publish');

        if ($image_id > 0) {
            $p->set_image_id($image_id);
        }
        if ($cat_id > 0) {
            $p->set_category_ids([$cat_id]);
        }

        // PRICE
        if ($regular_price !== '' && (float)$regular_price >= 0) {
            $p->set_regular_price($regular_price);
            $p->set_price($regular_price);
        }
        if ($sale_price !== '' && (float)$sale_price >= 0) {
            $p->set_sale_price($sale_price);
            $p->set_price($sale_price);
        }

        // STOCK
        $p->set_manage_stock(true);

        if ($stock_status === 'outofstock') {
            $p->set_stock_quantity(0);
            $p->set_stock_status('outofstock');
        } else {
            $qty = max(0, $stock_qty);
            $p->set_stock_quantity($qty);
            $p->set_stock_status($qty > 0 ? 'instock' : 'outofstock');
        }

        return (int)$p->save();
    }

    private function create_variable(
        string $name,
        string $desc,
        int $stock_qty,
        int $image_id,
        int $cat_id,
        array $attrs,
        bool $create_terms,
        string $stock_status,
        string $regular_price,
        string $sale_price
    ): int {
        $p = new WC_Product_Variable();
        $p->set_name($name);
        $p->set_description($desc);
        $p->set_status('publish');

        if ($image_id > 0) {
            $p->set_image_id($image_id);
        }
        if ($cat_id > 0) {
            $p->set_category_ids([$cat_id]);
        }

        $product_id = (int)$p->save();
        if ( ! $product_id) {
            return 0;
        }

        $wc_attributes    = [];
        $variation_matrix = [];

        foreach ($attrs as $attr_slug => $row) {
            $enabled    = ! empty($row['enabled']);
            $values_raw = isset($row['values']) ? (string)$row['values'] : '';

            if ( ! $enabled || trim($values_raw) === '') {
                continue;
            }

            $values = array_values(array_filter(array_map('trim', explode('|', $values_raw))));
            if (empty($values)) {
                continue;
            }

            $attr_slug = sanitize_title((string)$attr_slug);
            $taxonomy  = $this->attr_service->get_taxonomy($attr_slug);

            if ( ! taxonomy_exists($taxonomy)) {
                continue;
            }

            $term_ids = [];
            if ($create_terms) {
                $term_ids = $this->attr_service->ensure_terms($taxonomy, $values);
            } else {
                foreach ($values as $v) {
                    $t = get_term_by('name', $v, $taxonomy);
                    if ($t && ! is_wp_error($t)) {
                        $term_ids[] = (int)$t->term_id;
                    }
                }
            }

            $term_slugs = $this->attr_service->get_term_slugs($taxonomy, $term_ids);
            if (empty($term_slugs)) {
                continue;
            }

            $attr = new \WC_Product_Attribute();
            $attr->set_id((int)wc_attribute_taxonomy_id_by_name($attr_slug));
            $attr->set_name($taxonomy);
            $attr->set_options($term_ids);
            $attr->set_visible(true);
            $attr->set_variation(true);

            $wc_attributes[]             = $attr;
            $variation_matrix[$taxonomy] = $term_slugs;
        }

        if (empty($wc_attributes) || empty($variation_matrix)) {
            $p->save();

            return $product_id;
        }

        $p->set_attributes($wc_attributes);
        $p->save();

        $combinations = $this->cartesian($variation_matrix);

        foreach ($combinations as $combo) {
            $v = new WC_Product_Variation();
            $v->set_parent_id($product_id);
            $v->set_status('publish');

            $var_attrs = [];
            foreach ($combo as $tax => $slug) {
                $var_attrs[$tax] = $slug;
            }
            $v->set_attributes($var_attrs);

            // PRICE
            if ($regular_price !== '' && (float)$regular_price >= 0) {
                $v->set_regular_price($regular_price);
                $v->set_price($regular_price);
            }
            if ($sale_price !== '' && (float)$sale_price >= 0) {
                $v->set_sale_price($sale_price);
                $v->set_price($sale_price);
            }

            // STOCK
            $v->set_manage_stock(true);

            if ($stock_status === 'outofstock') {
                $v->set_stock_quantity(0);
                $v->set_stock_status('outofstock');
            } else {
                $qty = max(0, $stock_qty);
                $v->set_stock_quantity($qty);
                $v->set_stock_status($qty > 0 ? 'instock' : 'outofstock');
            }

            $v->save();
        }

        // defaults
        $p = wc_get_product($product_id);
        if ($p instanceof \WC_Product_Variable) {
            $default = [];
            foreach ($variation_matrix as $tax => $slugs) {
                $default[$tax] = $slugs[0] ?? '';
            }
            $p->set_default_attributes($default);
            $p->save();
        }

        return $product_id;
    }

    /**
     * @param  array<string, array<int,string>>  $matrix
     *
     * @return array<int, array<string,string>>
     */
    private function cartesian(array $matrix): array
    {
        $result = [[]];

        foreach ($matrix as $tax => $slugs) {
            $append = [];
            foreach ($result as $product) {
                foreach ($slugs as $slug) {
                    $product2       = $product;
                    $product2[$tax] = $slug;
                    $append[]       = $product2;
                }
            }
            $result = $append;
        }

        return $result;
    }
}
