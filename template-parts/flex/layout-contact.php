<?php
$title = get_sub_field('title');
$description = get_sub_field('description');
?>
<div class="contact__panel"<?php if (is_page(array('workshops', 'styleguide'))): ?> id="workshop-booking"<?php endif; ?>>
  <div class="contact__content">
    <?php if ($title): ?>
      <h2 class="contact__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($description): ?>
      <p class="contact__description"><?php echo esc_html($description); ?></p>
    <?php endif; ?>

    <div class="contact__form">
      <form class="contact__form-preview" aria-label="Contact form preview">
        <label>
          Full Name
          <input type="text" placeholder="e.g. Mads Hansen">
        </label>

        <label>
          Email Address
          <input type="email" placeholder="mads@example.com">
        </label>

        <label>
          Course Selection
          <input type="text" placeholder="Course Name">
        </label>

        <label>
          Preferred Date
          <input type="text" placeholder="DD.MM.YYYY">
        </label>

        <button type="button">Submit Workshop Request</button>
      </form>
    </div>
  </div>
</div>
