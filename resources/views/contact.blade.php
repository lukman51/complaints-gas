<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact GasGo</title>
  <style>
    body {font-family:'Poppins', sans-serif; background:#f2f2f2; margin:0;}
    header {background:#00796b; color:white; padding:20px 40px; display:flex; justify-content:space-between;}
    nav a {color:white; text-decoration:none; margin-left:20px;}
    form {background:white; max-width:700px; margin:50px auto; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
    h2 {text-align:center; color:#00796b;}
    label {display:block; margin:15px 0 5px; font-weight:500;}
    input, select, textarea {width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;}
    button {margin-top:20px; padding:12px 20px; background:#00796b; border:none; color:white; border-radius:30px; cursor:pointer;}
    button:hover {background:#004d40;}
    footer {background:#00796b; color:white; text-align:center; padding:15px; margin-top:30px;}
  </style>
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

  <form action="{{ route('store') }}" method="POST">
  @csrf

  <label for="name">Full Name</label>
  <input type="text" id="name" name="name" required>

  <label for="phone">Phone Number</label>
  <input type="text" id="phone" name="phone" required>

  <label for="email">Email (optional)</label>
  <input type="email" id="email" name="email">

  <label for="location">Location/Area</label>
  <input type="text" id="location" name="location">

  <label for="type">Inquiry Type</label>
  <select id="type" name="type" required>
    <option value="">--Select--</option>
    <option value="refill">Refill</option>
    <option value="delivery">Delivery</option>
    <option value="complaint">Complaint</option>
    <option value="suggestion">Suggestion</option>
  </select>

  <label for="message">Message</label>
  <textarea id="message" name="message" rows="5" required></textarea>

  <button type="submit">Submit Inquiry</button>

  @if(session('success'))
    <p style="color:green; margin-top:10px;">{{ session('success') }}</p>
  @endif
</form>


  <footer>
    &copy; 2025 GasGo | Contact us anytime at info@gasgo.com
  </footer>
</body>
</html>
