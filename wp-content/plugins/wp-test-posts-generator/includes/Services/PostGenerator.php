<?php
declare(strict_types=1);

namespace WTPG\Services;

if (!defined('ABSPATH')) exit;

final class PostGenerator
{
    private WpmlService $wpml;

    public function __construct(WpmlService $wpml)
    {
        $this->wpml = $wpml;
    }

    public function generate(array $args): int
    {
        $count     = max(1, (int)($args['count'] ?? 1));
        $post_type = sanitize_key((string)($args['post_type'] ?? 'post'));
        $status    = sanitize_key((string)($args['status'] ?? 'draft'));

        $title_tpl = (string)($args['title_tpl'] ?? 'Test Post {n}');
        $content   = (string)($args['content'] ?? '');
        $excerpt   = (string)($args['excerpt'] ?? '');

        $image_id  = (int)($args['image_id'] ?? 0);

        $tax_terms = is_array($args['tax_terms'] ?? null) ? $args['tax_terms'] : [];
        $create_terms = !empty($args['create_terms']);

        $wpml_lang = (string)($args['wpml_lang'] ?? '');
        $pt_obj = get_post_type_object($post_type);
        if (!$pt_obj || empty($pt_obj->public)) {
            return 0;
        }

        $created = 0;

        for ($i = 1; $i <= $count; $i++) {
            $title = str_replace('{n}', (string)$i, $title_tpl);

            $post_id = wp_insert_post([
                'post_type'    => $post_type,
                'post_status'  => $status,
                'post_title'   => $title,
                'post_content' => $content,
                'post_excerpt' => $excerpt,
            ], true);

            if (is_wp_error($post_id) || !$post_id) {
                continue;
            }

            $post_id = (int)$post_id;

            if ($image_id > 0) {
                set_post_thumbnail($post_id, $image_id);
            }
            foreach ($tax_terms as $taxonomy => $data) {
                $taxonomy = sanitize_key((string)$taxonomy);
                if (!taxonomy_exists($taxonomy)) continue;

                $enabled = !empty($data['enabled']);
                if (!$enabled) continue;

                $values_raw = (string)($data['values'] ?? '');
                if (trim($values_raw) === '') continue;

                $values = array_values(array_filter(array_map('trim', explode('|', $values_raw))));
                if (empty($values)) continue;

                $term_ids = [];

                foreach ($values as $val) {
                    $term = get_term_by('name', $val, $taxonomy);

                    if ($term && !is_wp_error($term)) {
                        $term_ids[] = (int)$term->term_id;
                        continue;
                    }

                    if ($create_terms) {
                        $created_term = wp_insert_term($val, $taxonomy);
                        if (!is_wp_error($created_term) && !empty($created_term['term_id'])) {
                            $term_ids[] = (int)$created_term['term_id'];
                        }
                    }
                }

                $term_ids = array_values(array_unique(array_filter($term_ids)));

                if (!empty($term_ids)) {
                    wp_set_object_terms($post_id, $term_ids, $taxonomy, false);
                }
            }
            if ($wpml_lang !== '') {
                $this->wpml->set_post_language($post_id, $post_type, $wpml_lang);
            }

            $created++;
        }

        return $created;
    }
}
