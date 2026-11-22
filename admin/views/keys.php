<?php
/**
 * Keys tab.
 *
 * @package ScopedApiKeys
 */

defined( 'ABSPATH' ) || exit;

$evosak_keys = EVOSAK_Store::keys_with_policies();
?>
<p class="description" style="margin-top:12px">
	<?php esc_html_e( 'Keys are created in WooCommerce → Settings → Advanced → REST API. A key without a policy keeps WooCommerce\'s behaviour (read, write or read/write on everything). Add a policy to limit it.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?>
</p>
<table class="widefat striped">
	<thead>
		<tr>
			<th><?php esc_html_e( 'Key', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'User', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'WooCommerce permission', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'Scopes', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'IP allowlist', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'Expires', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'Rate / min', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'Blocked', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th><?php esc_html_e( 'Last access', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></th>
			<th></th>
		</tr>
	</thead>
	<tbody>
	<?php if ( ! $evosak_keys ) : ?>
		<tr><td colspan="10"><?php esc_html_e( 'No REST API key yet.', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></td></tr>
	<?php endif; ?>
	<?php
	foreach ( $evosak_keys as $evosak_k ) :
		$evosak_user    = get_user_by( 'id', (int) $evosak_k->user_id );
		$evosak_managed = null !== $evosak_k->scopes;
		$evosak_expired = $evosak_k->expires_at && strtotime( $evosak_k->expires_at . ' UTC' ) < time();
		?>
		<tr>
			<td><strong><?php echo esc_html( $evosak_k->description ); ?></strong><br><code><?php echo esc_html( $evosak_k->truncated_key ); ?></code> <small>#<?php echo (int) $evosak_k->key_id; ?></small></td>
			<td><?php echo $evosak_user ? esc_html( $evosak_user->user_login ) : '—'; ?></td>
			<td><code><?php echo esc_html( $evosak_k->permissions ); ?></code></td>
			<td>
				<?php if ( ! $evosak_managed ) : ?>
					<span style="color:#b32d2e"><?php esc_html_e( 'unrestricted', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></span>
				<?php elseif ( ! (int) $evosak_k->enabled ) : ?>
					<span style="color:#b32d2e"><strong><?php esc_html_e( 'disabled', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></strong></span>
				<?php elseif ( '' === (string) $evosak_k->scopes ) : ?>
					<?php esc_html_e( 'all resources', 'evolurise-scoped-api-keys-for-woocommerce' ); ?>
				<?php else : ?>
					<?php foreach ( explode( ',', $evosak_k->scopes ) as $evosak_s ) : ?>
						<code><?php echo esc_html( $evosak_s ); ?></code>
					<?php endforeach; ?>
				<?php endif; ?>
			</td>
			<td><small><?php echo esc_html( (string) $evosak_k->ip_allowlist ? str_replace( ',', ', ', $evosak_k->ip_allowlist ) : '—' ); ?></small></td>
			<td><?php echo $evosak_k->expires_at ? ( $evosak_expired ? '<span style="color:#b32d2e">' . esc_html( substr( $evosak_k->expires_at, 0, 10 ) ) . '</span>' : esc_html( substr( $evosak_k->expires_at, 0, 10 ) ) ) : '—'; ?></td>
			<td><?php echo (int) $evosak_k->rate_limit ? (int) $evosak_k->rate_limit : '—'; ?></td>
			<td><?php echo (int) $evosak_k->blocked_count; ?><?php echo $evosak_k->last_blocked_reason ? ' <small>(' . esc_html( $evosak_k->last_blocked_reason ) . ')</small>' : ''; ?></td>
			<td><small><?php echo esc_html( $evosak_k->last_access ? $evosak_k->last_access : __( 'never', 'evolurise-scoped-api-keys-for-woocommerce' ) ); ?></small></td>
			<td><a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=evosak&tab=edit&key_id=' . (int) $evosak_k->key_id ) ); ?>"><?php echo $evosak_managed ? esc_html__( 'Edit policy', 'evolurise-scoped-api-keys-for-woocommerce' ) : esc_html__( 'Add policy', 'evolurise-scoped-api-keys-for-woocommerce' ); ?></a></td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table>
