<?php
/**
 * Usage log tab.
 *
 * @package ScopedApiKeys
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.NonceVerification.Recommended
$evosak_key_id  = isset( $_GET['key_id'] ) ? (int) $_GET['key_id'] : 0;
$evosak_outcome = isset( $_GET['outcome'] ) ? sanitize_key( wp_unslash( $_GET['outcome'] ) ) : '';
$evosak_page    = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1;
// phpcs:enable
$evosak_res   = EVOSAK_Store::usage(
	array(
		'key_id'   => $evosak_key_id,
		'per_page' => 50,
		'page'     => $evosak_page,
	)
);
$evosak_keys  = EVOSAK_Store::keys_with_policies();
$evosak_names = array();
foreach ( $evosak_keys as $evosak_k ) {
	$evosak_names[ (int) $evosak_k->key_id ] = $evosak_k->description;
}
?>
<form method="get" style="margin:12px 0">
	<input type="hidden" name="page" value="evosak"><input type="hidden" name="tab" value="usage">
	<select name="key_id">
		<option value="0"><?php esc_html_e( 'All keys', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></option>
		<?php foreach ( $evosak_names as $evosak_id => $evosak_desc ) : ?>
			<option value="<?php echo (int) $evosak_id; ?>" <?php selected( $evosak_key_id, $evosak_id ); ?>><?php echo esc_html( $evosak_desc ); ?> (#<?php echo (int) $evosak_id; ?>)</option>
		<?php endforeach; ?>
	</select>
	<button class="button"><?php esc_html_e( 'Filter', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></button>
	<span class="description" style="margin-left:12px"><?php echo esc_html( sprintf( /* translators: %d: rows */ __( '%d rows', 'evolurise-scoped-api-keys-for-woocommerce' ), (int) $evosak_res['total'] ) ); ?></span>
</form>
<table class="widefat striped">
	<thead><tr>
		<th><?php esc_html_e( 'When (UTC)', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
		<th><?php esc_html_e( 'Key', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
		<th><?php esc_html_e( 'Method', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
		<th><?php esc_html_e( 'Route', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
		<th><?php esc_html_e( 'Status', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
		<th><?php esc_html_e( 'Outcome', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
		<th><?php esc_html_e( 'IP', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
	</tr></thead>
	<tbody>
	<?php if ( ! $evosak_res['items'] ) : ?>
		<tr><td colspan="7"><?php esc_html_e( 'Nothing logged yet.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></td></tr>
	<?php endif; ?>
	<?php foreach ( $evosak_res['items'] as $evosak_r ) : ?>
		<tr>
			<td><small><?php echo esc_html( $evosak_r->created_at ); ?></small></td>
			<td><?php echo esc_html( isset( $evosak_names[ (int) $evosak_r->key_id ] ) ? $evosak_names[ (int) $evosak_r->key_id ] : '#' . (int) $evosak_r->key_id ); ?></td>
			<td><code><?php echo esc_html( $evosak_r->method ); ?></code></td>
			<td><code><?php echo esc_html( $evosak_r->route ); ?></code></td>
			<td><?php echo (int) $evosak_r->status; ?></td>
			<td><?php echo 'allowed' === $evosak_r->outcome ? esc_html( $evosak_r->outcome ) : '<strong style="color:#b32d2e">' . esc_html( $evosak_r->outcome ) . '</strong>'; ?></td>
			<td><small><?php echo esc_html( $evosak_r->ip ); ?></small></td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table>
<?php
$evosak_pages = (int) ceil( $evosak_res['total'] / 50 );
if ( $evosak_pages > 1 ) {
	echo '<p>';
	for ( $evosak_i = 1; $evosak_i <= $evosak_pages; $evosak_i++ ) {
		printf(
			'<a class="button %s" href="%s">%d</a> ',
			$evosak_i === $evosak_page ? 'button-primary' : '',
			esc_url(
				add_query_arg(
					array(
						'page'   => 'evosak',
						'tab'    => 'usage',
						'key_id' => $evosak_key_id,
						'paged'  => $evosak_i,
					),
					admin_url( 'admin.php' )
				)
			),
			(int) $evosak_i
		);
	}
	echo '</p>';
}
