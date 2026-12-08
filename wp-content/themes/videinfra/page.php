<?php
get_header();
?>
<main class="page-content-wrapper js-page-content-wrapper ui-light-background" data-barba="container" data-barba-namespace="page">
    <?php
    if ( have_posts() ) {
        while ( have_posts() ) {
            the_post();
            the_content();
        }
    }
    ?>
</main>
<?php
get_footer();