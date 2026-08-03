**create_roles.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header
include_once 'header.php';

// Include navigation
include_once 'navigation.php';

// Include form
include_once 'create_roles_form.php';

// Include footer
include_once 'footer.php';
?>


**create_roles_form.php**

<?php
// Include form header
include_once 'form_header.php';
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Create Role</h2>
    <form id="create-role-form" class="space-y-6">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
            <input type="text" id="name" name="name" autocomplete="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
            <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
        </div>
        <div>
            <label for="permissions" class="block text-sm font-medium text-slate-900">Permissions</label>
            <select id="permissions" name="permissions[]" multiple class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <?php
                // Get permissions from database
                $permissions = array('read', 'write', 'delete');
                foreach ($permissions as $permission) {
                    echo '<option value="' . $permission . '">' . $permission . '</option>';
                }
                ?>
            </select>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Create Role</button>
    </form>
</div>

<?php
// Include form footer
include_once 'form_footer.php';
?>


**form_header.php**

<div class="bg-slate-900 py-4">
    <h1 class="text-lg font-bold text-white">Create Role</h1>
</div>


**form_footer.php**

<div class="bg-slate-900 py-4">
    <p class="text-sm text-white">Already have an account? <a href="list_roles.php" class="text-indigo-500 hover:text-indigo-700">Back to Roles</a></p>
</div>


**script.js**
javascript
$(document).ready(function() {
    $('#create-role-form').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: '../backend/roles.php',
            data: $(this).serialize(),
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_roles.php';
                } else {
                    alert('Error creating role');
                }
            }
        });
    });
});


**roles.php (backend)**

<?php
// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Get form data
$name = $_POST['name'];
$description = $_POST['description'];
$permissions = $_POST['permissions'];

// Create role
$query = "INSERT INTO roles (name, description, permissions) VALUES ('$name', '$description', '" . implode(',', $permissions) . "')";
$result = mysqli_query($conn, $query);

// Check if role was created
if ($result) {
    echo 'success';
} else {
    echo 'Error creating role';
}

// Close connection
mysqli_close($conn);
?>