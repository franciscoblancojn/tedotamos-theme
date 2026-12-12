<?php
$page_header = martfury_get_page_header();
$classes = 'container';
if ( is_page_template( 'template-large-container.php' ) ) {
	$classes = 'martfury-container';
}
$classes = apply_filters('martfury_page_header_container_class', $classes);
?>

<div class="page-header page-header-page">
    <div class="page-breadcrumbs">
        <div class="<?php echo esc_attr( $classes ); ?>">
			<?php martfury_get_breadcrumbs(); ?>
        </div>
    </div>
	<?php
    if ( in_array( 'title', $page_header ) ) {
		$title_tag = tag_escape( apply_filters( 'tedotamos_page_title_tag', 'h1' ) ); // TeDotamos: sin H1 doble en páginas con banner
		the_title( '<' . $title_tag . ' class="entry-title">', '</' . $title_tag . '>' );
	}
	?>
</div>