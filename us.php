
<?php

$posts = [
  ['title' => 'US news 1',
   'published' => '16.09.2025',
   'author' => 'Kaspar',
   'body' => 'Some US news body 1'],
    ['title' => 'U.S news 2',
   'published' => '16.09.2025',
   'author' => 'Martin',
   'body' => 'Some U.S news body 2'],
   ['title' => 'U.S news 2',
   'published' => '16.09.2025',
   'author' => 'Suursalu',
   'body' => 'Some U.S news body 3']
]; 

?>


<?php include __DIR__ . '/partials/header.php'; ?>
    <main class="container">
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
    <script
      src="../assets/dist/js/bootstrap.bundle.min.js"
      class="astro-vvvwv3sm"
    ></script>
  </body>
</html>

