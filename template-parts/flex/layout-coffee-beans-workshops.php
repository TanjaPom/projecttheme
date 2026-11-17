<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$bean_data     = get_sub_field('bean_data');
?>

<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$bean_data     = get_sub_field('bean_data');
?>
<div class="row g-5">
  <?php if ($coffee_number) : ?>
    <div class="col-md-3">
      <span class="display-4"><?php echo esc_html($coffee_number); ?></span>
    </div>
  <?php endif; ?>

  <div class="col-md-9">
    <?php if ($name_bean) : ?>
      <h3><?php echo nl2br(esc_html($name_bean)); ?></h3>
    <?php endif; ?>

    <?php if ($description) : ?>
      <p><?php echo esc_html($description); ?></p>
    <?php endif; ?>

    <?php if ($bean_data) : ?>
      <small class="text-muted"><?php echo esc_html($bean_data); ?></small>
    <?php endif; ?>
  </div>
</div>