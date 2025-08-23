## Laravel 기초 CRUD

Laravel 학습을 위한 기초적인 CRUD 페이지 구현
Laravel 을 이용한 기본적인 CRUD(Create,Read,Update,Delete) 기능을 가진 페이지 구성
실무에서 사용되는 Laravel 패턴과 베스트 프랙틱스를 학습하며 기초적인 개발

## 완성된 기초 기능
- 게시글 목록 - 데이터베이스에서 모든 게시글 조회
- 게시글 작성 - 폼 유효성 검사 포함
- 게시글 수정 - 기존 데이터를 불러와서 수정
- 게시글 삭제 - 안전한 삭제 확인
- 성공/에러 메시지 - 사용자 피드백

## 기술 스택
- Backend : Laravel 12.x
- Database : SQLite <= 기존 MySQL 을 사용하지만 간단한 기초 페이지로써 SQLite로 구성
- Template : Blade
- ORM : Eloquent
- Development : Xampp, PHP 8.2


## 기본 구조
blog-project/
├── app/
│   ├── Http/Controllers/
│   │   └── PostController.php      # 완전한 CRUD 컨트롤러
│   └── Models/
│       └── Post.php                # Eloquent 모델
├── database/
│   ├── migrations/
│   │   └── create_posts_table.php  # 게시글 테이블 마이그레이션
│   └── database.sqlite             # SQLite 데이터베이스
├── resources/views/posts/
│   ├── index.blade.php             # 게시글 목록
│   └── create.blade.php            # 게시글 작성 폼
└── routes/
    └── web.php                     # 라우트 정의


## 학습개념
- MVC 패턴 : Model, View, Controller 구조 
- Eloquent ORM : 데이터베이스 조작을 위한 객체 관계 매핑
- Blade 템플릿 : Laravel 의 템플릿 엔진 사용
- 라우팅 : RESTful 리소스 라우트 활용
- 폼 유효성 검사 : 서버사이드 validation 

## 마치며 
가장 기본적인 페이지 만들어 보았는데도 
페이지를 만드는데, 코드를 작성하고 개발하는데 시간단축 및 능률이 올라가는것을 체감했다
