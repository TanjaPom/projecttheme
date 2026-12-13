<?php
$quote = get_sub_field('quote_text');
$image = get_sub_field('image');
?>
<div class="quote-1">
  <?php if ($quote): ?>
    <blockquote class="quote-1__content">
      <p class="quote-1__text"><?php echo nl2br(esc_html($quote)); ?></p>
    </blockquote>
  <?php endif; ?>

  <?php if ($image): ?>
    <div class="quote-1__media">
      <?php echo wp_get_attachment_image($image, 'large', false, [
        'class'    => 'quote-1__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>
</div>
