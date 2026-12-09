<?php get_header(); ?>

<main id="main" class="wrap content">
	<div class="woocommerce-content-layout">
		<div class="woocommerce-page-content">
			<div class="woocommerce-category-sidebar">
				<?php add_product_category_subnav(); ?>
			</div>

			<div class="woocommerce-main-content">
				<?php
				if ( is_shop() ) {
					if ( apply_filters( 'woocommerce_show_page_title', true ) ) {
						?>
						<h1 class="page-title"><?php woocommerce_page_title(); ?></h1>
						<?php
					}

					do_action( 'woocommerce_archive_description' );

					$categories = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'hide_empty' => true,
							'orderby'    => 'menu_order',
							'order'      => 'ASC',
						)
					);
					$shown_products = array();

					if ( ! is_wp_error( $categories ) ) {
						foreach ( $categories as $category ) {
							$products = new WP_Query(
								array(
									'post_type'           => 'product',
									'post_status'         => 'publish',
									'posts_per_page'      => -1,
									'post__not_in'        => $shown_products,
									'orderby'             => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
									'ignore_sticky_posts' => true,
									'no_found_rows'       => true,
									'meta_query'          => WC()->query->get_meta_query(),
									'tax_query'           => array_merge(
										WC()->query->get_tax_query(),
										array(
											array(
												'taxonomy'         => 'product_cat',
												'field'            => 'term_id',
												'terms'            => $category->term_id,
												'include_children' => false,
											),
										)
									),
								)
							);

							if ( ! $products->have_posts() ) { continue; }
							?>
							<section class="shop-menu-section" aria-labelledby="category-<?php echo esc_attr( $category->term_id ); ?>">
								<h2 id="category-<?php echo esc_attr( $category->term_id ); ?>"><?php echo esc_html( wp_specialchars_decode( $category->name, ENT_QUOTES ) ); ?></h2>
								<?php
								wc_set_loop_prop( 'columns', wc_get_default_products_per_row() );
								woocommerce_product_loop_start();
								while ( $products->have_posts() ) {
									$products->the_post();
									$shown_products[] = get_the_ID();
									wc_get_template_part( 'content', 'product' );
								}
								woocommerce_product_loop_end();
								?>
							</section>
							<?php
							wp_reset_postdata();
						}
					}
				} else {
					woocommerce_content();
				}
				?>
			</div>
		</div>
	</div>
</main>

<?php get_footer();
