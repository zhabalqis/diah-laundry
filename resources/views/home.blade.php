@php $u = auth()->check() ? route('orders') : route('login'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Diah Laundry</title>
<meta http-equiv="refresh" content="0;url={{ $u }}">
<script>location.replace(@json($u));</script>
</head>
<body></body>
</html>
