<?php

/**
 * Title: Featured Products Grid
 * Slug: bigexporter/featured-products-grid
 * Description: A 3 column grid displaying featured products with Frost theme styling
 * Categories: woocommerce, featured
 * Keywords: products, featured, grid, woocommerce
 * Block Types: woocommerce/product-collection
 */
?>

<!-- wp:group {"metadata":{"categories":["bigexporter"],"patternName":"bigexporter/sale-products-4-col","name":"Sale Products 4 Column"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large"}}},"layout":{"type":"constrained","contentSize":""}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--large)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|x-small"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
	<div class="wp-block-group"><!-- wp:riaco-icon-block/riaco-icon-block {"icon":"Clock","size":28,"iconColor":"#0092b8"} -->
		<div class="wp-block-riaco-icon-block-riaco-icon-block">
			<div style="color:#0092b8;background-color:transparent;background:transparent;display:inline-block"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
					<circle cx="12" cy="12" r="10"></circle>
					<polyline points="12 6 12 12 16 14"></polyline>
				</svg></div>
		</div>
		<!-- /wp:riaco-icon-block/riaco-icon-block -->

		<!-- wp:paragraph {"className":"beinc-pill","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"backgroundColor":"secondary","textColor":"primary","fontSize":"small"} -->
		<p class="beinc-pill has-primary-color has-secondary-background-color has-text-color has-background has-link-color has-small-font-size"><strong>Limited Time Deals</strong></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"0"}}},"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size" style="margin-bottom:0">This Week's Best Offers</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|dark-gray"}}},"spacing":{"margin":{"right":"0","left":"0","top":"0","bottom":"0"}}},"textColor":"dark-gray"} -->
	<p class="has-text-align-center has-dark-gray-color has-text-color has-link-color" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0">Don't miss out on these exceptional wholesale deals. Inventory moves fast.<br>Contact us today to secure your order.</p>
	<!-- /wp:paragraph -->

	<!-- wp:woocommerce/product-collection {"queryId":6,"query":{"perPage":4,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":true,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"__privatePreviewState":{"isPreview":false,"previewMessage":"Actual products will vary depending on the page being viewed."},"align":"wide","className":"bigexport-sale-collection"} -->
	<div class="wp-block-woocommerce-product-collection alignwide bigexport-sale-collection"><!-- wp:woocommerce/product-template {"align":"wide"} -->
		<!-- wp:woocommerce/product-image {"showSaleBadge":false,"isDescendentOfQueryLoop":true,"aspectRatio":"4/3"} -->
		<!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
		<!-- /wp:woocommerce/product-image -->

		<!-- wp:post-title {"textAlign":"center","level":3,"isLink":true,"fontSize":"small","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

		<!-- wp:woocommerce/product-summary {"isDescendentOfQueryLoop":true,"fontSize":"x-small","style":{"spacing":{"padding":{"right":"var:preset|spacing|x-small","left":"var:preset|spacing|x-small"}}}} /-->

		<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"textAlign":"center","fontSize":"small"} /-->
		<!-- /wp:woocommerce/product-template -->
	</div>
	<!-- /wp:woocommerce/product-collection -->
</div>
<!-- /wp:group -->