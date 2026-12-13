<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>المدونة</title>
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
</head>

<body>
    <h1>المدونة</h1>
    <a href="{{ route('dashboard') }}">لوحة الإحصائيات</a>

    <form action="{{ route('posts.index') }}" method="GET">
        <label for="search">ابحث في المقالات</label>
        <input id="search" type="search" name="search" value="{{ $search ?? '' }}">
        <button type="submit">بحث</button>
    </form>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if ($featuredPosts->isNotEmpty())
        <section>
            <h2>مقالات مميزة</h2>
            @foreach ($featuredPosts as $post)
                <article>
                    <h3><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                    <p>{{ $post->category->name ?? 'بدون تصنيف' }} | {{ $post->user->name ?? 'كاتب غير معروف' }}</p>
                </article>
            @endforeach
        </section>
    @endif

    <section>
        <h2>المقالات</h2>
        @forelse ($posts as $post)
            <article>
                <h3><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                <p>{{ $post->category->name ?? 'بدون تصنيف' }} | {{ $post->user->name ?? 'كاتب غير معروف' }}</p>
                <p>{{ \Illuminate\Support\Str::limit($post->content, 180) }}</p>
            </article>
        @empty
            <p>لا توجد مقالات مطابقة حالياً.</p>
        @endforelse

        {{ $posts->links() }}
    </section>
</body>
</html>