@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>投稿編集</h2>
        <p class="help">保存すると更新内容が反映されます。</p>

        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="title">タイトル</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}">
            </div>

            <div class="field">
                <label for="body">本文</label>
                <textarea id="body" name="body">{{ old('body', $post->body) }}</textarea>
            </div>

            <div class="actions">
                <a href="{{ route('posts.show', $post) }}" class="button secondary">戻る</a>
                <button type="submit">更新する</button>
            </div>
        </form>
    </div>
@endsection
