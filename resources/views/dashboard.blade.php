<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة الإحصائيات</title>
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
</head>
<body>
    <h1>لوحة الإحصائيات</h1>
    <a href="{{ route('posts.index') }}">العودة للمدونة</a>

    <ul>
        <li>Total Posts: <strong>{{ $totalPosts }}</strong></li>
        <li>Total Categories: <strong>{{ $totalCategories }}</strong></li>
        <li>Total Comments: <strong>{{ $totalComments }}</strong></li>
        <li>Featured Posts Count: <strong>{{ $featuredPostsCount }}</strong></li>
    </ul>
</body>
</html>