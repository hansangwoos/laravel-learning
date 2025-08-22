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
    </style>
</head>
<body>
    <h1>📝 게시글 목록</h1>

    @if(count($posts) > 0 )
        @foreach($posts as $post)
            <div class="post-item">
                <h3>{{ $post['title'] }}</h3>
                <p class="post-content">{{ $post['content'] }}</p>
                <small class="post-date">{{ $post['created_at'] }}</small>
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
