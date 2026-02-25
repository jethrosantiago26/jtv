<?php
// Initialize $errors array if it doesn't exist
if (!isset($errors)) {
    $errors = array();
}

// Display errors if there are any
if (count($errors) > 0) : ?>
  <div class="error">
    <?php foreach ($errors as $error) : ?>
      <p><?php echo $error ?></p>
    <?php endforeach ?>
  </div>
<?php endif ?>