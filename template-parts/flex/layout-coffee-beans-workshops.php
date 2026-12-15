<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$roast         = get_sub_field('roast');
$process       = get_sub_field('process');
$elevation     = get_sub_field('elevation');
$info_1        = get_sub_field('info_1');
$info_2        = get_sub_field('info_2');
$image         = get_sub_field('image');
$mobile_image  = get_sub_field('mobile_image');
$image_id      = $image ?: $mobile_image;
$mobile_srcset = $mobile_image ? wp_get_attachment_image_srcset($mobile_image, 'large') : false;
$mobile_src    = $mobile_image ? wp_get_attachment_image_url($mobile_image, 'large') : false;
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

      <?php if ($roast || $process || $elevation || $info_1 || $info_2): ?>
        <div class="coffee-beans-workshops__data-list">
          <?php foreach ([
            'Roast'   => $roast,
            'Process' => $process,
            'Elev'    => $elevation,
          ] as $label => $value): ?>
            <?php if ($value): ?>
              <p class="coffee-beans-workshops__data-row">
                <strong><?php echo esc_html($label); ?>:</strong>
                <?php echo esc_html($value); ?>
              </p>
            <?php endif; ?>
          <?php endforeach; ?>
          <?php if ($info_1 || $info_2): ?>
            <div class="coffee-beans-workshops__info-row">
              <?php foreach ([$info_1, $info_2] as $info): ?>
                <?php if ($info): ?>
                  <p class="coffee-beans-workshops__data-row"><strong><?php echo esc_html($info); ?></strong></p>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($image_id): ?>
      <div class="coffee-card__media coffee-beans-workshops__media">
        <picture>
          <?php if ($mobile_src): ?>
            <source
              media="(max-width: 767.98px)"
              srcset="<?php echo esc_attr($mobile_srcset ?: $mobile_src); ?>"
              sizes="100vw"
            >
          <?php endif; ?>
          <?php echo wp_get_attachment_image($image_id, 'large', false, [
            'class'    => 'coffee-card__image coffee-beans-workshops__image',
            'loading'  => 'lazy',
            'decoding' => 'async',
          ]); ?>
        </picture>
      </div>
    <?php endif; ?>
  </article>
</div>