// fleet_management/data/delete_trip.php
<?php
include 'db.php';
include 'check_auth.php';

// حذف جماعي (POST)
if(isset($_POST['trip_ids'])) {
    $ids = $_POST['trip_ids'];
    $id_list = implode(',', array_map('intval', $ids));
    $sql = "DELETE FROM trips WHERE id IN ($id_list)";
    mysqli_query($conn, $sql);
    header("Location: ../views/attendance_log.php?msg=deleted");
} 
// حذف فردي (GET)
elseif(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM trips WHERE id = $id");
    header("Location: ../views/attendance_log.php?msg=deleted");
}
?>