jQuery(function ($) {
	let frame = null;

	function renderPreview(id, url) {
		if (!id || !url) {
			$('#wctpg_image_preview').html('');
			return;
		}
		$('#wctpg_image_preview').html(
			`<img src="${url}" style="max-width:180px;height:auto;border:1px solid #ddd;padding:4px;background:#fff;" />`
		);
	}

	$('#wctpg_pick_image').on('click', function (e) {
		e.preventDefault();

		if (frame) {
			frame.open();
			return;
		}

		frame = wp.media({
			title: 'Select product image',
			button: { text: 'Use this image' },
			multiple: false
		});

		frame.on('select', function () {
			const attachment = frame.state().get('selection').first().toJSON();
			$('#wctpg_image_id').val(attachment.id);
			renderPreview(attachment.id, attachment.url);
		});

		frame.open();
	});

	$('#wctpg_clear_image').on('click', function () {
		$('#wctpg_image_id').val('');
		renderPreview(null, null);
	});
});
