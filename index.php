

<?php
 
$posts = [
  ['title' => 'World news 1',
   'published' => '16.09.2025',
   'author' => 'Kaspar',
   'body' => 'Some world news body 1'],
  ['title' => 'World news 2',
   'published' => '16.09.2025',
   'author' => 'Martin',
   'body' => 'Some world news body 1'],
  ['title' => 'World news 2',
   'published' => '16.09.2025',
   'author' => 'Suursalu',
   'body' => 'Some world news body 1']
];

?>

<?php include __DIR__ . '/partials/header.php'; ?>



<main class="container">
  <?php include __DIR__ . '/partials/hero.php'; ?>
  <?php include __DIR__ . '/partials/featured.php'; ?>

  <div class="row g-5">
    <div class="col-md-8">
      <?php include __DIR__ . '/partials/posts.php'; ?>
    </div>
    <div class="col-md-4">
      <?php include __DIR__ . '/partials/sidebar.php'; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="../assets/dist/js/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
</body>

</html>