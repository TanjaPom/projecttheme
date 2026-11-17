<?php
$title            = get_sub_field('title');
$subtitle         = get_sub_field('subtitle');
$logo             = get_sub_field('logo');
$background_image = get_sub_field('background_image');
$background_url   = $background_image ? wp_get_attachment_image_url($background_image, 'full') : '';
?>
<section class="hero-1"<?php if ($background_url): ?> style="--hero-1-background-image: url('<?php echo esc_url($background_url); ?>');"<?php endif; ?>>
  <div class="hero-1__overlay" aria-hidden="true"></div>
  <div class="hero-1__content">
    <?php if ($title || $logo): ?>
      <h1 class="hero-1__title">
        <?php if ($logo): ?>
          <?php echo wp_get_attachment_image($logo, 'full', false, [
            'class' => 'hero-1__logo',
            'alt'   => $title ?: __('Crema Coffee', 'projecttheme'),
          ]); ?>
        <?php else: ?>
          <?php echo esc_html($title); ?>
        <?php endif; ?>
      </h1>
    <?php endif; ?>

    <?php if ($subtitle): ?>
      <p class="hero-1__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </div>
</section>
