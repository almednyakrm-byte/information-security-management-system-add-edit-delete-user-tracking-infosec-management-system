**edit_users.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user ID from URL
$id = $_GET['id'];

// Fetch existing record details
$data = json_decode(file_get_contents('../backend/users.php?id=' . $id), true);

// Check if record exists
if (empty($data)) {
    echo 'Record not found';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit User';
$mod_slug = 'users';

// Include header and navigation
include 'header.php';
include 'nav.php';
?>

<!-- Main content -->
<main class="container mx-auto p-4 pt-6 md:p-6 lg:p-8">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>

    <!-- Form -->
    <form id="edit-user-form" class="bg-white rounded shadow-md p-4">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $data['name'] ?>">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
            <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $data['email'] ?>">
        </div>
        <div class="mb-4">
            <label for="role" class="block text-gray-700 text-sm font-bold mb-2">Role:</label>
            <select id="role" name="role" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="admin" <?= $data['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="moderator" <?= $data['role'] == 'moderator' ? 'selected' : '' ?>>Moderator</option>
                <option value="user" <?= $data['role'] == 'user' ? 'selected' : '' ?>>User</option>
            </select>
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update User</button>
    </form>
</main>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-ajaxy@2.6.1/jquery.ajaxy.min.js"></script>
<script>
    $(document).ready(function() {
        // Fetch existing record details via GET
        $.ajax({
            type: 'GET',
            url: '../backend/users.php?id=' + <?= $id ?>,
            dataType: 'json',
            success: function(data) {
                // Populate form fields
                $('#name').val(data.name);
                $('#email').val(data.email);
                $('#role').val(data.role);
            }
        });

        // Handle form submission
        $('#edit-user-form').ajaxForm({
            type: 'PUT',
            url: '../backend/users.php',
            data: {
                id: <?= $id ?>,
                name: $('#name').val(),
                email: $('#email').val(),
                role: $('#role').val()
            },
            success: function() {
                // Redirect to list page
                window.location.href = 'list_' + '<?= $mod_slug ?>' + '.php';
            }
        });
    });
</script>

<!-- Footer -->
<?php include 'footer.php'; ?>


**users.php (backend)**

<?php
// Connect to database
$conn = new PDO('mysql:host=localhost;dbname=database', 'username', 'password');

// Get user ID from URL
$id = $_GET['id'];

// Fetch existing record details
$stmt = $conn->prepare('SELECT * FROM users WHERE id = :id');
$stmt->bindParam(':id', $id);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Output JSON data
header('Content-Type: application/json');
echo json_encode($data);
?>


**header.php, nav.php, footer.php (header, navigation, and footer templates)**

<!-- header.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-slate-900 text-white p-4">
        <nav class="container mx-auto flex justify-between">
            <h1 class="text-3xl font-bold"><?= $page_title ?></h1>
            <ul class="flex items-center space-x-4">
                <li><a href="login.php" class="text-gray-300 hover:text-white">Login</a></li>
                <li><a href="register.php" class="text-gray-300 hover:text-white">Register</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
    <footer class="bg-slate-900 text-white p-4">
        &copy; <?= date('Y') ?> <?= $page_title ?>
    </footer>
</body>
</html>

<!-- nav.php -->
<nav class="bg-slate-900 text-white p-4">
    <ul class="container mx-auto flex justify-between">
        <li><a href="list_users.php" class="text-gray-300 hover:text-white">Users</a></li>
        <li><a href="list_posts.php" class="text-gray-300 hover:text-white">Posts</a></li>
    </ul>
</nav>

<!-- footer.php -->
<footer class="bg-slate-900 text-white p-4">
    &copy; <?= date('Y') ?> <?= $page_title ?>
</footer>