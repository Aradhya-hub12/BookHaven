<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Haven</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  
</head>

<body>


  <!-- Top promo bar -->
  <div class="promo-bar">
    <a></a><button class="promo-arrow">&#10094;</button></a>
    <p class="promo-text">
      <strong>FREE SHIPPING</strong> on orders above ₹499
      <span class="divider">|</span>
      <strong>10% OFF</strong> on your first order <span class="heart">♥</span>
      <a><button class="promo-arrow">&#10095;</button></a>
  </div>

  <!-- Header: logo, search, account, cart -->
  <header class="main-header">
    <div class="logo-block">
      <div class="logo-icon"><img src="logofinal.png" style="height: 130px;width: 150px;"></div>
      <div class="logo-text">
        <h1>Book Haven</h1>
        <span class="tagline">Read More, Live More ✨</span>
      </div>
    </div>
<div class="search-container">

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search for books and more">
        <button class="search-btn">🔍</button>
    </div>

    <div class="suggestions" id="suggestions"></div>

</div>

    <div class="header-actions">
      <div class="action-item">
        <a href="login.php" class="sub-link"><span class="icon">&#128100;</span></a>
        <div class="action-text">
          <a><span class="label">My Account</span></a>
          <a href="login.php" class="sub-link">Sign In / Register</a>
        </div>
        

      </div>

      <div class="action-item">
        <span class="icon cart-icon">
          &#128092;
          <span class="badge">0</span>
        </span>
        <div class="action-text">
          <a><span class="label">My Cart</span></a>
          <span class="sub-link price">₹0.00</span>
        </div>
      </div>
    </div>
  </header>

  <!-- Navigation bar -->
  <nav class="main-nav">
    <ul class="nav-list">

      <a style="color: #763d3d;;" href="#">BestSellers</a>
      <ul class="submenu">
        <li><a href="#">Top 100</a></li>
        <li><a href="#">Award Winners</a></li>
        <li><a href="#">Fiction Bestsellers</a></li>
        <li><a href="#">Non-Fiction Bestsellers</a></li>
        <li><a href="#">Editor's Picks</a></li>
      </ul>
      </li>


      <li class="dropdown">
        <a href="#">Books</a>
        <ul class="submenu">
          <li><a href="#">Fiction</a></li>
          <li><a href="#">Non-Fiction</a></li>
          <li><a href="#">Academic</a></li>
          <li><a href="#">Comics</a></li>
          <li><a href="#">Biographies</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#">Kids & Teens</a>
        <ul class="submenu">
          <li><a href="#">Story Books</a></li>
          <li><a href="#">Picture Books</a></li>
          <li><a href="#">Activity Books</a></li>
          <li><a href="#">Young Adult</a></li>
          <li><a href="#">Comics</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#">What To Read</a>
        <ul class="submenu">
          <li><a href="#">Staff Picks</a></li>
          <li><a href="#">Trending</a></li>
          <li><a href="#">BookTok</a></li>
          <li><a href="#">Award Winners</a></li>
          <li><a href="#">Recommendations</a></li>
        </ul>
      </li>


      <li class="dropdown">
        <a href="#">New</a>
        <ul class="submenu">
          <li><a href="#">New Releases</a></li>
          <li><a href="#">This Week</a></li>
          <li><a href="#">This Month</a></li>
          <li><a href="#">Pre-orders</a></li>
          <li><a href="#">Trending</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#">Coming Soon</a>
        <ul class="submenu">
          <li><a href="#">Pre-order</a></li>
          <li><a href="#">Next Month</a></li>
          <li><a href="#">Authors</a></li>
          <li><a href="#">Upcoming Series</a></li>
          <li><a href="#">Special Editions</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#">E-books</a>
        <ul class="submenu">
          <li><a href="#">Kindle</a></li>
          <li><a href="#">PDF</a></li>
          <li><a href="#">Academic</a></li>
          <li><a href="#">Free E-books</a></li>
          <li><a href="#">Subscriptions</a></li>
        </ul>
      </li>


      <li class="dropdown">
        <a href="#">Toys, Games & Gifts</a>
        <ul class="submenu">
          <li><a href="#">Board Games</a></li>
          <li><a href="#">Puzzles</a></li>
          <li><a href="#">Soft Toys</a></li>
          <li><a href="#">Bookmarks</a></li>
          <li><a href="#">Gift Cards</a></li>
        </ul>
      </li>



      <li class="dropdown">
        <a href="#">Music & Movies</a>
        <ul class="submenu">
          <li><a href="#">Vinyl</a></li>
          <li><a href="#">CDs</a></li>
          <li><a href="#">Movies</a></li>
          <li><a href="#">Soundtracks</a></li>
          <li><a href="#">Documentaries</a></li>
        </ul>
      </li>

    </ul>

    </ul>

    <div class="nav-extra">
      <div class="nav-extra-item">
        <a href="gifts.html"><span class="icon">&#127873;</span></a>
        <a href="gifts.html"><span>Gift Cards</span></a>
      </div>
      <div class="nav-extra-item">
        <span class="icon wishlist-icon">
          &#9825;
          <span class="badge">0</span>
        </span>
        <span>Wishlist</span>
      </div>
    </div>
  </nav>
  <img src="ome.png">
  <img style="height:420px; width: 100%;" src="main block.png">

<section class="book-section">
 <div class="heading">
   <h2>New Arrivals</h2>
    <a href="#">See All</a>
</div>
<div class="book-container">

    <div class="book-card">
        <a href="books-details.html?id=1">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780062315007_p0.jpg?v=1765241683&width=422&height=639&crop=center" alt="book">
        </a>

        <h3>The Alchemist</h3>

        <p class="author">Paulo Coelho</p>

        <p class="format">Paperback</p>

        <p class="price">$18.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=2">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780735211292_p0.jpg?v=1765181695&width=422&height=637&crop=center" alt="Book">
        </a>

        <h3>Atomic Habits</h3>

        <p class="author">James Clear</p>

        <p class="format">Hardcover</p>

        <p class="price">$22.50</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=3">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781546154419_p0.jpg?v=1768970101&width=422&height=612&crop=center" alt="Book">
        </a>

        <h3>Harry Potter</h3>

        <p class="author">J. K. Rowling</p>

        <p class="format">Paperback</p>

        <p class="price">$24.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=4">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781454961819_p0.jpg?v=1768964561&width=422&height=633&crop=center" alt="Book">
        </a>

        <h3>The Great Gatsby</h3>

        <p class="author">F. Scott Fitzgerald</p>

        <p class="format">Hardcover</p>

        <p class="price">$19.99</p>

        <p class="rating">★★★★☆</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=5">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781454947547_p0.jpg?v=1768962282&width=500&height=765&crop=center" alt="Book">
        </a>

        <h3>Pride & Prejudice</h3>

        <p class="author">Jane Austen</p>

        <p class="format">Paperback</p>

        <p class="price">$15.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=6">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780375842207_p0.jpg?v=1771646042&width=422&height=652&crop=center" alt="Book">
        </a>

        <h3>The Book Thief</h3>

        <p class="author">Markus Zusak</p>

        <p class="format">Hardcover</p>

        <p class="price">$20.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=7">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781585424337_p0.jpg?v=1765762782&width=422&height=602&crop=center" alt="Book">
        </a>

        <h3>Think and Grow Rich</h3>

        <p class="author">Napoleon Hill</p>

        <p class="format">Paperback</p>

        <p class="price">$16.99</p>

        <p class="rating">★★★★☆</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=8">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780143130727_p0.jpg?v=1765267332&width=422&height=597&crop=center" alt="Book">
        </a>

        <h3>Ikigai</h3>

        <p class="author">Héctor García</p>

        <p class="format">Paperback</p>

        <p class="price">$17.99</p>

        <p class="rating">★★★★★</p>

    </div>

</div>

</section>
<section class="book-section">
 <div class="heading">
   <h2>Best Seller</h2>
    <a href="#">See All</a>
</div>
<div class="book-container">

    <div class="book-card">

        <a href="books-details.html?id=9">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781954118812_p0.jpg?v=1779235212&width=250&height=377&crop=center" alt="Book">
        </a>

        <h3>night wavet</h3>

        <p class="author">Paulo Coelho</p>

        <p class="format">Paperback</p>

        <p class="price">$18.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=10">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668236512_p0.jpg?v=1776257763&width=250&height=380&crop=centerpg" alt="Book">
        </a>

        <h3>Atomic Habits</h3>

        <p class="author">James Clear</p>

        <p class="format">Hardcover</p>

        <p class="price">$22.50</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=11">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780593804216_p0.jpg?v=1775530100&width=250&height=370&crop=center" alt="Book">
        </a>

        <h3>Harry Potter</h3>

        <p class="author">J. K. Rowling</p>

        <p class="format">Paperback</p>

        <p class="price">$24.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=12">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781682818084_p0.jpg?v=1784130778&width=250&height=375&crop=center" alt="Book">
        </a>

        <h3>The Great Gatsby</h3>

        <p class="author">F. Scott Fitzgerald</p>

        <p class="format">Hardcover</p>

        <p class="price">$19.99</p>

        <p class="rating">★★★★☆</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=13">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781454947547_p0.jpg?v=1768962282&width=500&height=765&crop=center" alt="Book">
        </a>

        <h3>Pride & Prejudice</h3>

        <p class="author">Jane Austen</p>

        <p class="format">Paperback</p>

        <p class="price">$15.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=14">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781324096733_p0.jpg?v=1778261100&width=250&height=375&crop=center" alt="Book">
        </a>

        <h3>The Book Thief</h3>

        <p class="author">Markus Zusak</p>

        <p class="format">Hardcover</p>

        <p class="price">$20.99</p>

        <p class="rating">★★★★★</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=15">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668216361_p0.jpg?v=1776047813&width=250&height=386&crop=center" alt="Book">
        </a>

        <h3>Think and Grow Rich</h3>

        <p class="author">Napoleon Hill</p>

        <p class="format">Paperback</p>

        <p class="price">$16.99</p>

        <p class="rating">★★★★☆</p>

    </div>

    <div class="book-card">

        <a href="books-details.html?id=16">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780063511637_p0.jpg?v=1774471825&width=250&height=380&crop=center" alt="Book">
        </a>

        <h3>Ikigai</h3>

        <p class="author">Héctor García</p>

        <p class="format">Paperback</p>

        <p class="price">$17.99</p>

        <p class="rating">★★★★★</p>

    </div>

</div>

</section>
<section class="book-section">
<div class="heading">
    <h2>Top-Notch</h2>
    <a href="#">See All</a>
</div>

<div class="book-container">

    <div class="book-card">
        <a href="books-details.html?id=17">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781982112837_p0.jpg?v=1784017308&width=250&height=389&crop=center" alt="Atomic Habits">
        </a>
        <h3>Atomic Habits</h3>
        <p class="author">James Clear</p>
        <p class="format">Hardcover</p>
        <p class="price">$22.99</p>
        <p class="rating">★★★★★</p>
    </div>

    <div class="book-card">
        <a href="books-details.html?id=18">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668075098_p0.jpg?v=1784044780&width=250&height=381&crop=center" alt="Rich Dad Poor Dad">
        </a>
        <h3>Rich Dad Poor Dad</h3>
        <p class="author">Robert Kiyosaki</p>
        <p class="format">Paperback</p>
        <p class="price">$18.99</p>
        <p class="rating">★★★★★</p>
    </div>

    <div class="book-card">
        <a href="books-details.html?id=19">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781250382597_p0.jpg?v=1765210588&width=250&height=360&crop=center" alt="The Psychology of Money">
        </a>
        <h3>The Psychology of Money</h3>
        <p class="author">Morgan Housel</p>
        <p class="format">Paperback</p>
        <p class="price">$19.99</p>
        <p class="rating">★★★★★</p>
    </div>

    <div class="book-card">
        <a href="books-details.html?id=20">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780593230862_p0.jpg?v=1771478723&width=250&height=375&crop=center" alt="Ikigai">
        </a>
        <h3>Ikigai</h3>
        <p class="author">Héctor García</p>
        <p class="format">Paperback</p>
        <p class="price">$17.99</p>
        <p class="rating">★★★★★</p>
    </div>

    <div class="book-card">
        <a href="books-details.html?id=21">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668216361_p0.jpg?v=1776047813&width=250&height=386&crop=center" alt="Think and Grow Rich">
        </a>
        <h3>Think and Grow Rich</h3>
        <p class="author">Napoleon Hill</p>
        <p class="format">Paperback</p>
        <p class="price">$16.99</p>
        <p class="rating">★★★★☆</p>
    </div>

    <div class="book-card">
        <a href="books-details.html?id=22">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9798897101481_p0.jpg?v=1765278842&width=250&height=380&crop=center" alt="The Mountain Is You">
        </a>
        <h3>The Mountain Is You</h3>
        <p class="author">Brianna Wiest</p>
        <p class="format">Paperback</p>
        <p class="price">$20.99</p>
        <p class="rating">★★★★★</p>
    </div>

    <div class="book-card">
        <a href="books-details.html?id=23">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781324006848_p0.jpg?v=1765225478&width=250&height=363&crop=center" alt="The 5 AM Club">
        </a>
        <h3>The 5 AM Club</h3>
        <p class="author">Robin Sharma</p>
        <p class="format">Hardcover</p>
        <p class="price">$21.99</p>
        <p class="rating">★★★★☆</p>
    </div>

    <div class="book-card">
        <a href="books-details.html?id=24">
            <img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781577314806_p0.jpg?v=1779995837&width=422&height=653&crop=center" alt="The Power of Now">
        </a>
        <h3>The Power of Now</h3>
        <p class="author">Eckhart Tolle</p>
        <p class="format">Paperback</p>
        <p class="price">$18.99</p>
        <p class="rating">★★★★★</p>
    </div>

</div>
</section>
<section class="book-section">

<div class="heading">
<h2>Children's Books</h2>
<a href="#">See All</a>
</div>

<div class="book-container">

<div class="book-card">
<a href="books-details.html?id=25">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781546154419_p0.jpg?v=1768970101&width=422&height=612&crop=center" alt="">
</a>
<h3>Harry Potter</h3>
<p class="author">J. K. Rowling</p>
<p class="format">Hardcover</p>
<p class="price">$24.99</p>
<p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=26">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780142410370_p0.jpg?v=1765267408&width=422&height=646&crop=center" alt="">
</a>
<h3>Matilda</h3>
<p class="author">Roald Dahl</p>
<p class="format">Paperback</p>
<p class="price">$16.99</p>
<p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=27">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780142410318_p0.jpg?v=1768990590&width=422&height=646&crop=center" alt="">
</a>
<h3>Charlie and the Chocolate Factory</h3>
<p class="author">Roald Dahl</p>
<p class="format">Paperback</p>
<p class="price">$17.99</p>
<p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=28">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781419782695_p0.jpg?v=1768994073&width=422&height=622&crop=center" alt="">
</a>
<h3>Diary of a Wimpy Kid</h3>
<p class="author">Jeff Kinney</p>
<p class="format">Paperback</p>
<p class="price">$15.99</p>
<p class="rating">★★★★☆</p>
</div>

<div class="book-card">
<a href="books-details.html?id=29">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780803730472_p0.jpg?v=1765269203&width=422&height=528&crop=center" alt="">
</a>
<h3>The Gruffalo</h3>
<p class="author">Julia Donaldson</p>
<p class="format">Paperback</p>
<p class="price">$13.99</p>
<p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=30">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780064400558_p0.jpg?v=1768989587&width=422&height=622&crop=center" alt="">
</a>
<h3>Charlotte's Web</h3>
<p class="author">E. B. White</p>
<p class="format">Paperback</p>
<p class="price">$14.99</p>
<p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=31">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781250363077_p0.jpg?v=1772659177&width=422&height=652&crop=center" alt="">
</a>
<h3>The Cat in the Hat</h3>
<p class="author">Dr. Seuss</p>
<p class="format">Paperback</p>
<p class="price">$12.99</p>
<p class="rating">★★★★☆</p>
</div>

<div class="book-card">
<a href="books-details.html?id=32">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9798217141746_p0.jpg?v=1768971379&width=422&height=420&crop=center" alt="">
</a>
<h3>The Very Hungry Caterpillar</h3>
<p class="author">Eric Carle</p>
<p class="format">Paperback</p>
<p class="price">$11.99</p>
<p class="rating">★★★★★</p>
</div>

</div>
</section>
<section class="book-section">

<div class="heading">
<h2>Biography</h2>
<a href="#">See All</a>
</div>

<div class="book-container">

<div class="book-card">
<a href="books-details.html?id=33">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9798225008284_p0.jpg?v=1765274081&width=422&height=422&crop=center">
</a>
<h3>Wings of Fire</h3><p class="author">A. P. J. Abdul Kalam</p><p class="format">Paperback</p><p class="price">$16.99</p><p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=34">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781982176860_p0.jpg?v=1782521826&width=422&height=638&crop=center">
</a>
<h3>Steve Jobs</h3><p class="author">Walter Isaacson</p><p class="format">Hardcover</p><p class="price">$24.99</p><p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=35">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781524763145_p0.jpg?v=1765233581&width=422&height=640&crop=center">
</a>
<h3>Becoming</h3><p class="author">Michelle Obama</p><p class="format">Hardcover</p><p class="price">$22.99</p><p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=36">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781982181284_p0.jpg?v=1768979691&width=422&height=645&crop=center">
</a>
<h3>Elon Musk</h3><p class="author">Walter Isaacson</p><p class="format">Hardcover</p><p class="price">$25.99</p><p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=37">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781501135927_p0.jpg?v=1765112783&width=422&height=633&crop=center">
</a>
<h3>Shoe Dog</h3><p class="author">Phil Knight</p><p class="format">Paperback</p><p class="price">$19.99</p><p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=38">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780316548182_p0.jpg?v=1772212520&width=422&height=643&crop=center">
</a>
<h3>Long Walk to Freedom</h3><p class="author">Nelson Mandela</p><p class="format">Paperback</p><p class="price">$18.99</p><p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=39">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780385480338_p0.jpg?v=1764980099&width=422&height=652&crop=center">
</a>
<h3>The Diary of a Young Girl</h3><p class="author">Anne Frank</p><p class="format">Paperback</p><p class="price">$17.99</p><p class="rating">★★★★★</p>
</div>

<div class="book-card">
<a href="books-details.html?id=40">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780743264747_p0.jpg?v=1768984324&width=422&height=636&crop=center">
</a>
<h3>Einstein</h3><p class="author">Walter Isaacson</p><p class="format">Hardcover</p><p class="price">$23.99</p><p class="rating">★★★★☆</p>
</div>

</div>

</section>
<section class="book-section">

<div class="heading">
<h2>entertainment</h2>
<a href="#">See All</a>
</div>

<div class="book-container">

<div class="book-card">
<a href="books-details.html?id=41">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781454947547_p0.jpg?v=1768962282&width=500&height=765&crop=center">
</a>
<h3>Pride & Prejudice</h3><p class="author">Jane Austen</p><p class="format">Paperback</p><p class="price">$15.99</p><p class="rating">★★★★★</p></div>

<div class="book-card">
<a href="books-details.html?id=42">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781501110368_p0.jpg?v=1765112193&width=422&height=655&crop=center">
</a>
<h3>It Ends With Us</h3><p class="author">Colleen Hoover</p><p class="format">Paperback</p><p class="price">$18.99</p><p class="rating">★★★★★</p></div>

<div class="book-card">
<a href="books-details.html?id=43">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780446676090_p0.jpg?v=1769533339&width=422&height=643&crop=center">
</a>
<h3>The Notebook</h3><p class="author">Nicholas Sparks</p><p class="format">Hardcover</p><p class="price">$21.99</p><p class="rating">★★★★★</p></div>

<div class="book-card">
<a href="books-details.html?id=44">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780143124542_p0.jpg?v=1765268719&width=422&height=648&crop=center">
</a>
<h3>Me Before You</h3><p class="author">Jojo Moyes</p><p class="format">Paperback</p><p class="price">$19.99</p><p class="rating">★★★★☆</p></div>

<div class="book-card">
<a href="books-details.html?id=45">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781665961288_p0.jpg?v=1765053573&width=422&height=641&crop=center">
</a>
<h3>Love Story</h3><p class="author">Erich Segal</p><p class="format">Paperback</p><p class="price">$16.99</p><p class="rating">★★★★★</p></div>

<div class="book-card">
<a href="books-details.html?id=46">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780593441190_p0.jpg?v=1765118144&width=422&height=633&crop=center">
</a>
<h3>Beach Read</h3><p class="author">Emily Henry</p><p class="format">Paperback</p><p class="price">$18.99</p><p class="rating">★★★★★</p></div>

<div class="book-card">
<a href="books-details.html?id=47">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780142424179_p0.jpg?v=1765267431&width=422&height=634&crop=center">
</a>
<h3>The Fault in Our Stars</h3><p class="author">John Green</p><p class="format">Paperback</p><p class="price">$17.99</p><p class="rating">★★★★★</p></div>

<div class="book-card">
<a href="books-details.html?id=48">
<img src="https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781250356406_p0.jpg?v=1768984072&width=422&height=714&crop=center">
</a>
<h3>Eleanor & Park</h3><p class="author">Rainbow Rowell</p><p class="format">Paperback</p><p class="price">$18.99</p><p class="rating">★★★★☆</p></div>

</div>
</section>
<div class="about-heading">

    <h1 class="main-title">Get to know more about Book Haven</h1>

    <div class="title-line"></div>

    <h2 class="sub-title">India's Favourite Bookstore</h2>

    <a href="#" class="read-more-btn">Read More</a>

</div>


<br>
<br style="color: black;">
<footer>
  <div class="top-footer">
    <div class="column">
      <h3 style="color: #7A3E48;">Help</h3>

<a href="#">Help Center</a>

<a href="#">Shipping & Returns</a>

<a href="#">Gift Cards</a>

<a href="#">Store Pickup</a>

<a href="#">Product Recalls</a>
    </div>
    <div class="column">
      <h3>Our services</h3>

<a href="#">publisher and author</a>

<a href="#">mastercards</a>

<a href="#">affiliate program</a>
</div>
    <div class="column">
      <h3>About</h3>

<a href="#">About book haven</a>

<a href="#">book haven inc.</a>

<a href="#">book haven mobile apps</a>

<a href="#">careers at book haven</a>
</div>
    <div class="column">
      <h3>Stay in the Know</h3>
      <input type="email" placeholder="Enter your email">
      <button>Sign Up</button>
  </div>
   <h2 class="follow-title">Follow Us on:</h2>

<div class="social">

<a href="#"><img src="https://cdn.sanity.io/images/uecy4ntd/production/f2a45f46d97619031e1ffa43ec1edd6c679888f5-32x33.svg"></a>

<a href="#"><img src="https://cdn.sanity.io/images/uecy4ntd/production/cf5518b6112d5524c7f4b7a3396f315d9f987765-32x33.svg"></a>

<a href="#"><img src="https://cdn.sanity.io/images/uecy4ntd/production/2379b872005920af37141dbb95cc7b4160c655e1-32x33.svg"></a>

</div>
  </div>
  <div class="footer-bottom">

<p>
Copyright © 2026 Book Haven
</p>

</div>
</footer>
<script src="books.js"></script>
<script src="script.js"></script>


</body>

</html>