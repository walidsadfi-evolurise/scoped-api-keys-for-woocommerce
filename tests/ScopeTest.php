<?php
/**
 * Scope logic tests.
 *
 * @package ScopedApiKeys
 */

use PHPUnit\Framework\TestCase;

/**
 * EVOSAK_Scope.
 */
class ScopeTest extends TestCase {

	/**
	 * Routes map to resource buckets.
	 */
	public function test_resolve_routes() {
		$this->assertSame( array( 'wc', 'orders' ), EVOSAK_Scope::resolve( '/wc/v3/orders' ) );
		$this->assertSame( array( 'wc', 'orders' ), EVOSAK_Scope::resolve( '/wc/v3/orders/12/refunds/3' ) );
		$this->assertSame( array( 'wc', 'orders' ), EVOSAK_Scope::resolve( '/wc/v2/orders/12/notes' ) );
		$this->assertSame( array( 'wc', 'products' ), EVOSAK_Scope::resolve( '/wc/v3/products/9/variations' ) );
		$this->assertSame( array( 'wc', 'products' ), EVOSAK_Scope::resolve( '/wc/v3/products/categories' ) );
		$this->assertSame( array( 'wc', 'customers' ), EVOSAK_Scope::resolve( '/wc/v3/customers/4' ) );
		$this->assertSame( array( 'wc', 'coupons' ), EVOSAK_Scope::resolve( 'wc/v3/coupons' ) );
		$this->assertSame( array( 'wc', 'system_status' ), EVOSAK_Scope::resolve( '/wc/v3/system_status/tools/clear_transients' ) );
		$this->assertSame( array( 'wc', 'shipping' ), EVOSAK_Scope::resolve( '/wc/v3/shipping/zones' ) );
		$this->assertSame( array( 'wc', 'shipping' ), EVOSAK_Scope::resolve( '/wc/v3/shipping_methods' ) );
		$this->assertSame( array( 'wc', 'taxes' ), EVOSAK_Scope::resolve( '/wc/v3/taxes/classes' ) );
		$this->assertSame( array( 'wc', 'other' ), EVOSAK_Scope::resolve( '/wc/v3/something_new' ) );
		$this->assertSame( array( 'wc-analytics', 'analytics' ), EVOSAK_Scope::resolve( '/wc-analytics/reports/revenue/stats' ) );
		$this->assertSame( array( 'wc-admin', 'admin' ), EVOSAK_Scope::resolve( '/wc-admin/options' ) );
	}

	/**
	 * Non-WooCommerce and public routes are left alone.
	 */
	public function test_resolve_ignores_other_routes() {
		$this->assertNull( EVOSAK_Scope::resolve( '/wp/v2/posts' ) );
		$this->assertNull( EVOSAK_Scope::resolve( '/wc/store/v1/cart' ) );
		$this->assertNull( EVOSAK_Scope::resolve( '/wc/v3' ) );
		$this->assertNull( EVOSAK_Scope::resolve( '/' ) );
	}

	/**
	 * Method → action.
	 */
	public function test_action_for_method() {
		$this->assertSame( 'read', EVOSAK_Scope::action_for_method( 'GET' ) );
		$this->assertSame( 'read', EVOSAK_Scope::action_for_method( 'head' ) );
		$this->assertSame( 'write', EVOSAK_Scope::action_for_method( 'POST' ) );
		$this->assertSame( 'write', EVOSAK_Scope::action_for_method( 'PUT' ) );
		$this->assertSame( 'write', EVOSAK_Scope::action_for_method( 'DELETE' ) );
	}

	/**
	 * Normalisation drops junk and duplicates.
	 */
	public function test_normalize() {
		$this->assertSame( array( 'orders:read', 'products:write' ), EVOSAK_Scope::normalize( 'Orders:READ, products:write, orders:read, nope:read, orders:delete' ) );
		$this->assertSame( array( '*:read' ), EVOSAK_Scope::normalize( array( '*:read' ) ) );
		$this->assertSame( array(), EVOSAK_Scope::normalize( '' ) );
	}

	/**
	 * Matching rules: exact, wildcard, write implies read.
	 */
	public function test_allows() {
		$s = EVOSAK_Scope::normalize( 'orders:read,products:write' );
		$this->assertTrue( EVOSAK_Scope::allows( $s, 'orders', 'read' ) );
		$this->assertFalse( EVOSAK_Scope::allows( $s, 'orders', 'write' ) );
		$this->assertTrue( EVOSAK_Scope::allows( $s, 'products', 'read' ) );
		$this->assertTrue( EVOSAK_Scope::allows( $s, 'products', 'write' ) );
		$this->assertFalse( EVOSAK_Scope::allows( $s, 'customers', 'read' ) );

		$all_read = EVOSAK_Scope::normalize( '*:read' );
		$this->assertTrue( EVOSAK_Scope::allows( $all_read, 'customers', 'read' ) );
		$this->assertFalse( EVOSAK_Scope::allows( $all_read, 'customers', 'write' ) );

		$this->assertFalse( EVOSAK_Scope::allows( array(), 'orders', 'read' ), 'no scope = nothing (the caller treats an empty list as unrestricted before asking)' );
	}

	/**
	 * IP allowlist: exact, CIDR v4/v6, wildcard, empty, garbage.
	 */
	public function test_ip_allowed() {
		$this->assertTrue( EVOSAK_Scope::ip_allowed( '1.2.3.4', '' ) );
		$this->assertTrue( EVOSAK_Scope::ip_allowed( '1.2.3.4', '1.2.3.4' ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( '1.2.3.5', '1.2.3.4' ) );
		$this->assertTrue( EVOSAK_Scope::ip_allowed( '10.20.30.40', "192.168.0.1\n10.0.0.0/8" ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( '11.0.0.1', '10.0.0.0/8' ) );
		$this->assertTrue( EVOSAK_Scope::ip_allowed( '203.0.113.200', '203.0.113.128/25' ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( '203.0.113.100', '203.0.113.128/25' ) );
		$this->assertTrue( EVOSAK_Scope::ip_allowed( '2001:db8::1', '2001:db8::/32' ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( '2001:db9::1', '2001:db8::/32' ) );
		$this->assertTrue( EVOSAK_Scope::ip_allowed( '8.8.8.8', '*' ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( '', '1.2.3.4' ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( 'not-an-ip', '1.2.3.4' ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( '1.2.3.4', '1.2.3.4/99' ) );
		$this->assertFalse( EVOSAK_Scope::ip_allowed( '1.2.3.4', '2001:db8::/32' ), 'v4 against a v6 CIDR never matches' );
	}

	/**
	 * Rate window.
	 */
	public function test_within_rate() {
		$this->assertTrue( EVOSAK_Scope::within_rate( 0, 0 ) );
		$this->assertTrue( EVOSAK_Scope::within_rate( 999, 0 ) );
		$this->assertTrue( EVOSAK_Scope::within_rate( 59, 60 ) );
		$this->assertFalse( EVOSAK_Scope::within_rate( 60, 60 ) );
	}

	/**
	 * Policy form: the "Everything" row keeps its wildcard (regression: it used to be stripped,
	 * leaving an empty scope list, which means unrestricted).
	 */
	public function test_from_form() {
		$this->assertSame( array( '*:read' ), EVOSAK_Scope::from_form( array( '*' => array( 'read' => '1' ) ) ) );
		$this->assertSame( array( '*:write' ), EVOSAK_Scope::from_form( array( '*' => array( 'write' => '1' ) ) ) );
		$this->assertSame( array( 'orders:read', 'products:write' ), EVOSAK_Scope::from_form( array( 'orders' => array( 'read' => '1' ), 'products' => array( 'write' => '1' ) ) ) );
		$this->assertSame( array(), EVOSAK_Scope::from_form( array( 'nope' => array( 'read' => '1' ), 'orders' => array( 'delete' => '1' ) ) ) );
		$this->assertSame( array(), EVOSAK_Scope::from_form( 'garbage' ) );
		$this->assertSame( array(), EVOSAK_Scope::from_form( array( 'orders' => array( 'read' => '' ) ) ) );

		$s = EVOSAK_Scope::from_form( array( '*' => array( 'read' => '1' ) ) );
		$this->assertTrue( EVOSAK_Scope::allows( $s, 'orders', 'read' ) );
		$this->assertFalse( EVOSAK_Scope::allows( $s, 'orders', 'write' ), 'Everything: read must not allow writes' );
	}
}
