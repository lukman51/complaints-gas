<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - GasGo</title>
  <style>
    body {font-family:'Poppins',sans-serif;background:#f2f2f2;margin:0;}
    header {background:#00796b;color:white;padding:20px 40px;display:flex;justify-content:space-between;}
    nav a {color:white;text-decoration:none;margin-left:20px;}
    table {width:90%;margin:40px auto;background:white;border-collapse:collapse;border-radius:8px;overflow:hidden;box-shadow:0 0 10px rgba(0,0,0,0.1);}
    th,td {padding:12px 15px;border-bottom:1px solid #ddd;text-align:left;}
    th {background:#00796b;color:white;}
    tr:hover {background:#e0f2f1;}
    footer {background:#00796b;color:white;text-align:center;padding:15px;margin-top:30px;}
  </style>
</head>
<body>
<header>
  <h1>GasGo Admin</h1>
  <nav>
    <a href="{{ route('index') }}">Home</a>
    <a href="{{ route('contact') }}">Contact</a>
  </nav>
</header>

<h2 style="text-align:center;margin-top:30px;color:#00796b;">Customer Inquiries</h2>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Type</th>
      <th>Message</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
  @foreach($homes as $home)
    <tr>
      <td>{{ $home->id }}</td>
      <td>{{ $home->name }}</td>
      <td>{{ $home->phone }}</td>
      <td>{{ $home->email }}</td>
      <td>{{ ucfirst($home->type) }}</td>
      <td>{{ $home->message }}</td>
      <td>{{ $home->status }}</td>
      <td>
        <a href="{{ route('admin.edit', $home->id) }}" style="color:green; text-decoration:none;">Edit</a> |
        <a href="{{ route('admin.delete', $home->id) }}" style="color:red; text-decoration:none;"
           onclick="return confirm('Are you sure you want to delete this inquiry?');">Delete</a>
      </td>
    </tr>
  @endforeach
</tbody>

</table>

<footer>&copy; 2025 GasGo Admin Dashboard</footer>
</body>
</html>
