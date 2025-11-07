<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About GasGo</title>
  <style>
    * {margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif;}
    body {background:#f9f9f9; color:#333;}

    /* Header */
    header {
      background:#00796b;
      color:white;
      padding:20px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      box-shadow:0 2px 6px rgba(0,0,0,0.1);
    }
    header h1 {font-size:24px;}
    nav a {
      color:white;
      text-decoration:none;
      margin-left:20px;
      font-weight:500;
      transition:0.3s;
    }
    nav a:hover {color:#ffd54f;}

    /* Banner */
    .banner {
      background:url('https://images.unsplash.com/photo-1618385938386-56d2f79b25fb?auto=format&fit=crop&w=1200&q=60') center/cover;
      color:white;
      text-align:center;
      padding:100px 20px;
      background-blend-mode: overlay;
      background-color:rgba(0, 0, 0, 0.55);
    }
    .banner h2 {font-size:42px; margin-bottom:15px;}
    .banner p {font-size:18px; max-width:700px; margin:auto; line-height:1.5;}

    /* About Section */
    .about {
      display:flex;
      flex-wrap:wrap;
      align-items:center;
      justify-content:center;
      gap:40px;
      padding:60px 40px;
      background:white;
    }
    .about-text {flex:1 1 400px;}
    .about-text h3 {color:#00796b; font-size:28px; margin-bottom:15px;}
    .about-text p {margin-bottom:15px; line-height:1.6; font-size:16px;}
    .about-img {flex:1 1 350px;}
    .about-img img {
      width:100%; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);
      transition:transform 0.3s ease;
    }
    .about-img img:hover {transform:scale(1.03);}

    /* Values Section */
    .values {
      background:#e0f2f1;
      padding:60px 40px;
      text-align:center;
    }
    .values h3 {color:#00796b; font-size:28px; margin-bottom:30px;}
    .value-grid {
      display:flex; flex-wrap:wrap; justify-content:center; gap:25px;
    }
    .card {
      background:white;
      border-radius:12px;
      padding:25px;
      width:260px;
      box-shadow:0 3px 8px rgba(0,0,0,0.1);
      transition:transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {transform:translateY(-5px); box-shadow:0 6px 15px rgba(0,0,0,0.15);}
    .card i {font-size:35px; color:#00796b; margin-bottom:10px;}
    .card h4 {margin-bottom:10px; color:#004d40;}
    .card p {font-size:15px; color:#555;}

    /* Footer */
    footer {
      background:#00796b;
      color:white;
      text-align:center;
      padding:20px;
      margin-top:40px;
    }

    @media(max-width:768px){
      .banner h2 {font-size:30px;}
      .about {flex-direction:column;}
      .about-text, .about-img {width:100%;}
    }
  </style>
  <script src="https://kit.fontawesome.com/a81368914c.js" crossorigin="anonymous"></script>
</head>
<body>

  <header>
    <h1>GasGo</h1>
    <nav>
      <a href="index">Home</a>
      <a href="about">About</a>
      <a href="contact">Contact</a>
    </nav>
  </header>

  <!-- Hero Banner -->
  <section class="banner">
    <h2>About GasGo</h2>
    <p>Empowering households with clean, safe, and fast cooking gas delivery across Uganda.</p>
  </section>

  <!-- About Section -->
  <section class="about">
    <div class="about-text">
      <h3>Our Story</h3>
      <p>Founded in 2020, <b>GasGo</b> was created to make gas refills, cylinder swaps, and accessories more accessible and reliable for Ugandans. We recognized the challenges in getting timely deliveries and set out to simplify that experience.</p>
      <p>Today, we serve thousands of households and businesses with fast delivery, transparent pricing, and an unwavering commitment to safety. Our mission is simple — to make clean energy easy and affordable for everyone.</p>
    </div>
    <div class="about-img">
      <img src="img/ee.jpg" alt="GasGo delivery">
    </div>
  </section>

  <!-- Values Section -->
  <section class="values">
    <h3>Our Core Values</h3>
    <div class="value-grid">
      <div class="card">
        <i class="fas fa-bolt"></i>
        <h4>Speed</h4>
        <p>Quick response and delivery times to meet your energy needs promptly.</p>
      </div>
      <div class="card">
        <i class="fas fa-shield-alt"></i>
        <h4>Safety</h4>
        <p>Strict compliance with safety standards to ensure customer peace of mind.</p>
      </div>
      <div class="card">
        <i class="fas fa-heart"></i>
        <h4>Customer Care</h4>
        <p>Friendly, helpful, and always ready to assist with your inquiries.</p>
      </div>
      <div class="card">
        <i class="fas fa-leaf"></i>
        <h4>Sustainability</h4>
        <p>Promoting clean energy solutions that protect our environment for generations.</p>
      </div>
    </div>
  </section>

  <footer>
    &copy; 2025 GasGo | Clean Energy for All
  </footer>

</body>
</html>
