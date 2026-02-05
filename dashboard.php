<?php
session_start();
include "db.php";

/* ---- AUTH CHECK ---- */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$uid = $_SESSION['user_id'];
$res = $conn->query("SELECT status FROM users WHERE id=$uid");

if ($res->num_rows == 0 || $res->fetch_assoc()['status'] == 'blocked') {
    session_destroy();
    header("Location: index.php");
    exit;
}

/* ---- ADMIN ACTIONS ---- */
if (isset($_POST['action']) && isset($_POST['ids'])) {
    $ids = implode(",", $_POST['ids']);

    if ($_POST['action'] == 'block')
        $conn->query("UPDATE users SET status='blocked' WHERE id IN ($ids)");

    if ($_POST['action'] == 'unblock')
        $conn->query("UPDATE users SET status='active' WHERE id IN ($ids)");

    if ($_POST['action'] == 'delete')
        $conn->query("DELETE FROM users WHERE id IN ($ids)");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body { font-family: Arial; margin: 40px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #aaa; padding: 8px; text-align: center; }
.toolbar button { margin-right: 10px; }
</style>
</head>

<body>

<h2>User Management</h2>

<div class="toolbar">
<form method="post">
    <button name="action" value="block">Block</button>
    <button name="action" value="unblock">Unblock</button>
    <button name="action" value="delete">Delete</button>
    <a href="logout.php">Logout</a>

<table>
<tr>
    <th><input type="checkbox" id="all"></th>
    <th>Name</th>
    <th>Email</th>
    <th>Last Login</th>
    <th>Status</th>
</tr>

<?php
$users = $conn->query("SELECT * FROM users ORDER BY last_login DESC");
while ($u = $users->fetch_assoc()):
?>
<tr>
<td><input type="checkbox" name="ids[]" value="<?= $u['id'] ?>"></td>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['last_login'] ?></td>
<td><?= $u['status'] ?></td>
</tr>
<?php endwhile; ?>

</table>
</form>
</div>

<script>
document.getElementById("all").onclick = function(){
    document.querySelectorAll("input[name='ids[]']").forEach(
        cb => cb.checked = this.checked
    );
}
</script>

</body>
</html>
