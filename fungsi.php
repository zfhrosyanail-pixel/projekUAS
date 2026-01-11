<?php
require_once 'fungsi.php';

function create_reservation($data) {
    global $conn;
    
    $name = clean_input($data['name']);
    $phone = clean_input($data['phone']);
    $email = clean_input($data['email']);
    $treatment = clean_input($data['treatment']);
    $date = clean_input($data['date']);
    $time = clean_input($data['time']);
    $notes = clean_input($data['notes']);
    
    $sql = "INSERT INTO reservations (name, phone, email, treatment, date, time, notes) 
            VALUES ('$name', '$phone', '$email', '$treatment', '$date', '$time', '$notes')";
    
    if ($conn->query($sql) === TRUE) {
        return [
            'success' => true,
            'message' => 'Reservasi berhasil ditambahkan!',
            'id' => $conn->insert_id
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error: ' . $conn->error
        ];
    }
}


function get_all_reservations() {
    global $conn;
    
    $sql = "SELECT * FROM reservations ORDER BY date DESC, time DESC";
    $result = $conn->query($sql);
    
    $reservations = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
    }
    
    return $reservations;
}


function get_reservation_by_id($id) {
    global $conn;
    
    $id = clean_input($id);
    $sql = "SELECT * FROM reservations WHERE id = '$id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}


function search_reservations($keyword) {
    global $conn;
    
    $keyword = clean_input($keyword);
    $sql = "SELECT * FROM reservations 
            WHERE name LIKE '%$keyword%' 
            OR phone LIKE '%$keyword%' 
            OR treatment LIKE '%$keyword%'
            ORDER BY date DESC, time DESC";
    
    $result = $conn->query($sql);
    
    $reservations = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
    }
    
    return $reservations;
}


function update_reservation($id, $data) {
    global $conn;
    
    $id = clean_input($id);
    $name = clean_input($data['name']);
    $phone = clean_input($data['phone']);
    $email = clean_input($data['email']);
    $treatment = clean_input($data['treatment']);
    $date = clean_input($data['date']);
    $time = clean_input($data['time']);
    $notes = clean_input($data['notes']);
    
    $sql = "UPDATE reservations SET 
            name = '$name',
            phone = '$phone',
            email = '$email',
            treatment = '$treatment',
            date = '$date',
            time = '$time',
            notes = '$notes'
            WHERE id = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        return [
            'success' => true,
            'message' => 'Reservasi berhasil diupdate!'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error: ' . $conn->error
        ];
    }
}


function delete_reservation($id) {
    global $conn;
    
    $id = clean_input($id);
    $sql = "DELETE FROM reservations WHERE id = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        return [
            'success' => true,
            'message' => 'Reservasi berhasil dihapus!'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error: ' . $conn->error
        ];
    }
}


function get_all_treatments() {
    global $conn;
    
    $sql = "SELECT * FROM treatments ORDER BY treatment_name ASC";
    $result = $conn->query($sql);
    
    $treatments = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $treatments[] = $row;
        }
    }
    
    return $treatments;
}


function get_statistics() {
    global $conn;
    
    
    $total = $conn->query("SELECT COUNT(*) as total FROM reservations")->fetch_assoc()['total'];
    
    
    $today = date('Y-m-d');
    $today_count = $conn->query("SELECT COUNT(*) as total FROM reservations WHERE date = '$today'")->fetch_assoc()['total'];
    
    
    $this_month = date('Y-m');
    $month_count = $conn->query("SELECT COUNT(*) as total FROM reservations WHERE date LIKE '$this_month%'")->fetch_assoc()['total'];
    
    return [
        'total' => $total,
        'today' => $today_count,
        'this_month' => $month_count
    ];
}
?>