<?php
$headline       = get_sub_field('headline');
$text           = get_sub_field('text');
$espresso_image = get_sub_field('espresso_image');
$scoop_image    = get_sub_field('scoop_image');
?>
<div class="quote-home">
  <?php if ($espresso_image): ?>
    <div class="quote-home__espresso">
      <?php echo wp_get_attachment_image($espresso_image, 'large', false, [
        'class'    => 'quote-home__image',
        'alt'      => '',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>

  <div class="quote-home__content">
    <?php if ($headline): ?>
      <h2 class="quote-home__headline"><?php echo nl2br(esc_html($headline)); ?></h2>
    <?php endif; ?>

    <?php if ($text): ?>
      <p class="quote-home__text"><?php echo nl2br(esc_html($text)); ?></p>
    <?php endif; ?>
  </div>

  <?php if ($scoop_image): ?>
    <div class="quote-home__scoop">
      <?php echo wp_get_attachment_image($scoop_image, 'large', false, [
        'class'    => 'quote-home__image',
        'alt'      => '',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>
</div>
