<?php
// admin.php - Fixed to include proper database connection and error handling
include 'db_connect.php'; // Assuming this sets up $conn
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

// Check if $conn is set and valid
if (!isset($conn) || !$conn) {
    die("Database connection failed. Please check db_connect.php.");
}

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_id = intval($_POST['user_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: admin.php"); // Refresh page after delete
    exit();
}

// Handle edit action (simple update via POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $user_id = intval($_POST['user_id']);
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Check if username or email already exists for another user
    $stmt = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
    $stmt->bind_param("ssi", $username, $email, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->fetch_assoc()) {
        $_SESSION['edit_error'] = 'Username or email already taken by another user.';
        header("Location: admin.php");
        exit();
    }
    $stmt->close();

    // Proceed with update
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("ssi", $username, $email, $user_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['edit_success'] = 'User updated successfully.';
    }
    header("Location: admin.php"); // Refresh page after edit
    exit();
}

// Fetch users
$sql = "SELECT id, username, email FROM users"; // Adjusted to 'username' assuming that's the column name
$result = $conn->query($sql);
$users = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - Users</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> <!-- For icons -->
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { 
            background: #000114; 
            color: #fff;
            display: flex; 
            min-height: 100vh; 
            overflow: hidden;
        }

        /* Futuristic Animated Background Grid */
        body::before {
            content: "";
            position: absolute;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                90deg, rgba(0,255,255,0.07) 0px, rgba(0,255,255,0.07) 2px, transparent 2px, transparent 50px
            ),
            repeating-linear-gradient(
                0deg, rgba(0,255,255,0.05) 0px, rgba(0,255,255,0.05) 2px, transparent 2px, transparent 50px
            );
            animation: gridMove 20s linear infinite;
            z-index: -1;
        }
        @keyframes gridMove { from { transform: translateY(0); } to { transform: translateY(-80px); } }

        .sidebar { 
            width: 260px; 
            background: rgba(0, 0, 0, 0.6);
            border-right: 2px solid rgba(0,255,255,0.2);
            backdrop-filter: blur(12px);
            padding: 25px;
            color: #00f7ff;
            text-shadow: 0 0 6px #00ffff;
            animation: fadeInLeft 0.8s ease-out;
        }
        .sidebar h2 { 
            font-size: 1.6rem; 
            margin-bottom: 35px;
            letter-spacing: 1.5px;
        }

        .sidebar a {
            display: block; 
            padding: 12px 0;
            margin: 8px 0;
            text-decoration: none; 
            color: #fff;
            font-weight: 500;
            opacity: 0.85;
            transition: 0.3s;
            position: relative;
        }
        .sidebar a:hover {
            opacity: 1;
            transform: translateX(8px);
            text-shadow: 0 0 12px #00faff;
        }

        .main { 
            flex: 1; 
            padding: 40px;
            animation: fadeIn 1s ease-out;
        }

        .card {
            background: rgba(0,255,255,0.08);
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 0 15px rgba(0,255,255,0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,255,255,0.2);
            transition: 0.3s;
            max-height: 80vh; /* Allow scrolling for many users */
            overflow-y: auto;
        }
        .card:hover {
            box-shadow: 0 0 25px rgba(0,255,255,0.4);
            transform: translateY(-3px);
        }

        .card h3 { font-size: 1.5rem; margin-bottom: 12px; }

        /* Message Styles */
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .error-message { background: rgba(255,0,0,0.2); color: #ff6b6b; border: 1px solid #ff6b6b; }
        .success-message { background: rgba(0,255,0,0.2); color: #4ecdc4; border: 1px solid #4ecdc4; }

        /* Table Styling - Gaming Aesthetic, Made More Compact */
        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(0,255,255,0.05);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,255,255,0.3);
            font-size: 0.9rem; /* Smaller font for compactness */
        }
        .users-table th, .users-table td {
            padding: 10px; /* Reduced padding for smaller size */
            text-align: left;
            border-bottom: 1px solid rgba(0,255,255,0.2);
        }
        .users-table th {
            background: rgba(0,255,255,0.1);
            color: #00f7ff;
            text-shadow: 0 0 6px #00ffff;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
        }
        .users-table tr:hover {
            background: rgba(0,255,255,0.1);
            transform: scale(1.01); /* Subtle scale for interactivity */
            transition: 0.3s;
            box-shadow: 0 0 10px rgba(0,255,255,0.3);
        }
        .users-table tr {
            transition: 0.3s;
            animation: rowFadeIn 0.5s ease-out forwards;
            opacity: 0;
        }
        .users-table tr:nth-child(odd) { animation-delay: 0.1s; }
        .users-table tr:nth-child(even) { animation-delay: 0.2s; }
        @keyframes rowFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }

        /* Action Buttons - Gaming Style, Same Size */
        .action-btn {
            width: 70px; /* Fixed width for same size */
            height: 30px; /* Fixed height */
            border: none;
            border-radius: 5px;
            color: #000;
            font-weight: bold;
            font-size: 0.8rem;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 0 10px rgba(0,255,255,0.5);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 2px;
        }
        .action-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(0,255,255,0.8);
        }
        .edit-btn { background: linear-gradient(45deg, #00ff00, #00f7ff); }
        .delete-btn { background: linear-gradient(45deg, #ff0000, #ff00ff); }

        /* Modal for Edit - Enhanced */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
            animation: modalFadeIn 0.3s ease-out;
        }
        .modal-content {
            background: rgba(0,255,255,0.1);
            margin: 15% auto;
            padding: 20px;
            border: 1px solid rgba(0,255,255,0.5);
            width: 80%;
            max-width: 400px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,255,255,0.5);
            animation: modalFadeIn 0.5s;
        }
        @keyframes modalFadeIn { from { opacity: 0; transform: scale(0.8); } to { opacity: 1; transform: scale(1); } }
        .close { color: #fff; float: right; font-size: 28px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .close:hover { color: #00f7ff; transform: rotate(90deg); }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid rgba(0,255,255,0.5);
            border-radius: 5px;
            background: rgba(0,0,0,0.5);
            color: #fff;
            transition: 0.3s;
        }
        input[type="text"]:focus, input[type="email"]:focus {
            border-color: #00f7ff;
            box-shadow: 0 0 10px rgba(0,255,255,0.5);
        }
        button[type="submit"] {
            background: linear-gradient(45deg, #00f7ff, #ff00ff);
            border: none;
            padding: 10px;
            width: 20%;
            border-radius: 5px;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button[type="submit"]:hover {
            background-position: 100%;
            transform: translateY(-2px);
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(25px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInLeft { from { opacity: 0; transform: translateX(-25px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="#"><i class="fas fa-users"></i> Manage Users</a>
        <a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    <div class="main">
        <div class="card">
            <h3><i class="fas fa-users"></i> Users Management</h3>
            <?php if (isset($_SESSION['edit_error'])): ?>
                <div class="message error-message"><?php echo $_SESSION['edit_error']; unset($_SESSION['edit_error']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['edit_success'])): ?>
                <div class="message success-message"><?php echo $_SESSION['edit_success']; unset($_SESSION['edit_success']); ?></div>
            <?php endif; ?>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <button class="action-btn edit-btn" onclick="openEditModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo htmlspecialchars($user['email']); ?>')" title="Edit User"><i class="fas fa-edit"></i> Edit</button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="action-btn delete-btn" title="Delete User"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>Edit User</h3>
            <form method="POST">
                <input type="hidden" name="user_id" id="editUserId">
                <label>Username:</label>
                <input type="text" name="username" id="editUsername" required>
                <label>Email:</label>
                <input type="email" name="email" id="editEmail" required>
                <button type="submit" name="edit_user">Update User</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, username, email) {
            document.getElementById('editUserId').value = id;
            document.getElementById('editUsername').value = username;
            document.getElementById('editEmail').value = email;
            document.getElementById('editModal').style.display = 'block';
        }
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        window.onclick = function(event) {
            if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>
