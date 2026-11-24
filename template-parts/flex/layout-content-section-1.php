<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$bean_data     = get_sub_field('bean_data');
$image         = get_sub_field('image');
?>
<div class="content-section-1">
  <?php if ($image): ?>
    <div class="content-section-1__media">
      <?php echo wp_get_attachment_image($image, 'large', false, [
        'class'    => 'content-section-1__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>

  <div class="content-section-1__content">
    <?php if ($coffee_number): ?>
      <p class="content-section-1__number"><?php echo esc_html($coffee_number); ?></p>
    <?php endif; ?>

    <?php if ($name_bean): ?>
      <h2 class="content-section-1__title"><?php echo nl2br(esc_html($name_bean)); ?></h2>
    <?php endif; ?>

    <?php if ($description): ?>
      <p class="content-section-1__description"><?php echo esc_html($description); ?></p>
    <?php endif; ?>

    <?php if ($bean_data): ?>
      <p class="content-section-1__data"><?php echo esc_html($bean_data); ?></p>
    <?php endif; ?>
  </div>
</div>
