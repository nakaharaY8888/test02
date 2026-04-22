@extends('layouts.app')

@section('content')
    <div class="card topbar">
        <div>
            <h2>API 学習ページ</h2>
            <p class="muted"><code>/api/posts</code> に GET と POST を送り、JSON の取得と保存を学べるページです。</p>
        </div>
        <a href="{{ route('posts.index') }}" class="button secondary">投稿一覧へ</a>
    </div>

    <div class="card">
        <h2>学習の流れ</h2>
        <p class="muted">1. JavaScript で API を呼ぶ 2. JSON を受け取る 3. 画面に反映する、という流れを GET と POST の両方で確認できます。</p>
        <div class="actions">
            <button type="button" id="fetch-posts-button">一覧を取得する</button>
            <span class="muted" id="api-status">まだ実行していません</span>
        </div>
    </div>

    <div class="card">
        <h2>POST で保存する</h2>
        <p class="muted">フォームの値を JSON にして <code>POST /api/posts</code> へ送信します。</p>

        <form id="api-post-form">
            <div class="field">
                <label for="api-title">タイトル</label>
                <input type="text" id="api-title" name="title" placeholder="APIから作成した投稿">
            </div>

            <div class="field">
                <label for="api-body">本文</label>
                <textarea id="api-body" name="body" placeholder="この本文は fetch の POST リクエストで保存されます。"></textarea>
            </div>

            <div class="actions">
                <button type="submit">APIで保存する</button>
                <span class="muted" id="form-status">未送信</span>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>取得結果</h2>
        <div id="post-list" class="post-list">
            <p class="muted">ここに投稿一覧が表示されます。</p>
        </div>
    </div>

    <div class="card">
        <h2>JSON レスポンス</h2>
        <pre id="json-output" class="code-block">ここに JSON が表示されます。</pre>
    </div>

    <script>
        const button = document.getElementById('fetch-posts-button');
        const status = document.getElementById('api-status');
        const postList = document.getElementById('post-list');
        const jsonOutput = document.getElementById('json-output');
        const form = document.getElementById('api-post-form');
        const formStatus = document.getElementById('form-status');

        button.addEventListener('click', loadPosts);

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            formStatus.textContent = '送信中です...';

            const payload = {
                title: document.getElementById('api-title').value,
                body: document.getElementById('api-body').value,
            };

            try {
                const response = await fetch('/api/posts', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();
                jsonOutput.textContent = JSON.stringify(result, null, 2);

                if (!response.ok) {
                    formStatus.textContent = '保存に失敗しました';
                    return;
                }

                formStatus.textContent = '保存に成功しました';
                form.reset();
                await loadPosts();
            } catch (error) {
                formStatus.textContent = '通信エラーが発生しました';
                jsonOutput.textContent = String(error);
            }
        });

        async function loadPosts() {
            status.textContent = '通信中です...';
            postList.innerHTML = '<p class="muted">データを取得しています。</p>';

            try {
                const response = await fetch('/api/posts', {
                    headers: {
                        'Accept': 'application/json',
                    },
                });
                const result = await response.json();

                jsonOutput.textContent = JSON.stringify(result, null, 2);
                status.textContent = `取得成功: ${result.count}件`;

                if (result.data.length === 0) {
                    postList.innerHTML = '<p class="muted">投稿データがありません。</p>';
                    return;
                }

                postList.innerHTML = result.data.map((post) => `
                    <div class="card post-item api-card">
                        <h2>${escapeHtml(post.title)}</h2>
                        <p>${escapeHtml(post.body)}</p>
                        <p class="muted">ID: ${post.id} / 作成日時: ${post.created_at}</p>
                    </div>
                `).join('');
            } catch (error) {
                status.textContent = '取得に失敗しました';
                postList.innerHTML = '<p class="muted">エラーが発生しました。Laravel と Docker の状態を確認してください。</p>';
                jsonOutput.textContent = String(error);
            }
        }

        function escapeHtml(value) {
            return value
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }
    </script>
@endsection
