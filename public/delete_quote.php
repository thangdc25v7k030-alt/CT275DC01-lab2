<?php
/* Đoạn mã xử lý PHP. */

define('TITLE', 'Xóa một Trích dẫn');

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/footer.php';

$has_access = ensure_admin_access();

$error_message = null;
$reason = null;
$quote_details = null;
$delete_complete = false;

if ($has_access) {

    // Xóa trích dẫn
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $quote_id = isset($_POST['id']) && is_numeric($_POST['id'])
            ? (int) $_POST['id']
            : null;

        if ($quote_id > 0) {

            // PostgreSQL không hỗ trợ LIMIT trong DELETE
            $query = 'DELETE FROM quotes WHERE id = ?';

            try {
                $pdo = get_database_connection();
                $statement = $pdo->prepare($query);
                $statement->execute([$quote_id]);

                if ($statement->rowCount() === 1) {
                    $delete_complete = true;
                } else {
                    $error_message = 'Không thể xóa trích dẫn này.';
                }

            } catch (PDOException $e) {
                $error_message = 'Không thể xóa trích dẫn này.';
                $reason = $e->getMessage();
            }

        } else {
            $error_message = 'Không tìm thấy trích dẫn để xóa.';
        }

    // Lấy thông tin trích dẫn theo ID
    } elseif (
        isset($_GET['id']) &&
        is_numeric($_GET['id']) &&
        (int) $_GET['id'] > 0
    ) {

        $quote_id = (int) $_GET['id'];

        $query = 'SELECT id, quote, source, favorite
                  FROM quotes
                  WHERE id = ?';

        try {
            $pdo = get_database_connection();
            $statement = $pdo->prepare($query);
            $statement->execute([$quote_id]);

            $quote_details = $statement->fetch(PDO::FETCH_ASSOC);

            if (!$quote_details) {
                $error_message = 'Không tìm thấy trích dẫn này.';
            }

        } catch (PDOException $e) {
            $error_message = 'Không thể lấy trích dẫn này.';
            $reason = $e->getMessage();
        }

    } else {
        $error_message = 'Không tìm thấy trích dẫn để xóa.';
    }

} else {
    $error_message = 'Bạn không có quyền truy cập trang này.';
}

?>

<!--
    Đoạn mã HTML trình bày nội dung trang web.
-->

<?php render_page_header(); ?>

<h2>Xóa một Trích dẫn</h2>

<?php if (!empty($error_message)): ?>

    <?php include __DIR__ . '/../partials/show_error.php'; ?>

<?php endif; ?>


<?php if ($delete_complete): ?>

    <div class="alert alert-success">
        Đã xóa trích dẫn thành công.
    </div>

    <p>
        <a href="index.php" class="btn btn-primary">
            Quay lại danh sách trích dẫn
        </a>
    </p>


<?php elseif ($has_access && $quote_details): ?>

    <div class="card">
        <div class="card-body">

            <h5 class="card-title">
                Bạn có chắc chắn muốn xóa trích dẫn này?
            </h5>

            <p>
                <strong>Trích dẫn:</strong>
                <?= htmlspecialchars($quote_details['quote']) ?>
            </p>

            <p>
                <strong>Nguồn:</strong>
                <?= htmlspecialchars($quote_details['source']) ?>
            </p>

            <form method="post">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $quote_details['id'] ?>"
                >

                <button
                    type="submit"
                    class="btn btn-danger"
                >
                    Xóa trích dẫn
                </button>

                <a
                    href="index.php"
                    class="btn btn-secondary"
                >
                    Hủy
                </a>

            </form>

        </div>
    </div>

<?php elseif (!$has_access): ?>

    <div class="alert alert-danger">
        Bạn không có quyền truy cập trang này.
    </div>

<?php endif; ?>


<?php render_page_footer(); ?>