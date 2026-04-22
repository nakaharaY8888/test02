@extends('layouts.app')

@section('content')
    <div class="card topbar">
        <div>
            <h2>投稿一覧</h2>
            <p class="muted">MVC の流れを学ぶための、シンプルな CRUD サンプルです。</p>
        </div>
        <div class="actions">
            <a href="{{ route('api-study') }}" class="button secondary">API学習ページ</a>
            <a href="{{ route('posts.create') }}" class="button">新規投稿</a>
        </div>
    </div>

    <div class="post-list">
        @forelse ($posts as $post)
            <div class="card post-item">
                <h2>{{ $post->title }}</h2>
                <p>{{ \Illuminate\Support\Str::limit($post->body, 140) }}</p>
                <div class="actions">
                    <span class="muted">作成日: {{ $post->created_at->format('Y-m-d H:i') }}</span>
                    <div>
                        <a href="{{ route('posts.show', $post) }}" class="button secondary">詳細</a>
                        <a href="{{ route('posts.edit', $post) }}" class="button">編集</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="card">
                <p>まだ投稿がありません。最初の1件を作ってみましょう。</p>
            </div>
        @endforelse
    </div>
@endsection
