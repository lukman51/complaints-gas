<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GasGo | Home</title>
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

    /* Hero Section */
    .hero {
      background:url('img/ee.jpg') center/cover;
      color:white;
      text-align:center;
      padding:130px 20px;
      background-blend-mode:overlay;
      background-color:rgba(0,0,0,0.55);
      animation: fadeIn 1s ease-out;
    }
    .hero h2 {
      font-size:46px;
      margin-bottom:15px;
      text-shadow:0 2px 4px rgba(0,0,0,0.4);
    }
    .hero p {
      font-size:18px;
      margin-bottom:30px;
      max-width:700px;
      margin:auto;
      line-height:1.5;
    }
    .hero a {
      background:#ffd54f;
      color:#004d40;
      padding:12px 30px;
      border-radius:30px;
      text-decoration:none;
      font-weight:600;
      transition:0.3s;
    }
    .hero a:hover {
      background:white;
      color:#00796b;
    }

    @keyframes fadeIn {
      from {opacity:0; transform:translateY(20px);}
      to {opacity:1; transform:translateY(0);}
    }

    /* Services Section */
    .services {
      padding:60px 40px;
      text-align:center;
      background:white;
    }
    .services h3 {
      color:#00796b;
      font-size:30px;
      margin-bottom:40px;
    }
    .cards {
      display:flex;
      flex-wrap:wrap;
      justify-content:center;
      gap:25px;
    }
    .card {
      background:#e0f2f1;
      border-radius:12px;
      width:280px;
      padding:25px;
      box-shadow:0 4px 8px rgba(0,0,0,0.1);
      transition:transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform:translateY(-8px);
      box-shadow:0 6px 15px rgba(0,0,0,0.15);
    }
    .card i {
      font-size:40px;
      color:#00796b;
      margin-bottom:10px;
    }
    .card h4 {
      margin-bottom:10px;
      color:#004d40;
    }
    .card p {
      color:#444;
      font-size:15px;
      line-height:1.6;
    }

    /* Why Choose Section */
    .why {
      background:#00796b;
      color:white;
      padding:70px 40px;
      text-align:center;
    }
    .why h3 {
      font-size:30px;
      margin-bottom:25px;
    }
    .why p {
      font-size:17px;
      max-width:700px;
      margin:auto;
      line-height:1.6;
    }

    /* CTA Section */
    .cta {
      text-align:center;
      background:#e0f2f1;
      padding:60px 20px;
    }
    .cta h3 {
      color:#00796b;
      font-size:26px;
      margin-bottom:15px;
    }
    .cta a {
      background:#00796b;
      color:white;
      text-decoration:none;
      padding:12px 28px;
      border-radius:30px;
      font-weight:600;
      transition:0.3s;
    }
    .cta a:hover {
      background:#004d40;
    }

    /* Footer */
    footer {
      background:#00796b;
      color:white;
      text-align:center;
      padding:20px;
      margin-top:40px;
    }

    @media(max-width:768px){
      .hero h2 {font-size:34px;}
      .cards {flex-direction:column; align-items:center;}
    }
  </style>
  <script src="https://kit.fontawesome.com/a81368914c.js" crossorigin="anonymous"></script>
</head>
<body>

  <!-- Header -->
  <header>
    <h1>GasGo</h1>
    <nav>
      <a href="index">Home</a>
      <a href="about">About</a>
      <a href="contact">Contact</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <h2>Fast Gas Delivery. Safer Kitchens.</h2>
    <p>Reliable gas refills, accessories, and safe deliveries to every Ugandan home — anytime, anywhere.</p>
    <a href="contact">Send Inquiry</a>
  </section>

  <!-- Services -->
  <section class="services">
    <h3>Our Services</h3>
    <div class="cards">
      <div class="card">
        <i class="fas fa-fire"></i>
        <h4>Gas Refills</h4>
        <p>Refill your gas cylinders quickly and safely from the comfort of your home.</p>
      </div>
      <div class="card">
        <i class="fas fa-truck"></i>
        <h4>Home Delivery</h4>
        <p>Enjoy doorstep delivery with our fast and trusted GasGo fleet, covering major areas in Uganda.</p>
      </div>
      <div class="card">
        <i class="fas fa-tools"></i>
        <h4>Accessories</h4>
        <p>Find top-quality gas accessories — regulators, burners, hoses — all in one place.</p>
      </div>
    </div>
  </section>

  <!-- Why Choose -->
  <section class="why">
    <h3>Why Choose GasGo?</h3>
    <p>We’re more than just a gas company — we’re your energy partner.  
       Our team ensures every refill and delivery is safe, affordable, and on time.  
       Join thousands of satisfied customers switching to a cleaner, safer way to cook.</p>
  </section>

  <!-- CTA -->
  <section class="cta">
    <h3>Need a Refill or Have a Question?</h3>
    <a href="contact">Contact Us Today</a>
  </section>

  <!-- Footer -->
  <footer>
    &copy; 2025 GasGo | Clean Energy, Delivered Safely
  </footer>

</body>
</html>
