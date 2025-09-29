<?php

$images = get_field('carousel');

$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = esc_attr( $block['anchor'] );
}

$class_name = 'carousel';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}
?>
<div id="<?= $anchor?>" class="<?= $class_name ?>">
    <?php
        foreach( $images as $image ):
            echo wp_get_attachment_image( $image['ID'], 'full');
        endforeach
    ?>
</div>