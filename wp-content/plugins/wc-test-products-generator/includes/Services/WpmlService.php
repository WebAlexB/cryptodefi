<?php
declare(strict_types=1);

namespace WCTPG\Services;

if (!defined('ABSPATH')) exit;

final class WpmlService
{
    public function is_active(): bool
    {
        return defined('ICL_SITEPRESS_VERSION') && function_exists('apply_filters');
    }

    /**
     * @return array<string,string> [code => label]
     */
    public function get_languages(): array
    {
        if (!$this->is_active()) return [];
        $langs = apply_filters('wpml_active_languages', null, ['skip_missing' => 0, 'orderby' => 'code']);
        if (!is_array($langs)) return [];

        $out = [];
        foreach ($langs as $code => $data) {
            $label = '';
            if (is_array($data)) {
                $label = (string)($data['native_name'] ?? ($data['translated_name'] ?? $code));
            } else {
                $label = (string)$code;
            }
            $out[(string)$code] = $label;
        }

        return $out;
    }

    public function get_default_language(): string
    {
        if (!$this->is_active()) return '';
        $default = apply_filters('wpml_default_language', null);
        return is_string($default) ? $default : '';
    }

    /**
     * Set language for product post ID.
     */
    public function set_post_language(int $post_id, string $lang_code): void
    {
        if (!$this->is_active()) return;
        $lang_code = trim($lang_code);
        if ($lang_code === '') return;
        $element_type = 'post_product';
        do_action('wpml_set_element_language_details', [
            'element_id'           => $post_id,
            'element_type'         => $element_type,
            'trid'                 => null,
            'language_code'        => $lang_code,
            'source_language_code' => null,
        ]);
    }
}
