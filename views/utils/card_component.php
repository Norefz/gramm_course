<?php /* require_once "../utils/tag_helper.php"; */

var_dump($course['tags']);
var_dump(json_decode($course['tags'], true));
require_once __DIR__ . "/tag_helper.php";
?>



<div class="card">
  <div class="card-header">
    <div class="thumbnail-container">
      <img
        src="<?= htmlspecialchars($course['thumbnail']) ?>"
        alt="<?= htmlspecialchars($course['title']) ?>"
        class="thumbnail-image">
    </div>
  </div>

  <div class="card-body">

    <div class="subtitle-row">
      <p class="subtitle"><?= htmlspecialchars($course['title']) ?></p>

      <div class="rating">
        <span class="star">★</span>
        <span class="rating-value">4.5</span>
      </div>
    </div>

    <p class="description">
      <?= htmlspecialchars($course['description']) ?>
    </p>


    <div class="tech-stack">

      <?php
      if (!empty($course['tags'])):
        $tags = json_decode($course['tags'], true);

        foreach ($tags as $tag):
          $tagLower = strtolower($tag);
      ?>
          <div class="tech-badge <?= $tagLower ?>">
            <div class="tech-icon">
              <i class="<?= getTagIcon($tagLower) ?>"></i>
            </div>
            <span><?= strtoupper($tag) ?></span>
          </div>

        <?php endforeach;
      else: ?>

        <!-- Default Jika Tidak Ada JSON Tag -->
        <div class="tech-badge css">
          <div class="tech-icon">
            <i class="fa-brands fa-css3-alt"></i>
          </div>
          <span>CSS</span>
        </div>

        <div class="tech-badge php">
          <div class="tech-icon">
            <i class="fa-brands fa-php"></i>
          </div>
          <span>PHP</span>
        </div>

      <?php endif; ?>

    </div>

  </div>
</div>
