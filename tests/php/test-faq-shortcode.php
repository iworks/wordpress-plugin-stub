<?php
/**
 * FAQ shortcode security tests.
 *
 * @package wordpress_plugin_stub
 */

/**
 * Test cases for the FAQ shortcode.
 */
class FAQShortcodeTest extends WP_UnitTestCase {

	/**
	 * Verify that an unsupported tag falls back to a safe HTML container.
	 */
	public function test_shortcode_replaces_unsupported_tag() {
		require_once dirname( __DIR__, 2 ) . '/includes/iworks/wordpress-plugin-stub/posttypes/class-iworks-wordpress-plugin-stub-posttype.php';
		require_once dirname( __DIR__, 2 ) . '/includes/iworks/wordpress-plugin-stub/posttypes/class-iworks-wordpress-plugin-stub-posttype-faq.php';

		$faq = new iworks_wordpress_plugin_stub_posttype_faq();
		$faq->action_init_register_post_type();
		$faq->action_init_register_taxonomy();

		$term = wp_insert_term( 'Security FAQ', 'iworks_faq_group' );
		$this->assertFalse( is_wp_error( $term ) );

		$post_id = wp_insert_post(
			array(
				'post_type'   => 'iworks_faq',
				'post_status' => 'publish',
				'post_title'  => 'Test FAQ',
				'post_content' => 'Test answer',
			)
		);
		$this->assertNotWPError( $post_id );
		wp_set_object_terms( $post_id, (int) $term['term_id'], 'iworks_faq_group' );

		$output = $faq->shortcode_list(
			array(
				'tag'     => 'img onerror=alert(1)',
				'term_id' => $term['term_id'],
			)
		);

		$this->assertStringStartsWith( '<aside ', $output );
		$this->assertStringEndsWith( '</aside>', $output );
		$this->assertStringNotContainsString( 'onerror', $output );
	}
}
