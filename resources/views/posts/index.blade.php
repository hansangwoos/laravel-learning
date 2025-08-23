<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>게시글 목록</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .welcome-message {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .posts-container {
            margin-top: 30px;
        }

        .post-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .post-item h3 {
            color: #007bff;
            margin-bottom: 10px;
        }

        .post-content {
            color: #666;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .post-date {
            color: #999;
            font-size: 12px;
        }
        .header-actions {
            margin: 20px 0;
            text-align: right;
        }

        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .post-actions {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }

        .btn-edit {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
            margin-right: 5px;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-edit:hover {
            background-color: #218838;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <h1>📝 게시글 목록</h1>
    <div class="header-actions">
        <a href="/posts/create" class="btn btn-primary">✍️ 새 글 작성</a>
    </div>

    <!-- 성공/에러 메시지 표시 -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif


    @if(count($posts) > 0 )
        @foreach($posts as $post)
            <div class="post-item">
                <h3>{{ $post['title'] }}</h3>
                <p class="post-content">{{ $post['content'] }}</p>
                <small class="post-date">{{ $post['created_at'] }}</small>

                <div class="post-actions">
                    <a href="/posts/{{$post['id']}}/edit" class="btn btn-edit"> 수정</a>
                    <form action="/posts/{{$post['id']}}" method='POST' style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('정말 삭제하시겠습니까 ?')"> 삭제</button>
                    </form>
                </div>
            </div>
        @endforeach
    @else
        <p>게시글이 없습니다</p>
    @endif

    <div class="welcome-message">
        <p>안녕하세요! Laravel로 만든 첫 번째 View 페이지입니다!</p>
        <p>이제 단순한 텍스트가 아니라 예쁜 HTML 페이지가 나와요! 🎉</p>
    </div>

    <p>곧 여기에 실제 게시글 목록이 표시될 예정입니다.</p>
</body>
</html>
