<?php
/**
 * Testimonial Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults. MA I NOMI POSSONO ESSERE UGUALI IN BLU E IN ROSSO?
    $progress_bar = get_field('progress_bar');


// ancora html
    $anchor = '';
    if ( ! empty( $block['anchor'] ) ) {
        $anchor = esc_attr( $block['anchor'] );

    }

// Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'progress_bar';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }
    if ( ! empty( $block['align'] ) ) {
        $class_name .= ' align' . $block['align'];
    }

?>

<!-- SISTEMA DA QUI -->

<div id="<?php echo $anchor ?>" class="<?php echo $class_name ?>">
   <link rel="stylesheet" type="text/css" href="style.css">

<body>
  <div class="container">
    <div class='progress-bar'>
      <div class='prog-status'></div>
</div>
<span class="number"></span>