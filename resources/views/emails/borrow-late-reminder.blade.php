<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
</head>

<body style="font-family:Arial;background:#f5f5f5;padding:40px;">

<div style="max-width:650px;margin:auto;background:white;border-radius:10px;overflow:hidden;">

<div style="background:#DC2626;padding:30px;text-align:center;color:white;">
<h1>📚 Smart Integrated Library System</h1>
</div>

<div style="padding:35px;">

<h2>Hello {{ $borrowing->user->first_name }},</h2>

<p>
Our records indicate that the following book has passed its return due date.
</p>

<table style="width:100%;margin-top:25px;">

<tr>
<td><strong>Book</strong></td>
<td>{{ $borrowing->book->title }}</td>
</tr>

<tr>
<td><strong>Due Date</strong></td>
<td>{{ $borrowing->due_date->format('d F Y') }}</td>
</tr>

</table>

<div style="margin-top:30px;padding:20px;background:#FEE2E2;border-left:5px solid #DC2626;">

<strong>Please return the book immediately.</strong>

<br><br>

Failure to return the book may affect your borrowing privileges.

</div>

</div>

<div style="padding:20px;text-align:center;background:#fafafa;color:#777;">
Smart Integrated Library System
</div>

</div>

</body>

</html>