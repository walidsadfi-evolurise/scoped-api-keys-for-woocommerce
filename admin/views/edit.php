<?php
/**
 * Policy editor.
 *
 * @package ScopedApiKeys
 */

defined( 'ABSPATH' ) || exit;

$evosak_key_id = isset( $_GET['key_id'] ) ? (int) $_GET['key_id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$evosak_key    = EVOSAK_Store::wc_key( $evosak_key_id );
if ( ! $evosak_key ) {
	echo '<p>' . esc_html__( 'Unknown key.', 'evolurise-scoped-api-keys-for-woocommerce' ) . '</p>';
	return;
}
$evosak_policy = EVOSAK_Store::get_policy( $evosak_key_id );
$evosak_scopes = $evosak_policy ? EVOSAK_Scope::normalize( (string) $evosak_policy->scopes ) : array();
$evosak_has    = function ( $bucket, $action ) use ( $evosak_scopes ) {
	return in_array( $bucket . ':' . $action, $evosak_scopes, true );
};
?>
<h2><?php echo esc_html( $evosak_key->description ); ?> <code><?php echo esc_html( $evosak_key->truncated_key ); ?></code></h2>
<p class="description">
	<?php
	echo esc_html(
		sprintf(
			/* translators: %s: permission */
			__( 'WooCommerce permission for this key: %s. Scopes below can only narrow it, never widen it.', 'evolurise-scoped-api-keys-for-woocommerce' ),
			$evosak_key->permissions
		)
	);
	?>
</p>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width:900px">
	<?php wp_nonce_field( 'evosak_save_policy' ); ?>
	<input type="hidden" name="action" value="evosak_save_policy">
	<input type="hidden" name="key_id" value="<?php echo (int) $evosak_key_id; ?>">

	<table class="form-table">
		<tr><th><?php esc_html_e( 'Enabled', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<td><label><input type="checkbox" name="enabled" value="1" <?php checked( ! $evosak_policy || (int) $evosak_policy->enabled ); ?>> <?php esc_html_e( 'Uncheck to block every request with this key (403) without deleting it.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></td></tr>
		<tr><th><?php esc_html_e( 'Scopes', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<td>
				<p class="description" style="margin-bottom:8px"><?php esc_html_e( 'Leave everything unchecked to allow all resources (WooCommerce permission still applies). "Write" includes read.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></p>
				<table class="widefat" style="max-width:640px">
					<thead><tr><th><?php esc_html_e( 'Resource', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th><th style="width:80px"><?php esc_html_e( 'Read', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th><th style="width:80px"><?php esc_html_e( 'Write', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th></tr></thead>
					<tbody>
					<tr>
						<td><strong><?php esc_html_e( 'Everything', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></strong></td>
						<td><input type="checkbox" name="scope[*][read]" value="1" <?php checked( $evosak_has( '*', 'read' ) ); ?>></td>
						<td><input type="checkbox" name="scope[*][write]" value="1" <?php checked( $evosak_has( '*', 'write' ) ); ?>></td>
					</tr>
					<?php foreach ( EVOSAK_Scope::resources() as $evosak_r => $evosak_label ) : ?>
						<tr>
							<td><?php echo esc_html( $evosak_label ); ?> <small><code><?php echo esc_html( $evosak_r ); ?></code></small></td>
							<td><input type="checkbox" name="scope[<?php echo esc_attr( $evosak_r ); ?>][read]" value="1" <?php checked( $evosak_has( $evosak_r, 'read' ) ); ?>></td>
							<td><input type="checkbox" name="scope[<?php echo esc_attr( $evosak_r ); ?>][write]" value="1" <?php checked( $evosak_has( $evosak_r, 'write' ) ); ?>></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</td></tr>
		<tr><th><label for="evosak_ip"><?php esc_html_e( 'IP allowlist', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></th>
			<td><textarea id="evosak_ip" name="ip_allowlist" rows="3" class="large-text code" placeholder="203.0.113.10&#10;198.51.100.0/24&#10;2001:db8::/32"><?php echo esc_textarea( $evosak_policy ? str_replace( ',', "\n", (string) $evosak_policy->ip_allowlist ) : '' ); ?></textarea>
			<p class="description"><?php esc_html_e( 'One IP or CIDR per line. Empty = any IP. Behind Cloudflare or a proxy, set the client IP header in Settings first.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></p></td></tr>
		<tr><th><label for="evosak_expires"><?php esc_html_e( 'Expires on', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></th>
			<td><input type="date" id="evosak_expires" name="expires_at" value="<?php echo esc_attr( $evosak_policy && $evosak_policy->expires_at ? substr( $evosak_policy->expires_at, 0, 10 ) : '' ); ?>"> <span class="description"><?php esc_html_e( 'End of that day, UTC. Empty = never.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></span></td></tr>
		<tr><th><label for="evosak_rate"><?php esc_html_e( 'Rate limit (requests per minute)', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></th>
			<td><input type="number" min="0" id="evosak_rate" name="rate_limit" value="<?php echo $evosak_policy ? (int) $evosak_policy->rate_limit : 0; ?>"> <span class="description"><?php esc_html_e( '0 = unlimited. Exceeding answers 429.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></span></td></tr>
		<tr><th><?php esc_html_e( 'Usage log', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<td><label><input type="checkbox" name="log_usage" value="1" <?php checked( ! $evosak_policy || (int) $evosak_policy->log_usage ); ?>> <?php esc_html_e( 'Record every request of this key (route, method, status, IP).', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></td></tr>
		<tr><th><label for="evosak_note"><?php esc_html_e( 'Note', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></th>
			<td><input type="text" class="regular-text" id="evosak_note" name="note" value="<?php echo esc_attr( $evosak_policy ? $evosak_policy->note : '' ); ?>" placeholder="<?php esc_attr_e( 'e.g. ERP sync, read-only, contact ops@…', 'evolurise-scoped-api-keys-for-woocommerce' ); ?>"></td></tr>
	</table>
	<?php submit_button( __( 'Save policy', 'evolurise-scoped-api-keys-for-woocommerce' ) ); ?>
</form>
<?php if ( $evosak_policy ) : ?>
<form method="post" class="evosak-confirm-delete" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<?php wp_nonce_field( 'evosak_delete_policy' ); ?>
	<input type="hidden" name="action" value="evosak_delete_policy">
	<input type="hidden" name="key_id" value="<?php echo (int) $evosak_key_id; ?>">
	<button type="submit" class="button-link-delete"><?php esc_html_e( 'Remove policy', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></button>
</form>
<?php endif; ?>
