<?php
declare(strict_types=1);

namespace WCTPG\Admin;

use WCTPG\Services\ProductGenerator;
use WCTPG\Services\AttributeService;
use WCTPG\Services\WpmlService;

if (!defined('ABSPATH')) exit;

final class Menu
{
    public function hooks(): void
    {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_post_wctpg_generate', [$this, 'handle_generate']);
    }

    public function register_menu(): void
    {
        add_submenu_page(
            'woocommerce',
            'Test Products Generator',
            'Test Products Generator',
            'manage_woocommerce',
            'wctpg',
            [$this, 'render_page']
        );
    }

    public function render_page(): void
    {
        if (!current_user_can('manage_woocommerce')) return;

        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ]);

        $attributes = wc_get_attribute_taxonomies();

        $last = get_transient('wctpg_last_result');
        delete_transient('wctpg_last_result');

        $wpml = new WpmlService();
        $wpml_active = $wpml->is_active();
        $languages = $wpml_active ? $wpml->get_languages() : [];
        $default_lang = $wpml_active ? $wpml->get_default_language() : '';

        ?>
		<div class="wrap">
			<h1>Test Products Generator</h1>

            <?php if (!empty($last) && is_array($last)) : ?>
				<div class="notice notice-success">
					<p><strong>Done:</strong> Created <?php echo esc_html((string)$last['created']); ?> products.</p>
				</div>
            <?php endif; ?>

			<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('wctpg_generate'); ?>
				<input type="hidden" name="action" value="wctpg_generate">

				<table class="form-table">
					<tr>
						<th scope="row"><label for="count">Products count</label></th>
						<td><input name="count" id="count" type="number" min="1" value="10" class="small-text"></td>
					</tr>

					<tr>
						<th scope="row"><label for="type">Product type</label></th>
						<td>
							<select name="type" id="type">
								<option value="simple">Simple</option>
								<option value="variable">Variable</option>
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
								<p class="description">Products will be created in selected WPML language.</p>
                            <?php else : ?>
								<p class="description" style="color:#b32d2e;">
									WPML not detected. Install/activate WPML to enable language selection.
								</p>
                            <?php endif; ?>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="name_tpl">Name template</label></th>
						<td>
							<input name="name_tpl" id="name_tpl" type="text" class="regular-text" value="Test Product {n}">
							<p class="description">Use {n} for counter.</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="desc">Description</label></th>
						<td>
							<textarea name="desc" id="desc" class="large-text" rows="4">Generated for testing.</textarea>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="stock_qty">Stock qty</label></th>
						<td><input name="stock_qty" id="stock_qty" type="number" min="0" value="10" class="small-text"></td>
					</tr>

					<tr>
						<th scope="row"><label for="stock_status">Stock status</label></th>
						<td>
							<select name="stock_status" id="stock_status">
								<option value="instock" selected>In stock</option>
								<option value="outofstock">Out of stock</option>
							</select>
							<p class="description">If Out of stock selected - the number of resources will be 0</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="regular_price">Regular price</label></th>
						<td>
							<input name="regular_price" id="regular_price" type="number" step="0.01" min="0" value="10" class="small-text">
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="sale_price">Sale price (optional)</label></th>
						<td>
							<input name="sale_price" id="sale_price" type="number" step="0.01" min="0" value="" class="small-text">
						</td>
					</tr>

					<tr>
						<th scope="row">Product image</th>
						<td>
							<input type="hidden" name="image_id" id="wctpg_image_id" value="">
							<button type="button" class="button" id="wctpg_pick_image">Select image</button>
							<button type="button" class="button" id="wctpg_clear_image">Clear</button>
							<div id="wctpg_image_preview" style="margin-top:10px;"></div>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="cat_id">Category</label></th>
						<td>
							<select name="cat_id" id="cat_id">
								<option value="">— None —</option>
                                <?php foreach ($categories as $cat) : ?>
									<option value="<?php echo esc_attr((string)$cat->term_id); ?>">
                                        <?php echo esc_html($cat->name); ?>
									</option>
                                <?php endforeach; ?>
							</select>

							<p style="margin-top:8px;">
								<label for="new_cat">or create new category:</label><br>
								<input name="new_cat" id="new_cat" type="text" class="regular-text" placeholder="New category name">
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row">Attributes (for variable)</th>
						<td>
							<p class="description">Choose attribute + values (split by |). Example: White|Black|Red</p>

                            <?php if (!empty($attributes)) : ?>
                                <?php foreach ($attributes as $tax) :
                                    $attr_name = $tax->attribute_name;
                                    $label = $tax->attribute_label ?: $attr_name;
                                    ?>
									<div style="margin:8px 0; padding:10px; border:1px solid #ddd; max-width:700px;">
										<label>
											<input type="checkbox" name="attrs[<?php echo esc_attr($attr_name); ?>][enabled]" value="1">
											<strong><?php echo esc_html($label); ?></strong> (<?php echo esc_html($attr_name); ?>)
										</label>
										<div style="margin-top:8px;">
											<input
													type="text"
													class="regular-text"
													name="attrs[<?php echo esc_attr($attr_name); ?>][values]"
													placeholder="e.g. White|Black|Red"
											>
										</div>
									</div>
                                <?php endforeach; ?>
                            <?php else: ?>
								<p>No WooCommerce global attributes found. Create them in Products → Attributes.</p>
                            <?php endif; ?>
						</td>
					</tr>

					<tr>
						<th scope="row">Create missing attribute terms?</th>
						<td>
							<label>
								<input type="checkbox" name="create_terms" value="1" checked>
								Yes, create terms automatically (White/Black/etc) if not exist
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
        if (!current_user_can('manage_woocommerce')) {
            wp_die('No access');
        }
        check_admin_referer('wctpg_generate');

        $count     = max(1, (int)($_POST['count'] ?? 1));
        $type      = sanitize_text_field((string)($_POST['type'] ?? 'simple'));
        $name_tpl  = sanitize_text_field((string)($_POST['name_tpl'] ?? 'Test Product {n}'));
        $desc      = wp_kses_post((string)($_POST['desc'] ?? ''));
        $stock_qty = max(0, (int)($_POST['stock_qty'] ?? 0));
        $image_id  = (int)($_POST['image_id'] ?? 0);

        $stock_status  = sanitize_text_field((string)($_POST['stock_status'] ?? 'instock'));
        $regular_price = wc_format_decimal((string)($_POST['regular_price'] ?? '0'));
        $sale_price    = wc_format_decimal((string)($_POST['sale_price'] ?? ''));

        $cat_id    = (int)($_POST['cat_id'] ?? 0);
        $new_cat   = sanitize_text_field((string)($_POST['new_cat'] ?? ''));

        $attrs     = $_POST['attrs'] ?? [];
        $create_terms = !empty($_POST['create_terms']);


        $wpml_lang = sanitize_text_field((string)($_POST['wpml_lang'] ?? ''));

        if (!empty($new_cat)) {
            $term = wp_insert_term($new_cat, 'product_cat');
            if (!is_wp_error($term) && !empty($term['term_id'])) {
                $cat_id = (int)$term['term_id'];
            }
        }

        $attribute_service = new AttributeService();
        $wpml_service = new WpmlService();

        $generator = new ProductGenerator($attribute_service, $wpml_service);

        $created = $generator->generate([
            'count'         => $count,
            'type'          => $type,
            'name_tpl'      => $name_tpl,
            'desc'          => $desc,
            'stock_qty'     => $stock_qty,
            'image_id'      => $image_id,
            'cat_id'        => $cat_id,
            'attrs'         => is_array($attrs) ? $attrs : [],
            'create_terms'  => $create_terms,

            'stock_status'  => $stock_status,
            'regular_price' => $regular_price,
            'sale_price'    => $sale_price,

            'wpml_lang'     => $wpml_lang,
        ]);

        set_transient('wctpg_last_result', ['created' => $created], 60);

        wp_safe_redirect(admin_url('admin.php?page=wctpg'));
        exit;
    }
}
