# my_php_app

웹 프로그래밍 2차 과제로 제작한 PHP 기반 회원 관리 웹 애플리케이션입니다.  
Docker로 실행 환경을 컨테이너화했고, GitHub Actions를 통해 Docker 이미지 빌드와 Docker Hub 배포 과정을 자동화했습니다.

## 사전 준비

- Docker Desktop
- Docker Hub 계정
- GitHub Actions Secrets 설정
  - `DOCKERHUB_USERNAME`: Docker Hub 사용자명
  - `TOKEN`: Docker Hub Access Token

## Docker로 실행하기

Docker Hub에 배포된 이미지를 내려받아 실행할 수 있습니다.

```bash
docker pull <dockerhub-username>/my_php_app:latest
docker run -d -p 8080:80 <dockerhub-username>/my_php_app:latest
```

실행 후 브라우저에서 아래 주소로 접속합니다.

```text
http://localhost:8080/login.html
```

## Docker Compose로 로컬 실행하기

MySQL까지 함께 실행하려면 프로젝트 폴더에서 다음 명령어를 사용합니다.

```bash
docker compose up -d --build
```

컨테이너를 종료하려면 다음 명령어를 실행합니다.

```bash
docker compose down
```

## CI/CD 파이프라인

이 프로젝트는 `.github/workflows/main.yml` 파일로 GitHub Actions 자동화를 구성했습니다.

`main` 브랜치에 코드가 푸시되면 다음 작업이 순서대로 실행됩니다.

1. GitHub Actions runner가 최신 소스 코드를 체크아웃합니다.
2. PHP 파일 문법 검사를 실행합니다.
3. Docker 이미지를 빌드합니다.
4. Docker Compose로 애플리케이션과 MySQL을 실행한 뒤 기본 접속 테스트를 수행합니다.
5. Docker Hub에 로그인합니다.
6. `my_php_app:latest` 이미지를 Docker Hub로 푸시합니다.

Pull Request에서는 문법 검사, 이미지 빌드, 실행 테스트까지만 수행하고 Docker Hub 푸시는 하지 않습니다.

## 주요 파일

- `Dockerfile`: PHP Apache 웹 서버 이미지 정의
- `docker-compose.yml`: PHP 애플리케이션과 MySQL 실행 구성
- `database.sql`: 데이터베이스와 users 테이블 초기화 SQL
- `.github/workflows/main.yml`: GitHub Actions CI/CD 파이프라인
- `includes/db.php`: MySQL 연결 설정

## 데이터베이스 설정

Docker Compose 실행 시 다음 환경변수가 애플리케이션 컨테이너에 전달됩니다.

```text
DB_HOST=db
DB_NAME=epitec_auth
DB_USER=epitec
DB_PASSWORD=epitec_password
```

로컬에서 직접 PHP를 실행하는 경우에는 `includes/db.local.php` 파일에 개인 DB 비밀번호를 넣어 사용할 수 있습니다. 이 파일은 보안을 위해 Git에 포함하지 않습니다.
