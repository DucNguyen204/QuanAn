<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Reservation.php';
require_once __DIR__ . '/classes/Customer.php';

$response = ['success' => false, 'message' => 'Có lỗi xảy ra.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date  = $_POST['date'] ?? '';
    $time  = $_POST['time'] ?? '';
    $guests = intval($_POST['guests'] ?? 1);
    $note  = trim($_POST['note'] ?? '');

    if (!$name || !$phone || !$date || !$time) {
        $response['message'] = 'Vui lòng điền đầy đủ thông tin.';
    } else {
        // Kiểm tra / tạo khách hàng
        $cusModel = new Customer();
        $customer = $cusModel->getByPhone($phone);
        $customerId = null;

        if ($customer) {
            $customerId = $customer['id'];
        } else {
            $customerId = $cusModel->create([
                'full_name'     => $name,
                'phone'         => $phone,
                'customer_type' => 'vang_lai',
            ]);
        }

        // Tạo đặt bàn
        $resModel = new Reservation();
        $resModel->create([
            'customer_id'      => $customerId,
            'guest_name'       => $name,
            'guest_phone'      => $phone,
            'guest_count'      => $guests,
            'reservation_date' => $date,
            'reservation_time' => $time,
            'note'             => $note ?: null,
        ]);

        $response = [
            'success' => true,
            'message' => 'Đặt bàn thành công! Chúng tôi sẽ liên hệ xác nhận sớm nhất.',
        ];
    }
}

// Nếu là AJAX
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// Nếu là form submit thường → redirect
if ($response['success']) {
    header('Location: contact.php?booking=success');
} else {
    header('Location: contact.php?booking=error&msg=' . urlencode($response['message']));
}
exit;
