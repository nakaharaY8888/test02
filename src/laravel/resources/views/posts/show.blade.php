@extends('layouts.app')

@section('content')
    <div class="card post-item">
        <div class="actions">
            <div>
                <h2>{{ $post->title }}</h2>
                <p class="muted">更新日: {{ $post->updated_at->format('Y-m-d H:i') }}</p>
            </div>
            <div>
                <a href="{{ route('posts.edit', $post) }}" class="button">編集</a>
                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="danger" onclick="return confirm('この投稿を削除しますか？')">削除</button>
                </form>
            </div>
        </div>

        <p>{{ $post->body }}</p>

        <a href="{{ route('posts.index') }}" class="button secondary">一覧に戻る</a>
    </div>
@endsection
