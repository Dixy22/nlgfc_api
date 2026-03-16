<!DOCTYPE html>
<html>
<head>

<title>Newsletter Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
font-family:'Poppins',sans-serif;
background:#f4f6f9;
}

/* Center container */
.newsletter-container{
max-width:900px;
margin:auto;
margin-top:60px;
}

/* Card */
.card{
background:white;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
padding:30px;
margin-bottom:30px;
}

.page-title{
text-align:center;
font-weight:600;
color:#2c3e50;
margin-bottom:25px;
}

/* Buttons */

.btn-upload{
background:#3498db;
color:white;
border:none;
padding:10px 20px;
border-radius:6px;
}

.btn-send{
background:#27ae60;
color:white;
border:none;
padding:8px 16px;
border-radius:6px;
}

.btn-upload-send{
background:#e67e22;
color:white;
border:none;
padding:10px 20px;
border-radius:6px;
}

.table th{
background:#2c3e50;
color:white;
}

</style>

</head>

<body>

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
font-family:'Poppins',sans-serif;
background:#f4f6f9;
}

/* Center container */
.newsletter-container{
max-width:900px;
margin:auto;
margin-top:50px;
}

/* Card style */
.card{
background:white;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
padding:30px;
margin-bottom:30px;
}

/* Page title */
.page-title{
text-align:center;
font-weight:600;
color:#2c3e50;
margin-bottom:25px;
}

/* Inputs */
.form-control{
border-radius:8px;
padding:10px;
}

/* Buttons */
.btn-upload{
background:#3498db;
color:white;
border:none;
padding:10px 20px;
border-radius:6px;
}

.btn-send{
background:#27ae60;
color:white;
border:none;
padding:8px 16px;
border-radius:6px;
}

.btn-upload-send{
background:#e67e22;
color:white;
border:none;
padding:10px 20px;
border-radius:6px;
}

.btn-upload:hover{background:#2980b9;}
.btn-send:hover{background:#1e8449;}
.btn-upload-send:hover{background:#ca6f1e;}

/* Table */
.table{
margin-top:20px;
}

.table th{
background:#2c3e50;
color:white;
}

</style>

<div class="newsletter-container">

<h2 class="page-title">Newsletter & Reports Updates Management</h2>

<div class="card">

<form action="{{ route('admin.newsletters.store') }}" method="POST" enctype="multipart/form-data">

@csrf

<div class="mb-3">
<label>Newsletter or Report Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Upload PDF</label>
<input type="file" name="pdf" class="form-control" required>
</div>

<div style="display:flex; gap:10px;">

<button type="submit" name="action" value="upload" class="btn-upload">
Upload Only
</button>

<button type="submit" name="action" value="upload_send" class="btn-upload-send">
Upload & Send to Subscribers
</button>

</div>

</form>

</div>


<div class="card">

<h4 style="margin-bottom:15px;">📄 Uploaded Newsletters, Reports and Updates</h4>

<table class="table table-bordered">

<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Filename</th>
<th>Send</th>
</tr>
</thead>

<tbody>

@foreach($newsletters as $newsletter)

<tr>

<td>{{ $newsletter->id }}</td>
<td>{{ $newsletter->title }}</td>
<td>{{ $newsletter->filename }}</td>

<td>

<form action="{{ route('admin.newsletters.send',$newsletter->id) }}" method="POST">

@csrf

<button class="btn-send">
Send
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</body>
</html>