<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$bean_data     = get_sub_field('bean_data');
?>
teeeest
 <div class="coffee-workshop-module row g-3">
    <?php if ($coffee_number): ?>
        <div class="col-12">
            <span class="coffee-number-badge text-muted"><?php echo esc_html($coffee_number); ?></span>
        </div>
    <?php endif; ?>

    <?php if ($name_bean): ?>
        <div class="col-12">
            <h3 class="bean-title"><?php echo esc_html($name_bean); ?></h3>
        </div>
    <?php endif; ?>

    <?php if ($description): ?>
        <div class="col-12">
            <div class="bean-description">
                <?php echo wp_kses_post($description); ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($bean_data): ?>
        <div class="col-12">
            <div class="bean-date text-muted small">
                <?php echo esc_html($bean_date); ?>
            </div>
        </div>
    <?php endif; ?>
</div>