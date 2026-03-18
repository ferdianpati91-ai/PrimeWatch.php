<?php if($_POST["password"] == "doyouthinkihaveforgotten?"): ?>
  <?php
    $email = $_POST['email'];
    $filmz = [
        [
            'img' => 'Resource/Avatar.jpeg',
            'judul' => 'Avatar: Fire and Ash',
            'genre' => 'Sci-Fi, Adventure, Fantasy',
            'rating' => '7.4/10'
        ],
        [
            'img' => 'Resource/StarWars.jpeg',
            'judul' => 'Star Wars: The Force Awakens',
            'genre' => 'Sci-Fi, Action, Adventure',
            'rating' => '8.0/10'
        ],
        [
            'img' => 'Resource/Avengers.jpeg',
            'judul' => 'Avengers: Doomsday',
            'genre' => 'Action, Sci-Fi',
            'rating' => '7.2/10'
        ],
        [
            'img' => 'Resource/JW.jpeg',
            'judul' => 'Jurassic World',
            'genre' => 'Action, Adventure, Sci-Fi',
            'rating' => '7.3/10'
        ],
        [
            'img' => 'Resource/DSKNYIC.jpeg',
            'judul' => 'Demon Slayer: Kimetsu no Yaiba Infinity Castle',
            'genre' => 'Action, Adventure, Fantasy',
            'rating' => '8.2/10'
        ],
        [
            'img' => 'Resource/GxK.jpeg',
            'judul' => 'Godzilla x Kong: The New Empire',
            'genre' => 'Action, Adventure, Fantasy',
            'rating' => '7.6/10'
        ],
        [
            'img' => 'Resource/Fast X.jpeg',
            'judul' => 'Fast X',
            'genre' => 'Action, Adventure, Crime',
            'rating' => '7.1/10'
        ]
    ];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body class="dashboard-body">
    <div class="header">
      <div class="logo">PrimeWatch</div>
        <div class="user-email">
          <?php echo $email; ?>
        </div>
    </div>
    <div class="header-dashboard">
      <h1 class="dashboard-title">PrimeWatch</h1>
      <h2 class="dashboard-subtitle">Skip the Line, Start the Show</h2>
    </div>
    <div class="movie-list">
      <?php foreach($filmz as $f): ?>
        <div class="poster">
          <img src="<?php echo $f['img']; ?>" alt="Poster <?php echo $f['judul']; ?>" class="poster-img" />
          <h3><?php echo $f['judul'] ?></h3>
          <p>Genre: <?php echo $f['genre'] ?></p>
          <p>Rating: <?php echo $f['rating'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="pesanD-button">
      <form action="formPesan.php">
        <button>Pesan Tiket</button>
      </form>
    </div>
  </body>
</html>
<?php else: ?>
  <h2>Wrong password,<br>With nothing to do I could lay and just look in your eyes</h2>
  <img src="Resource/.tentangsampeyan.jpg" style="width: 350px; filter: grayscale(150%);">
<?php endif; ?>