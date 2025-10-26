<?php
include 'db_connection.php';

// Fetch 6 newest pets
$sql = "SELECT * FROM pets ORDER BY date_posted DESC LIMIT 6";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PetMatch — Buy, Sell & Rehome Pets</title>
  <meta name="description" content="PetMatch — a friendly marketplace to buy, sell, and rehome pets (dogs, cats, birds, hamsters)." />
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <!-- HEADER -->
    <header>
      <a href="home.php" class="brand" aria-label="PetMatch homepage">
        <div class="logo" aria-hidden>PM</div>
        <div>
          <strong>PetMatch</strong><br>
          <span style="font-size:12px;color:#666">Buy • Sell • Rehome</span>
        </div>
      </a>
      <nav aria-label="Main navigation">
        <ul>
          <li><a href="#listings">Pets</a></li>
          <li><a class="primary" href="sellpet.php">Sell a pet</a></li>
          <li><a class="primary" href="rehome.php">Rehome a pet</a></li>
        </ul>
      </nav>
    </header>

    <!-- SEARCH -->
    <form class="search" role="search" aria-label="Search pets">
      <input type="search" name="q" placeholder="Search by type, breed, or location — e.g. 'golden retriever manila'" aria-label="Search pets by type, breed or location">
      <button type="submit">Search</button>
    </form>

    <!-- TOP CATEGORIES -->
    <div class="topcategories">
      <a href="dog.php">Dogs</a>
      <a href="cat.php">Cats</a>
      <a href="bird.php">Birds</a>
      <a href="rabbit.php">Rabbits</a>
      <a href="fish.php">Fish</a>
      <a href="reptiles.php">Reptiles</a>
    </div>

    <!-- HERO -->
    <section class="hero" aria-labelledby="hero-head">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <h1 id="hero-head">Find your new furry (or feathery) friend today</h1>
        <p>Browse pets near you, connect safely with sellers & rescues, and discover your perfect companion.</p>
      </div>
    </section>

    <!-- NEW ARRIVALS -->
    <section id="listings" aria-labelledby="list-head">
      <h2 class="section-title" id="list-head">New Arrivals</h2>
      <div class="grid">
        <?php
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $img = !empty($row['image']) ? $row['image'] : 'uploads/default-pet.jpg';
            $priceText = ($row['price'] == 0 || strtolower($row['status']) === 'adoptable')
              ? 'Adoptable'
              : '₱' . number_format($row['price'], 2);
            
            echo "
            <article class='card' aria-label='" . htmlspecialchars($row['name'], ENT_QUOTES) . "'>
              <img src='" . htmlspecialchars($img, ENT_QUOTES) . "' alt='" . htmlspecialchars($row['name'], ENT_QUOTES) . "'>
              <h3>" . htmlspecialchars($row['name'], ENT_QUOTES) . "</h3>
              <p>" . htmlspecialchars($row['age'], ENT_QUOTES) . " • " . htmlspecialchars($row['gender'], ENT_QUOTES) . " • " . htmlspecialchars($row['breed'], ENT_QUOTES) . "</p>
              <div class='meta'>
                <span class='price'>" . htmlspecialchars($priceText, ENT_QUOTES) . "</span>
                <a href='viewpet.php?id=" . urlencode($row['id']) . "'>View</a>
              </div>
            </article>
            ";
          }
        } else {
          echo "<p style='text-align:center;color:#666;'>No pets added yet.</p>";
        }
        ?>
      </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how-it-works">
      <h2 class="section-title">How it works</h2>
      <ol>
        <li>Search or create a listing with clear photos and vet records.</li>
        <li>Message the seller, arrange a safe meet or ask for a video call.</li>
        <li>Complete the sale or adoption and share feedback.</li>
      </ol>
    </section>

    <!-- FOOTER -->
    <footer>
      <div class="footer-container">
        <div class="brand-footer">
          <strong>PetMatch</strong>
          <div style="margin-top:6px; max-width:320px; color:#666; font-size:13px">
            A simple, humane marketplace for pets. Built with care for animals and people.
          </div>
        </div>
        <div class="contact">
          <div>Contact: PetMatchhub.com</div>
          <div style="margin-top:8px;">© <span id="year"></span> PetMatch</div>
        </div>
      </div>
    </footer>
  </div>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>

<?php $conn->close(); ?>
