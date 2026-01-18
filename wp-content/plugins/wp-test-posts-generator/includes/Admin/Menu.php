<?php
declare(strict_types=1);

namespace WTPG\Admin;

use WTPG\Services\PostGenerator;
use WTPG\Services\WpmlService;

if (!defined('ABSPATH')) exit;

final class Menu
{
    public function hooks(): void
    {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_post_wtpg_generate', [$this, 'handle_generate']);
    }

    public function register_menu(): void
    {
        add_management_page(
            'Test Posts Generator',
            'Test Posts Generator',
            'edit_posts',
            'wtpg',
            [$this, 'render_page']
        );
    }

    public function render_page(): void
    {
        if (!current_user_can('edit_posts')) return;

        $wpml = new WpmlService();
        $wpml_active = $wpml->is_active();
        $languages = $wpml_active ? $wpml->get_languages() : [];
        $default_lang = $wpml_active ? $wpml->get_default_language() : '';
        $post_types = get_post_types(['public' => true], 'objects');
        unset($post_types['attachment']);

        $selected_pt = isset($_GET['pt']) ? sanitize_key((string)$_GET['pt']) : 'post';
        if (empty($post_types[$selected_pt])) {
            $selected_pt = 'post';
        }
        $taxonomies = get_object_taxonomies($selected_pt, 'objects');

        $last = get_transient('wtpg_last_result');
        delete_transient('wtpg_last_result');
        ?>
        <div class="wrap">
            <h1>Test Posts Generator</h1>

            <?php if (!empty($last) && is_array($last)) : ?>
                <div class="notice notice-success">
                    <p><strong>Done:</strong> Created <?php echo esc_html((string)$last['created']); ?> posts.</p>
                </div>
            <?php endif; ?>

            <form method="get" action="">
                <input type="hidden" name="page" value="wtpg">
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="pt">Post Type</label></th>
                        <td>
                            <select name="pt" id="pt" onchange="this.form.submit()">
                                <?php foreach ($post_types as $pt => $obj) : ?>
                                    <option value="<?php echo esc_attr($pt); ?>" <?php selected($pt, $selected_pt); ?>>
                                        <?php echo esc_html($obj->labels->singular_name); ?> (<?php echo esc_html($pt); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Выбор CPT влияет на список таксономий ниже.</p>
                        </td>
                    </tr>
                </table>
            </form>

            <hr>

            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('wtpg_generate'); ?>
                <input type="hidden" name="action" value="wtpg_generate">
                <input type="hidden" name="post_type" value="<?php echo esc_attr($selected_pt); ?>">

                <table class="form-table">

                    <tr>
                        <th scope="row"><label for="count">Count</label></th>
                        <td><input name="count" id="count" type="number" min="1" value="10" class="small-text"></td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="status">Status</label></th>
                        <td>
                            <select name="status" id="status">
                                <option value="draft" selected>Draft</option>
                                <option value="publish">Publish</option>
                                <option value="pending">Pending</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="wpml_lang">Language (WPML)</label></th>
                        <td>
                            <?php if ($wpml_active && !empty($languages)) : ?>
                                <select name="wpml_lang" id="wpml_lang">
                                    <?php foreach ($languages as $code => $label) : ?>
                                        <option value="<?php echo esc_attr($code); ?>" <?php selected($code, $default_lang); ?>>
                                            <?php echo esc_html($label); ?> (<?php echo esc_html($code); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="description">Посты будут создаваться в выбранном языке WPML.</p>
                            <?php else : ?>
                                <p class="description" style="color:#b32d2e;">
                                    WPML not detected. Install/activate WPML to enable language selection.
                                </p>
                                <input type="hidden" name="wpml_lang" value="">
                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="title_tpl">Title template</label></th>
                        <td>
                            <input name="title_tpl" id="title_tpl" type="text" class="regular-text" value="Test Post {n}">
                            <p class="description">Use {n} for counter.</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="content">Content</label></th>
                        <td><textarea name="content" id="content" class="large-text" rows="6">Generated for testing.</textarea></td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="excerpt">Excerpt</label></th>
                        <td><textarea name="excerpt" id="excerpt" class="large-text" rows="3"></textarea></td>
                    </tr>

                    <tr>
                        <th scope="row">Featured image</th>
                        <td>
                            <input type="hidden" name="image_id" id="wtpg_image_id" value="">
                            <button type="button" class="button" id="wtpg_pick_image">Select image</button>
                            <button type="button" class="button" id="wtpg_clear_image">Clear</button>
                            <div id="wtpg_image_preview" style="margin-top:10px;"></div>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">Taxonomies / Tags</th>
                        <td>
                            <p class="description">
                                Включи нужную таксономию и укажи значения через <code>|</code>.
                                Пример: <code>News|Updates</code>.
                                Для <code>category</code> / <code>post_tag</code> это будет работать как категории/теги.
                            </p>

                            <?php if (!empty($taxonomies)) : ?>
                                <?php foreach ($taxonomies as $tax_key => $tax_obj) : ?>
                                    <div style="margin:8px 0; padding:10px; border:1px solid #ddd; max-width:760px;">
                                        <label>
                                            <input type="checkbox" name="tax_terms[<?php echo esc_attr($tax_key); ?>][enabled]" value="1">
                                            <strong><?php echo esc_html($tax_obj->labels->singular_name); ?></strong>
                                            (<?php echo esc_html($tax_key); ?>)
                                        </label>
                                        <div style="margin-top:8px;">
                                            <input
                                                type="text"
                                                class="regular-text"
                                                name="tax_terms[<?php echo esc_attr($tax_key); ?>][values]"
                                                placeholder="e.g. Term 1|Term 2|Term 3"
                                            >
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No taxonomies for this post type.</p>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">Create missing terms?</th>
                        <td>
                            <label>
                                <input type="checkbox" name="create_terms" value="1" checked>
                                Yes, create terms if missing
                            </label>
                        </td>
                    </tr>

                </table>

                <?php submit_button('Generate'); ?>
            </form>
        </div>
        <?php
    }

    public function handle_generate(): void
    {
        if (!current_user_can('edit_posts')) {
            wp_die('No access');
        }
        check_admin_referer('wtpg_generate');

        $count     = max(1, (int)($_POST['count'] ?? 1));
        $status    = sanitize_key((string)($_POST['status'] ?? 'draft'));
        $post_type = sanitize_key((string)($_POST['post_type'] ?? 'post'));

        $title_tpl = sanitize_text_field((string)($_POST['title_tpl'] ?? 'Test Post {n}'));
        $content   = wp_kses_post((string)($_POST['content'] ?? ''));
        $excerpt   = wp_kses_post((string)($_POST['excerpt'] ?? ''));

        $image_id  = (int)($_POST['image_id'] ?? 0);

        $tax_terms = $_POST['tax_terms'] ?? [];
        $tax_terms = is_array($tax_terms) ? $tax_terms : [];

        $create_terms = !empty($_POST['create_terms']);

        $wpml_lang = sanitize_text_field((string)($_POST['wpml_lang'] ?? ''));

        $generator = new PostGenerator(new WpmlService());

        $created = $generator->generate([
            'count'        => $count,
            'status'       => $status,
            'post_type'    => $post_type,
            'title_tpl'    => $title_tpl,
            'content'      => $content,
            'excerpt'      => $excerpt,
            'image_id'     => $image_id,
            'tax_terms'    => $tax_terms,
            'create_terms' => $create_terms,
            'wpml_lang'    => $wpml_lang,
        ]);

        set_transient('wtpg_last_result', ['created' => $created], 60);

        wp_safe_redirect(admin_url('tools.php?page=wtpg&pt=' . urlencode($post_type)));
        exit;
    }
}
