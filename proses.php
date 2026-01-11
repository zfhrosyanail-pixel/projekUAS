<?php
require_once 'config.php';
require_once 'fungsi.php';


function redirect_with_message($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header('Location: index.php');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    
    switch ($action) {
        case 'create':
            $result = create_reservation($_POST);
            if ($result['success']) {
                redirect_with_message($result['message'], 'success');
            } else {
                redirect_with_message($result['message'], 'error');
            }
            break;
            
        case 'update':
            $id = $_POST['id'];
            $result = update_reservation($id, $_POST);
            if ($result['success']) {
                redirect_with_message($result['message'], 'success');
            } else {
                redirect_with_message($result['message'], 'error');
            }
            break;
            
        case 'delete':
            $id = $_POST['id'];
            $result = delete_reservation($id);
            if ($result['success']) {
                redirect_with_message($result['message'], 'success');
            } else {
                redirect_with_message($result['message'], 'error');
            }
            break;
            
        default:
            redirect_with_message('Aksi tidak valid', 'error');
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    switch ($_GET['action']) {
        case 'get':
            if (isset($_GET['id'])) {
                $reservation = get_reservation_by_id($_GET['id']);
                echo json_encode($reservation);
            }
            break;
            
        case 'search':
            if (isset($_GET['keyword'])) {
                $reservations = search_reservations($_GET['keyword']);
                echo json_encode($reservations);
            }
            break;
            
        default:
            echo json_encode(['error' => 'Aksi tidak valid']);
    }
    exit();
}


header('Location: index.php');
exit();
?>