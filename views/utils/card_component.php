<?php /* require_once "../utils/tag_helper.php"; */
// var_dump($tagLower);
// var_dump($course['tags']);
// var_dump(json_decode($course['tags'], true));
require_once __DIR__ . "/tag_helper.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
  <link href="../css/button_action.css" rel="stylesheet">
  <link href="../css/card_component.css" rel="stylesheet">
</head>

<body>
  <div
    data-id="<?= $course['course_id'] ?>"
    data-tags='<?= strtolower(implode(",", json_decode($course["tags"], true))) ?>'
    style="background-color:#1F4FA3; border-radius: 25px;"
    class="card">

    <div class="card-header">
      <div class="thumbnail-container">
        <img src="<?= htmlspecialchars($course['thumbnail']) ?>" alt="<?= htmlspecialchars($course['title']) ?>"
          class="thumbnail-image">
      </div>
    </div>

    <div class="card-body">

      <div class="subtitle-row">
        <p class="subtitle">
          <?= htmlspecialchars($course['title']) ?>
        </p>

        <div class="rating">
          <span class="star">★</span>
          <span class="rating-value"> <?= htmlspecialchars($course['rating']) ?> </span>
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
              <span>
                <?= strtoupper($tag) ?>
              </span>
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

          <div class="tech-badge git">
            <div class="tech-icon">
              <i class="fa-brands fa-git"></i>
            </div>
            <span>Git</span>
          </div>

        <?php endif; ?>

      </div>

      <div style="display: flex;" class="card-actions">

        <a href="javascript:void(0)" class="btn-action edit" onclick='openEditCourse(<?= json_encode($course) ?>)'>
          <i class="fa-solid fa-pen-to-square"></i>
        </a>
        <a href="../controllers/course_delete.php?id=<?= $course['course_id'] ?>" class="btn-action delete"
          onclick="return confirm('Are you sure you want to delete this course?');">
          <i class="fa-solid fa-trash"></i>
        </a>
      </div>
    </div>
  </div>
</body>

</html>
