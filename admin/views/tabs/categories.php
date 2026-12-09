<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product_cats = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
	)
);
if ( is_wp_error( $product_cats ) || ! is_array( $product_cats ) ) {
	$product_cats = array();
}

global $wpdb;
$rule_term_ids    = $wpdb->get_col(
	$wpdb->prepare(
		"SELECT DISTINCT term_id FROM {$wpdb->termmeta} WHERE meta_key IN (%s, %s)",
		'_apd_enable_deposit',
		'_apd_deposit_type'
	)
);
$rule_term_lookup = array_flip( array_map( 'intval', (array) $rule_term_ids ) );
?>
<div class="apd-tab-header">
	<h2><?php esc_html_e( 'Category Deposit Rules', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></h2>
	<p><?php esc_html_e( 'Set deposit rules per product category. Products inherit these settings if no product-level override exists.', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></p>
</div>

<div class="apd-card">
	<div class="apd-card-header">
		<h3><?php esc_html_e( 'Add Category Rule', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></h3>
	</div>
	<div class="apd-card-body">
		<form id="apd-category-form">
			<div class="apd-grid apd-grid-4">
				<div class="apd-field">
					<label><?php esc_html_e( 'Category', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></label>
					<select name="category_id" id="apd-cat-select" class="apd-select">
						<option value=""><?php esc_html_e( 'Select Category', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></option>
						<?php foreach ( $product_cats as $category ) : ?>
						<option value="<?php echo esc_attr( $category->term_id ); ?>"><?php echo esc_html( $category->name ); ?> (<?php echo esc_html( $category->count ); ?>)</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="apd-field">
					<label><?php esc_html_e( 'Enable', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></label>
					<select name="enable_deposit" class="apd-select">
						<option value="yes"><?php esc_html_e( 'Yes', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></option>
						<option value="no"><?php esc_html_e( 'No', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></option>
					</select>
				</div>
				<div class="apd-field">
					<label><?php esc_html_e( 'Type', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></label>
					<select name="deposit_type" class="apd-select">
						<option value="percentage"><?php esc_html_e( 'Percentage', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></option>
						<option value="fixed"><?php esc_html_e( 'Fixed', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></option>
					</select>
				</div>
				<div class="apd-field">
					<label><?php esc_html_e( 'Value', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></label>
					<div class="apd-field-with-btn">
						<input type="number" name="deposit_value" step="0.01" min="0" class="apd-input" placeholder="50" />
						<button type="submit" class="apd-btn apd-btn-primary"><?php esc_html_e( 'Add Rule', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></button>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>

<div class="apd-card">
	<div class="apd-card-header">
		<h3><?php esc_html_e( 'Existing Category Rules', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></h3>
	</div>
	<div class="apd-card-body">
		<table class="apd-table" id="apd-category-rules-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Category', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Status', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Type', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Value', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Products', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Action', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				$has_rules = false;
				foreach ( $product_cats as $category ) :
					if ( ! isset( $rule_term_lookup[ (int) $category->term_id ] ) ) {
						continue;
					}
					$enabled      = get_term_meta( $category->term_id, '_apd_enable_deposit', true );
					$enabled      = is_scalar( $enabled ) ? (string) $enabled : '';
					$deposit_type = get_term_meta( $category->term_id, '_apd_deposit_type', true );
					$deposit_type = is_scalar( $deposit_type ) ? (string) $deposit_type : '';
					$value        = get_term_meta( $category->term_id, '_apd_deposit_value', true );
					$value        = is_scalar( $value ) ? (string) $value : '';

					if ( empty( $enabled ) && empty( $deposit_type ) ) {
						continue;
					}
					$has_rules = true;
					?>
				<tr data-cat-id="<?php echo esc_attr( $category->term_id ); ?>">
					<td><strong><?php echo esc_html( $category->name ); ?></strong></td>
					<td>
						<span class="apd-status-dot <?php echo esc_attr( 'yes' === $enabled ? 'apd-status-active' : 'apd-status-inactive' ); ?>"></span>
						<?php echo 'yes' === $enabled ? esc_html__( 'Active', 'advanced-partial-payment-or-deposit-for-woocommerce' ) : esc_html__( 'Inactive', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?>
					</td>
					<td><span class="apd-badge"><?php echo esc_html( ucfirst( $deposit_type ?: 'global' ) ); ?></span></td>
					<td><?php echo esc_html( $value ); ?><?php echo esc_html( 'percentage' === $deposit_type ? '%' : ( $value ? ' ' . get_woocommerce_currency_symbol() : '' ) ); ?></td>
					<td><?php echo esc_html( $category->count ); ?></td>
					<td>
						<button type="button" class="apd-btn apd-btn-small apd-btn-danger apd-delete-category-rule"
								data-cat-id="<?php echo esc_attr( $category->term_id ); ?>">
							<?php esc_html_e( 'Remove', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?>
						</button>
					</td>
				</tr>
				<?php endforeach; ?>

				<?php if ( ! $has_rules ) : ?>
				<tr class="apd-empty-row">
					<td colspan="6">
						<div class="apd-empty-state">
							<span class="dashicons dashicons-category"></span>
							<p><?php esc_html_e( 'No category deposit rules defined yet.', 'advanced-partial-payment-or-deposit-for-woocommerce' ); ?></p>
						</div>
					</td>
				</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>
