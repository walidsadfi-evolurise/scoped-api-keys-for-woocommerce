<?php
/**
 * Settings tab.
 *
 * @package ScopedApiKeys
 */

defined( 'ABSPATH' ) || exit;

$evosak_s = EVOSAK_Settings::all();
?>
<form method="post" action="options.php" style="max-width:800px">
	<?php settings_fields( 'evosak_settings_group' ); ?>
	<table class="form-table">
		<tr><th><?php esc_html_e( 'Mode', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<td>
				<label><input type="radio" name="evosak_settings[mode]" value="monitor" <?php checked( 'monitor', $evosak_s['mode'] ); ?>> <strong><?php esc_html_e( 'Monitor', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></strong> — <?php esc_html_e( 'log what would be blocked, block nothing. Use it for a week after adding policies to existing integrations.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label><br>
				<label><input type="radio" name="evosak_settings[mode]" value="enforce" <?php checked( 'enforce', $evosak_s['mode'] ); ?>> <strong><?php esc_html_e( 'Enforce', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></strong> — <?php esc_html_e( 'violations answer 403 (or 429 for rate limits).', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label>
			</td></tr>
		<tr><th><label for="evosak_ip_header"><?php esc_html_e( 'Client IP header', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></th>
			<td><input type="text" class="regular-text code" id="evosak_ip_header" name="evosak_settings[ip_header]" value="<?php echo esc_attr( $evosak_s['ip_header'] ); ?>" placeholder="HTTP_CF_CONNECTING_IP">
			<p class="description"><?php esc_html_e( 'Empty = REMOTE_ADDR. Behind Cloudflare use HTTP_CF_CONNECTING_IP; behind another proxy HTTP_X_FORWARDED_FOR (first value) or HTTP_X_REAL_IP. Only set this when the proxy overwrites the header, otherwise a client can spoof it.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></p></td></tr>
		<tr><th><?php esc_html_e( 'Log unmanaged keys', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<td><label><input type="checkbox" name="evosak_settings[log_unmanaged]" value="1" <?php checked( $evosak_s['log_unmanaged'] ); ?>> <?php esc_html_e( 'Also record requests of keys that have no policy yet (helps you see which resources an integration really uses before scoping it).', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></td></tr>
		<tr><th><label for="evosak_retention"><?php esc_html_e( 'Keep usage rows for (days)', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></label></th>
			<td><input type="number" min="1" max="365" id="evosak_retention" name="evosak_settings[retention_days]" value="<?php echo (int) $evosak_s['retention_days']; ?>"></td></tr>
	</table>
	<?php submit_button(); ?>
</form>
