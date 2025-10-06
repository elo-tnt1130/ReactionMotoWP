<?php
/**
 * Title: Hidden No Results Content
 * Slug: motorcycle-repair/hidden-no-results-content
 * Inserter: no
 */
?>
<!-- wp:paragraph -->
<p>
<?php echo esc_html_x( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'Message explaining that there are no results returned from a search', 'motorcycle-repair' ); ?>
</p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_html_x( 'Search', 'label', 'motorcycle-repair' ); ?>","placeholder":"<?php echo esc_attr_x( 'Search...', 'placeholder for search field', 'motorcycle-repair' ); ?>","showLabel":false,"buttonText":"<?php esc_attr_e( 'Search', 'motorcycle-repair' ); ?>","buttonUseIcon":true} /-->