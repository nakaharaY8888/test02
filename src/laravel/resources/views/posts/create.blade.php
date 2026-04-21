@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>新規投稿</h2>
        <p class="help">タイトルと本文を入力して保存します。</p>

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="title">タイトル</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}">
            </div>

            <div class="field">
                <label for="body">本文</label>
                <textarea id="body" name="body">{{ old('body') }}</textarea>
            </div>

            <div class="actions">
                <a href="{{ route('posts.index') }}" class="button secondary">戻る</a>
                <button type="submit">保存</button>
            </div>
        </form>
    </div>
@endsection
