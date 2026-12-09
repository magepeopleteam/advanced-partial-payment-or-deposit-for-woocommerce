<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="apd-tab-header">
	<h2><?php esc_html_e( 'Product Deposit Settings', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></h2>
	<p><?php esc_html_e( 'Configure deposit settings on individual products to override the global settings.', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></p>
</div>

<div class="apd-card">
	<div class="apd-card-header">
		<h3><?php esc_html_e( 'How It Works', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></h3>
	</div>
	<div class="apd-card-body">
		<div class="apd-info-box">
			<div class="apd-info-icon">
				<span class="dashicons dashicons-info-outline"></span>
			</div>
			<div class="apd-info-content">
				<p><?php esc_html_e( 'Per-product deposit settings can be configured directly from the product edit page.', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></p>
				<ol>
					<li><?php esc_html_e( 'Go to Products → Edit a product', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Click the "Deposit" tab in the Product Data panel', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Enable deposit and set the type (Fixed/Percentage) and value', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Save the product', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></li>
				</ol>
			</div>
		</div>

		<div class="apd-priority-info">
			<h4><?php esc_html_e( 'Priority Order', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></h4>
			<div class="apd-priority-chain">
				<div class="apd-priority-item apd-priority-high">
					<span class="apd-priority-num">1</span>
					<span><?php esc_html_e( 'Product Level', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></span>
					<small><?php esc_html_e( 'Highest priority', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></small>
				</div>
				<span class="apd-priority-arrow">→</span>
				<div class="apd-priority-item apd-priority-mid">
					<span class="apd-priority-num">2</span>
					<span><?php esc_html_e( 'Category Level', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></span>
					<small><?php esc_html_e( 'Medium priority', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></small>
				</div>
				<span class="apd-priority-arrow">→</span>
				<div class="apd-priority-item apd-priority-low">
					<span class="apd-priority-num">3</span>
					<span><?php esc_html_e( 'Global Setting', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></span>
					<small><?php esc_html_e( 'Default fallback', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></small>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="apd-card">
	<div class="apd-card-header">
		<h3><?php esc_html_e( 'Products with Custom Deposits', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></h3>
	</div>
	<div class="apd-card-body">
		<?php
		global $wpdb;
		$product_ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT DISTINCT p.ID
				FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
				WHERE pm.meta_key = %s
					AND pm.meta_value = %s
					AND p.post_type = %s
					AND p.post_status NOT IN ('trash', 'auto-draft')
				ORDER BY p.ID DESC
				LIMIT 20",
				'_apd_enable_deposit',
				'yes',
				'product'
			)
		);

		$products_with_deposit = ! empty( $product_ids )
			? get_posts(
				array(
					'post_type'   => 'product',
					'post_status' => 'any',
					'post__in'    => array_map( 'absint', $product_ids ),
					'orderby'     => 'post__in',
					'numberposts' => 20,
				)
			)
			: array();

		if ( ! empty( $products_with_deposit ) ) :
			?>
		<table class="apd-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Product', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Deposit Type', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Value', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Action', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				foreach ( $products_with_deposit as $product_post ) :
					$deposit_type = get_post_meta( $product_post->ID, '_apd_deposit_type', true );
					$deposit_type = is_scalar( $deposit_type ) ? (string) $deposit_type : '';
					$value        = get_post_meta( $product_post->ID, '_apd_deposit_value', true );
					$value        = is_scalar( $value ) ? (string) $value : '';
					?>
				<tr>
					<td><strong><?php echo esc_html( $product_post->post_title ); ?></strong></td>
					<td><span class="apd-badge"><?php echo esc_html( ucfirst( $deposit_type ) ); ?></span></td>
					<td><?php echo esc_html( $value ); ?><?php echo esc_html( 'percentage' === $deposit_type ? '%' : ' ' . get_woocommerce_currency_symbol() ); ?></td>
					<td>
						<a href="<?php echo esc_url( get_edit_post_link( $product_post->ID ) ); ?>" class="apd-btn apd-btn-small">
							<?php esc_html_e( 'Edit', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?>
						</a>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php else : ?>
		<div class="apd-empty-state">
			<span class="dashicons dashicons-products"></span>
			<p><?php esc_html_e( 'No products with custom deposit settings yet.', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></p>
		</div>
		<?php endif; ?>
	</div>
</div>
