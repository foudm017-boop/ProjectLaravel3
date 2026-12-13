<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }}</title>
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
</head>
<body>
    <a href="{{ route('posts.index') }}">العودة للمدونة</a>

    <article>
        <h1>{{ $post->title }}</h1>
        <p>الكاتب: {{ $post->user->name ?? 'غير محدد' }}</p>
        <p>القسم: {{ $post->category->name ?? 'غير محدد' }}</p>
        <div>{!! nl2br(e($post->content)) !!}</div>
    </article>

    <hr>

    <section>
        <h3>التعليقات ({{ $post->comments->count() }})</h3>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @forelse ($post->comments as $comment)
            <div>
                <strong>{{ $comment->author_name }}</strong>
                <p>{{ $comment->content }}</p>
                <small>{{ $comment->created_at?->diffForHumans() }}</small>
            </div>
            <hr>
        @empty
            <p>لا توجد تعليقات بعد، كن أول من يعلق.</p>
        @endforelse
    </section>

    <section>
        <h4>أضف تعليقاً جديداً</h4>

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('comments.store', $post) }}" method="POST">
            @csrf
            <div>
                <label>اسمك</label>
                <input type="text" name="author_name" value="{{ old('author_name') }}" required>
            </div>
            <div>
                <label>التعليق</label>
                <textarea name="content" rows="4" required>{{ old('content') }}</textarea>
            </div>
            <button type="submit">إرسال التعليق</button>
        </form>
    </section>
</body>
</html>