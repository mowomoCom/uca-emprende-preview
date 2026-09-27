<?php
/**
 * Artículo · cabecera (ArticuloPage.jsx :32-62).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_article_header_post' ) ) {
	function mwm_uca_article_header_post( $block = null ): int {
		$id = ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( $id && 'post' === get_post_type( $id ) ) {
			return $id;
		}
		$args  = array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' );
		$key   = '';
		$first = $key ? get_posts( $args + array( 'meta_query' => array( array( 'key' => $key, 'value' => array( '', 'a:0:{}' ), 'compare' => 'NOT IN' ) ) ) ) : array();
		if ( ! $first ) {
			$first = get_posts( $args );
		}
		return $first ? (int) $first[0] : 0;
	}
}

$mwm_id = mwm_uca_article_header_post( $block ?? null );
if ( ! $mwm_id ) {
	return;
}

$mwm_title = get_the_title( $mwm_id );
$mwm_cats  = get_the_category( $mwm_id );
$mwm_cat   = $mwm_cats ? $mwm_cats[0] : null;
$mwm_lead  = (string) mwm_uca_meta( $mwm_id, 'lead' );
if ( '' === $mwm_lead && has_excerpt( $mwm_id ) ) {
	$mwm_lead = get_the_excerpt( $mwm_id );
}

$mwm_uid    = (int) get_post_field( 'post_author', $mwm_id );
$mwm_author = $mwm_uid ? (string) get_the_author_meta( 'display_name', $mwm_uid ) : '';
$mwm_dp     = mwm_uca_date_parts( (string) get_the_date( 'Y-m-d', $mwm_id ) );
$mwm_date   = $mwm_dp['ts'] ? (int) $mwm_dp['day'] . ' de ' . $mwm_dp['month'] . ' de ' . $mwm_dp['year'] : '';

$mwm_blog_url = (int) get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : mwm_uca_page_url( 'blog' );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-article-header mwm-grid-bg alignfull' ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<div class="mwm-container">
		<?php
		if ( ! empty( $attributes['showBreadcrumb'] ) ) {
			$mwm_crumbs = array( array( __( 'Blog', 'ucaemprende' ), $mwm_blog_url ) );
			echo mwm_uca_breadcrumb( $mwm_cat ? $mwm_crumbs : array(), $mwm_cat ? $mwm_cat->name : __( 'Blog', 'ucaemprende' ) ); // phpcs:ignore
		}
		?>
		<div class="mwm-article-header__inner">
			<?php if ( $mwm_cat ) : ?>
				<a class="mwm-eyebrow mwm-article-header__cat" href="<?php echo esc_url( get_category_link( $mwm_cat ) ); ?>"><?php echo esc_html( $mwm_cat->name ); ?></a>
			<?php endif; ?>
			<h1 class="mwm-article-header__title"><?php echo esc_html( $mwm_title ); ?></h1>
			<?php if ( '' !== $mwm_lead ) : ?>
				<p class="mwm-article-header__lead"><?php echo esc_html( $mwm_lead ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['showMeta'] ) ) : ?>
				<div class="mwm-article-header__meta">
					<?php if ( '' !== $mwm_author ) : ?>
						<span class="mwm-article-header__author">
							<span class="mwm-article-header__avatar" aria-hidden="true"><?php echo esc_html( mwm_uca_initials( $mwm_author ) ); ?></span>
							<strong><?php echo esc_html( $mwm_author ); ?></strong>
						</span>
						<span class="mwm-article-header__sep" aria-hidden="true">·</span>
					<?php endif; ?>
					<?php if ( '' !== $mwm_date ) : ?>
						<time datetime="<?php echo esc_attr( get_the_date( 'c', $mwm_id ) ); ?>"><?php echo esc_html( $mwm_date ); ?></time>
						<span class="mwm-article-header__sep" aria-hidden="true">·</span>
					<?php endif; ?>
					<span><?php echo esc_html( mwm_uca_read_time( $mwm_id ) ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
