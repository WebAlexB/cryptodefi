<?php
declare(strict_types=1);

namespace WCTPG\Services;

if (!defined('ABSPATH')) exit;

final class AttributeService
{
    /**
     * Returns taxonomy name like "pa_color" by attribute slug "color"
     */
    public function get_taxonomy(string $attr_slug): string
    {
        return wc_attribute_taxonomy_name($attr_slug); // pa_{slug}
    }

    public function ensure_terms(string $taxonomy, array $values): array
    {
        $term_ids = [];

        foreach ($values as $val) {
            $val = trim((string)$val);
            if ($val === '') continue;

            $term = get_term_by('name', $val, $taxonomy);
            if ($term && !is_wp_error($term)) {
                $term_ids[] = (int)$term->term_id;
                continue;
            }

            $created = wp_insert_term($val, $taxonomy);
            if (!is_wp_error($created) && !empty($created['term_id'])) {
                $term_ids[] = (int)$created['term_id'];
            }
        }

        return array_values(array_unique(array_filter($term_ids)));
    }

    public function get_term_slugs(string $taxonomy, array $term_ids): array
    {
        $slugs = [];
        foreach ($term_ids as $id) {
            $t = get_term((int)$id, $taxonomy);
            if ($t && !is_wp_error($t)) {
                $slugs[] = (string)$t->slug;
            }
        }
        return array_values(array_unique(array_filter($slugs)));
    }
}
