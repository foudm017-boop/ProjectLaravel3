<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>التصنيفات</title>
</head>
<body>
    <h1>التصنيفات</h1>
    <a href="{{ route('posts.index') }}">العودة للمدونة</a>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <label for="name">اسم التصنيف</label>
        <input id="name" name="name" value="{{ old('name') }}" required maxlength="255">
        <button type="submit">إضافة تصنيف</button>
    </form>

    <section>
        <h2>التصنيفات الحالية</h2>
        @forelse ($categories as $category)
            <article>
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="category-{{ $category->id }}">اسم التصنيف</label>
                    <input id="category-{{ $category->id }}" name="name" value="{{ $category->name }}" required maxlength="255">
                    <button type="submit">حفظ</button>
                </form>
                <form action="{{ route('categories.destroy', $category) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">حذف</button>
                </form>
            </article>
        @empty
            <p>لا توجد تصنيفات حالياً.</p>
        @endforelse
    </section>
</body>
</html>