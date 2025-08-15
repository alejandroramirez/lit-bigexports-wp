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

<!-- wp:group {"metadata":{"categories":["woocommerce","featured"],"patternName":"frost-child/featured-products-grid","name":"Featured Products Grid"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small"},"blockGap":"0px"},"color":{"gradient":"linear-gradient(180deg,rgb(254,254,254) 28%,rgb(255,166,0) 96%)"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-color has-text-color has-background has-link-color" style="background:linear-gradient(180deg,rgb(254,254,254) 28%,rgb(255,166,0) 96%);padding-top:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--small)">
	<!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small)">FEATURED PRODUCTS</h2>
	<!-- /wp:heading -->

	<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":6,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":true,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"__privatePreviewState":{"isPreview":false,"previewMessage":"Actual products will vary depending on the page being viewed."},"align":"wide","className":"sws-featured-product-grid","layout":{"type":"default"}} -->
	<div class="wp-block-woocommerce-product-collection alignwide sws-featured-product-grid">
		<!-- wp:woocommerce/product-template {"align":"wide","fontSize":"x-small"} -->
		<!-- wp:woocommerce/product-image {"showSaleBadge":false,"isDescendentOfQueryLoop":true,"aspectRatio":"3/4"} -->
		<!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
		<!-- /wp:woocommerce/product-image -->

		<!-- wp:post-title {"textAlign":"center","level":3,"isLink":true,"fontSize":"small","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

		<!-- wp:woocommerce/product-summary {"isDescendentOfQueryLoop":true} /-->

		<!-- wp:woocommerce/product-button {"textAlign":"center","isDescendentOfQueryLoop":true} /-->
		<!-- /wp:woocommerce/product-template -->
	</div>
	<!-- /wp:woocommerce/product-collection -->
</div>
<!-- /wp:group -->