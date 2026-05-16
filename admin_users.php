<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
auth_require_login();

require_once __DIR__ . '/includes/db.php';

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$flashOk = '';
$flashErr = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_user') {
        $uid = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
        $newName = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $newPass = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($uid <= 0 || $newName === '' || strlen($newName) < 3 || strlen($newName) > 50) {
            $flashErr = '아이디는 3~50자로 입력해 주세요.';
        } else {
            $check = $mysqli->prepare('SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
            $check->bind_param('si', $newName, $uid);
            $check->execute();
            $dup = $check->get_result()->fetch_assoc();
            $check->close();

            if ($dup) {
                $flashErr = '이미 사용 중인 아이디입니다.';
            } elseif ($newPass !== '' && strlen($newPass) < 4) {
                $flashErr = '비밀번호는 4자 이상이거나, 변경하지 않으려면 비워 두세요.';
            } else {
                if ($newPass === '') {
                    $stmt = $mysqli->prepare('UPDATE users SET username = ? WHERE id = ?');
                    $stmt->bind_param('si', $newName, $uid);
                } else {
                    $hash = password_hash($newPass, PASSWORD_DEFAULT);
                    $stmt = $mysqli->prepare('UPDATE users SET username = ?, password_hash = ? WHERE id = ?');
                    $stmt->bind_param('ssi', $newName, $hash, $uid);
                }
                try {
                    $stmt->execute();
                    $flashOk = '회원 정보가 수정되었습니다.';
                    if ($uid === (int)$_SESSION['user_id']) {
                        $_SESSION['username'] = $newName;
                    }
                    $editId = 0;
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        $flashErr = '이미 사용 중인 아이디입니다.';
                    } else {
                        $flashErr = '수정 중 오류가 발생했습니다.';
                    }
                }
                $stmt->close();
            }
        }
        if ($flashErr !== '' && $action === 'update_user') {
            $editId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : $editId;
        }
    }

    if ($action === 'delete_user') {
        $uid = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
        if ($uid <= 0) {
            $flashErr = '잘못된 요청입니다.';
        } elseif ($uid === (int)$_SESSION['user_id']) {
            $flashErr = '로그인 중인 본인 계정은 삭제할 수 없습니다.';
        } else {
            $stmt = $mysqli->prepare('DELETE FROM users WHERE id = ? LIMIT 1');
            $stmt->bind_param('i', $uid);
            try {
                $stmt->execute();
                if ($stmt->affected_rows === 1) {
                    $flashOk = '회원을 삭제했습니다.';
                } else {
                    $flashErr = '삭제할 회원을 찾을 수 없습니다.';
                }
            } catch (mysqli_sql_exception $e) {
                $flashErr = '삭제 중 오류가 발생했습니다.';
            }
            $stmt->close();
        }
    }
}

$list = $mysqli->query('SELECT id, username, created_at FROM users ORDER BY id ASC');
$rows = $list ? $list->fetch_all(MYSQLI_ASSOC) : [];

$editRow = null;
if ($editId > 0) {
    $es = $mysqli->prepare('SELECT id, username, created_at FROM users WHERE id = ? LIMIT 1');
    $es->bind_param('i', $editId);
    $es->execute();
    $editRow = $es->get_result()->fetch_assoc();
    $es->close();
}

$mysqli->close();

$pageTitle = $editRow ? '회원 수정' : '회원 관리';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body class="page-admin">
  <div class="wrap wrap-wide">
    <header class="header header-row">
      <div>
        <h1><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="sub">로그인 사용자: <?php echo htmlspecialchars((string)$_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></p>
      </div>
      <nav class="nav-links nav-inline">
        <a href="logout.php">로그아웃</a>
      </nav>
    </header>

    <?php if ($flashOk !== '') : ?>
      <p class="alert alert-success" role="status"><?php echo htmlspecialchars($flashOk, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <?php if ($flashErr !== '') : ?>
      <p class="alert alert-error" role="alert"><?php echo htmlspecialchars($flashErr, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if ($editRow) : ?>
      <section class="card">
        <h2 class="card-title">회원 정보 수정</h2>
        <p class="hint">회원가입 화면과 같은 형식입니다. 비밀번호를 바꾸지 않으면 비워 두세요.</p>
        <form class="form" method="post" action="admin_users.php">
          <input type="hidden" name="action" value="update_user" />
          <input type="hidden" name="user_id" value="<?php echo (int)$editRow['id']; ?>" />

          <label for="edit-username">아이디</label>
          <input id="edit-username" name="username" type="text" required minlength="3" maxlength="50"
            value="<?php echo htmlspecialchars((string)$editRow['username'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="username" />

          <label for="edit-password">새 비밀번호 (선택)</label>
          <input id="edit-password" name="password" type="password" autocomplete="new-password" placeholder="변경 시에만 입력" />

          <button type="submit" class="btn primary">저장</button>
        </form>
        <nav class="nav-links">
          <a href="admin_users.php">목록으로</a>
        </nav>
      </section>
    <?php else : ?>
      <section class="card">
        <h2 class="card-title">회원 목록</h2>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th scope="col">번호</th>
                <th scope="col">아이디</th>
                <th scope="col">가입일</th>
                <th scope="col">관리</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $r) : ?>
                <tr>
                  <td><?php echo (int)$r['id']; ?></td>
                  <td><?php echo htmlspecialchars((string)$r['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string)$r['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="cell-actions">
                    <a class="link-edit" href="admin_users.php?edit=<?php echo (int)$r['id']; ?>">수정</a>
                    <?php if ((int)$r['id'] === (int)$_SESSION['user_id']) : ?>
                      <span class="hint-inline" title="본인 계정은 삭제할 수 없습니다">삭제 불가</span>
                    <?php else : ?>
                      <form class="form-delete" method="post" action="admin_users.php"
                        onsubmit="return confirm('이 회원을 삭제할까요? 이 작업은 되돌릴 수 없습니다.');">
                        <input type="hidden" name="action" value="delete_user" />
                        <input type="hidden" name="user_id" value="<?php echo (int)$r['id']; ?>" />
                        <button type="submit" class="btn-delete">삭제</button>
                      </form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (count($rows) === 0) : ?>
                <tr>
                  <td colspan="4" class="cell-empty">등록된 회원이 없습니다.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    <?php endif; ?>
  </div>
</body>
</html>
