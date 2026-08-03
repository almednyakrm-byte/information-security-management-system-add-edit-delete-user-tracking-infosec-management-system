**create_permissions.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';

// Include form script
require_once 'form_script.php';

?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Create Permission</h2>
        <form id="create-permission-form" class="space-y-4">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="name" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">Name</label>
                    <input type="text" id="name" name="name" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" placeholder="Permission Name">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="description" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">Description</label>
                    <textarea id="description" name="description" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" placeholder="Permission Description"></textarea>
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="module" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">Module</label>
                    <select id="module" name="module" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value="">Select Module</option>
                        <?php
                        // Get modules from database
                        $modules = get_modules();
                        foreach ($modules as $module) {
                            echo '<option value="' . $module['id'] . '">' . $module['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="action" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">Action</label>
                    <select id="action" name="action" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value="">Select Action</option>
                        <?php
                        // Get actions from database
                        $actions = get_actions();
                        foreach ($actions as $action) {
                            echo '<option value="' . $action['id'] . '">' . $action['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Permission</button>
        </form>
    </div>
</div>

<?php
// Include footer
require_once 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-permission-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/permissions.php',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = 'list_permissions.php';
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error creating permission: ' + error);
                }
            });
        });
    });
</script>


**form_script.php**

<?php
// Function to get modules from database
function get_modules() {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');
    if (!$conn) {
        die('Connection failed: ' . mysqli_connect_error());
    }

    // Query to get modules
    $query = "SELECT id, name FROM modules";
    $result = mysqli_query($conn, $query);

    // Fetch and return modules
    $modules = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $modules[] = $row;
    }
    mysqli_close($conn);
    return $modules;
}

// Function to get actions from database
function get_actions() {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');
    if (!$conn) {
        die('Connection failed: ' . mysqli_connect_error());
    }

    // Query to get actions
    $query = "SELECT id, name FROM actions";
    $result = mysqli_query($conn, $query);

    // Fetch and return actions
    $actions = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $actions[] = $row;
    }
    mysqli_close($conn);
    return $actions;
}
?>


**permissions.php (backend)**

<?php
// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Get form data
$name = $_POST['name'];
$description = $_POST['description'];
$module = $_POST['module'];
$action = $_POST['action'];

// Insert permission into database
$query = "INSERT INTO permissions (name, description, module_id, action_id) VALUES ('$name', '$description', '$module', '$action')";
$result = mysqli_query($conn, $query);

// Check if permission was created successfully
if ($result) {
    echo json_encode(array('success' => true, 'message' => 'Permission created successfully'));
} else {
    echo json_encode(array('success' => false, 'message' => 'Error creating permission'));
}

mysqli_close($conn);
?>