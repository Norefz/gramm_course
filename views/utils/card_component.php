<?php
require_once __DIR__ . "/tag_helper.php";





// Cegah error kalau variable tidak dikirim
if (!isset($course) || !is_array($course) || empty($course)) {
  return; // jangan tampilkan apa pun
}

$tags = [];
if (!empty($course["tags"])) {
  $decoded = json_decode($course["tags"], true);
  if (is_array($decoded)) $tags = $decoded;
}
?>

<div
  data-id="<?= htmlspecialchars($course['course_id']) ?>"
  data-tags='<?= strtolower(implode(",", $tags)) ?>'
  class="card"
  style="background-color:#1F4FA3; border-radius:25px;">

  <!-- Thumbnail -->
  <div class="card-header">
    <div class="thumbnail-container">
      <img src="<?= htmlspecialchars($course['thumbnail']) ?>"
        alt="<?= htmlspecialchars($course['title']) ?>"
        class="thumbnail-image">
    </div>
  </div>

  <div class="card-body">

    <!-- Title & Rating -->
    <div class="subtitle-row">
      <p class="subtitle"><?= htmlspecialchars($course['title']) ?></p>

      <div class="rating">
        <span class="star">★</span>
        <span class="rating-value"><?= htmlspecialchars($course['rating']) ?></span>
      </div>
    </div>

    <!-- Description -->
    <p class="description">
      <?= htmlspecialchars($course['description']) ?>
    </p>

    <!-- TAGS -->
    <div class="tech-stack">
      <?php if (!empty($tags)): ?>
        <?php foreach ($tags as $tag): ?>
          <?php $lower = strtolower($tag); ?>
          <div class="tech-badge <?= $lower ?>">
            <div class="tech-icon">
              <i class="<?= getTagIcon($lower) ?>"></i>
            </div>
            <span><?= strtoupper($tag) ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- ADMIN ONLY -->
    <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["role"] === "admin"): ?>
      <div class="card-actions" style="display:flex;">

        <a href="javascript:void(0)"
          class="btn-action edit"
          onclick='openEditCourse(<?= json_encode($course) ?>)'>
          <i class="fa-solid fa-pen-to-square"></i>
        </a>

        <a href="../controllers/course_delete.php?id=<?= $course['course_id'] ?>"
          class="btn-action delete"
          onclick="return confirm('Are you sure you want to delete this course?');">
          <i class="fa-solid fa-trash"></i>
        </a>

      </div>
    <?php endif; ?>

  </div>
</div>
