<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Inquiry - GasGo</title>
  <style>
    body {font-family:'Poppins',sans-serif;background:#f2f2f2;margin:0;}
    header {background:#00796b;color:white;padding:20px 40px;display:flex;justify-content:space-between;}
    nav a {color:white;text-decoration:none;margin-left:20px;}
    form {background:white;max-width:700px;margin:50px auto;padding:30px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
    label {display:block;margin:15px 0 5px;font-weight:500;}
    input, select, textarea {width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;}
    button {margin-top:20px;padding:12px 20px;background:#00796b;border:none;color:white;border-radius:30px;cursor:pointer;}
    button:hover {background:#004d40;}
  </style>
</head>
<body>
<header>
  <h1>GasGo Admin</h1>
  <nav>
    <a href="{{ route('admin') }}">Back to Admin</a>
  </nav>
</header>

<form action="{{ route('admin.update', $home->id) }}" method="POST">
  @csrf

  <label>Name</label>
  <input type="text" name="name" value="{{ $home->name }}" required>

  <label>Phone</label>
  <input type="text" name="phone" value="{{ $home->phone }}" required>

  <label>Email</label>
  <input type="email" name="email" value="{{ $home->email }}">

  <label>Location</label>
  <input type="text" name="location" value="{{ $home->location }}">

  <label>Type</label>
  <select name="type" required>
    <option value="refill" {{ $home->type == 'refill' ? 'selected' : '' }}>Refill</option>
    <option value="delivery" {{ $home->type == 'delivery' ? 'selected' : '' }}>Delivery</option>
    <option value="complaint" {{ $home->type == 'complaint' ? 'selected' : '' }}>Complaint</option>
    <option value="suggestion" {{ $home->type == 'suggestion' ? 'selected' : '' }}>Suggestion</option>
  </select>

  <label>Message</label>
  <textarea name="message" rows="5">{{ $home->message }}</textarea>

  <label>Status</label>
  <select name="status">
    <option value="New" {{ $home->status == 'New' ? 'selected' : '' }}>New</option>
    <option value="In Progress" {{ $home->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
    <option value="Resolved" {{ $home->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
  </select>

  <button type="submit">Update Inquiry</button>
</form>
</body>
</html>
