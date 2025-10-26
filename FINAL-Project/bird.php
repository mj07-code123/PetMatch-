<?php
include 'db_connection.php';

// Fetch all birds from the database
$sql = "SELECT * FROM pets WHERE category='Bird'";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PetMatch — Birds</title>
  <meta name="description" content="Find birds for sale or adoption — parrots, lovebirds, cockatiels and more at Pawfect Match." />
  <link rel="stylesheet" href="style.css">
  <style>
    .hidden { display: none; }
    .filter-btn {
      background: #f0f0f0;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      cursor: pointer;
      transition: background 0.2s;
      font-weight: 600;
    }
    .filter-btn.active {
      background: #0099ff;
      color: white;
    }
    .bird-buttons {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-bottom: 20px;
    }
  </style>
</head>

<body>
  <div class="container">
    <!-- HEADER -->
    <header>
      <a href="home.php" class="brand" aria-label="Pawfect Match homepage">
        <div class="logo" aria-hidden>PM</div>
        <div>
          <strong>PetMatch</strong><br>
          <span style="font-size:12px;color:#666">Buy • Sell • Rehome</span>
        </div>
      </a>
      <nav aria-label="Main navigation">
        <ul>
          <li><a href="home.php">Home</a></li>
          <li><a class="primary" href="sellpet.php">Sell a Pet</a></li>
          <li><a class="primary" href="rehome.php">Rehome a Pet</a></li>
        </ul>
      </nav>
    </header>

    <!-- SEARCH -->
    <form class="search" role="search" aria-label="Search birds">
      <input type="search" name="q" placeholder="Search by type, breed, or location — e.g. 'parrot manila'" aria-label="Search birds">
      <button type="submit">Search</button>
    </form>

    <!-- TOP CATEGORIES -->
    <div class="topcategories">
      <a href="dog.php">Dogs</a>
      <a href="cat.php">Cats</a>
      <a href="bird.php" class="active">Birds</a>
      <a href="rabbit.php">Rabbits</a>
      <a href="fish.php">Fish</a>
      <a href="reptiles.php">Reptiles</a>
    </div>

    <!-- HERO SECTION -->
    <section class="hero hero-bird" aria-labelledby="hero-head">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <h1 id="hero-head">Beautiful Birds Awaiting Their New Homes</h1>
        <p>From parrots to lovebirds — find your perfect feathered companion today.</p>
      </div>
    </section>

    <!-- LISTINGS -->
    <section id="listings" aria-labelledby="list-head">
      <h2 id="list-head" class="section-title">Bird Listings</h2>

      <div class="bird-buttons">
        <button id="showAdopt" class="filter-btn">Adoptable</button>
        <button id="showShop" class="filter-btn active">Shop</button>
      </div>

      <div class="grid" id="birdGrid">
        <?php
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $statusLower = strtolower((string)$row['status']);
            $type = (float)$row['price'] === 0.0 || strpos($statusLower, 'adopt') !== false ? "adoptable" : "shop";
            $img = !empty($row['image']) ? $row['image'] : 'uploads/default-pet.jpg';

            echo "
              <article class='card {$type}' aria-label='" . htmlspecialchars($row['name'], ENT_QUOTES) . "'>
                <img src='" . htmlspecialchars($img, ENT_QUOTES) . "' alt='" . htmlspecialchars($row['name'], ENT_QUOTES) . "'>
                <h3>" . htmlspecialchars($row['name'], ENT_QUOTES) . "</h3>
                <p>" . htmlspecialchars($row['age'], ENT_QUOTES) . " • " . htmlspecialchars($row['gender'], ENT_QUOTES) . " • " . htmlspecialchars($row['breed'], ENT_QUOTES) . "</p>
                <div class='meta'>
                  <span class='price'>" . (($row['price'] == 0) ? "Adoptable" : "₱" . number_format($row['price'], 2)) . "</span>
                  <a href='viewpet.php?id=" . urlencode($row['id']) . "'>View</a>
                </div>
              </article>
            ";
          }
        } else {
          echo "<p style='text-align:center;color:#666;'>No birds found in the database.</p>";
        }
        ?>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <div class="footer-container">
        <div class="brand-footer">
          <strong>Pawfect Match</strong>
          <div style="margin-top:6px; max-width:320px; color:#666; font-size:13px">
            A simple, humane marketplace for pets. Built with care for animals and people.
          </div>
        </div>
        <div class="contact">
          <div>Contact: hello@pawfectmatch.example</div>
          <div style="margin-top:8px;">© <span id="year"></span> Pawfect Match</div>
        </div>
      </div>
    </footer>
  </div>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();

    const adoptBtn = document.getElementById('showAdopt');
    const shopBtn = document.getElementById('showShop');

    function getCards() {
      return {
        adoptable: Array.from(document.querySelectorAll('.adoptable')),
        shop: Array.from(document.querySelectorAll('.shop'))
      };
    }

    function showShopOnly() {
      const cards = getCards();
      shopBtn.classList.add('active');
      adoptBtn.classList.remove('active');
      cards.shop.forEach(c => c.style.display = 'block');
      cards.adoptable.forEach(c => c.style.display = 'none');
    }

    function showAdoptOnly() {
      const cards = getCards();
      adoptBtn.classList.add('active');
      shopBtn.classList.remove('active');
      cards.adoptable.forEach(c => c.style.display = 'block');
      cards.shop.forEach(c => c.style.display = 'none');
    }

    adoptBtn.addEventListener('click', showAdoptOnly);
    shopBtn.addEventListener('click', showShopOnly);

    // Default view — show only shop
    document.addEventListener('DOMContentLoaded', showShopOnly);
  </script>
</body>
</html>

<?php $conn->close(); ?>
