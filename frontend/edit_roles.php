**edit_roles.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get role ID from URL
$id = $_GET['id'];

// Fetch existing role details
$role = json_decode(file_get_contents('../backend/roles.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Role</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Edit Role</h2>
        <form id="edit-role-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold text-slate-900">Name</label>
                <input type="text" id="name" name="name" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $role['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold text-slate-900">Description</label>
                <textarea id="description" name="description" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?= $role['description'] ?></textarea>
            </div>
            <button type="submit" class="w-full p-2 text-sm text-white bg-indigo-500 hover:bg-indigo-700 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">Save Changes</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-role-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/roles.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_roles.php';
                        } else {
                            alert('Error updating role');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**roles.php (backend)**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get role ID from URL
$id = $_GET['id'];

// Fetch existing role details
$role = get_role($id);

// Return JSON response
echo json_encode($role);

function get_role($id) {
    // Database connection code here
    // Return role details as an array
}


**Note:** This code assumes you have a `get_role` function in your `roles.php` file that retrieves the role details from your database. You'll need to implement this function according to your database schema.