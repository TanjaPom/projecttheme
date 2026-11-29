<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$bean_data     = get_sub_field('bean_data');
$image         = get_sub_field('image');
$layout_variant = get_sub_field('layout_variant') ?: 'image_right';
$variant_class  = $layout_variant === 'image_left'
  ? ' coffee-card--image-left coffee-beans-workshops--image-left'
  : ' coffee-card--image-right coffee-beans-workshops--image-right';
?>
<div class="coffee-beans-workshops__wrapper">
  <article class="coffee-card coffee-beans-workshops<?php echo esc_attr($variant_class); ?>">
    <div class="coffee-card__content coffee-beans-workshops__content">
      <?php if ($coffee_number): ?>
        <p class="coffee-card__label coffee-beans-workshops__number"><?php echo esc_html($coffee_number); ?></p>
      <?php endif; ?>

      <?php if ($name_bean): ?>
        <h2 class="coffee-card__title coffee-beans-workshops__title"><?php echo nl2br(esc_html($name_bean)); ?></h2>
      <?php endif; ?>

      <?php if ($description): ?>
        <p class="coffee-card__description coffee-beans-workshops__description"><?php echo esc_html($description); ?></p>
      <?php endif; ?>

      <?php if ($bean_data): ?>
        <p class="coffee-beans-workshops__data"><?php echo esc_html($bean_data); ?></p>
      <?php endif; ?>
    </div>

    <?php if ($image): ?>
      <div class="coffee-card__media coffee-beans-workshops__media">
        <?php echo wp_get_attachment_image($image, 'large', false, [
          'class'    => 'coffee-card__image coffee-beans-workshops__image',
          'loading'  => 'lazy',
          'decoding' => 'async',
        ]); ?>
      </div>
    <?php endif; ?>
  </article>
</div>