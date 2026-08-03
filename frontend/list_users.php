**list_users.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #1a1d23;
            color: #fff;
        }
        .table td {
            background-color: #f7f7f7;
        }
        .table td a {
            color: #1a1d23;
            text-decoration: none;
        }
        .table td a:hover {
            color: #ccc;
        }
        .search-bar {
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            width: 100%;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">Back to Dashboard</a>
        <span class="text-lg font-bold">Welcome, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php">Logout</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Users Management</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_users.php'">Add New User</button>
        <div class="search-bar">
            <input type="search" id="search-input" placeholder="Search users...">
            <button class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded" onclick="searchUsers()">Search</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="users-table">
                <!-- Users will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const usersTable = document.getElementById('users-table');

        async function searchUsers() {
            const searchQuery = searchInput.value.trim();
            if (searchQuery === '') {
                return;
            }
            try {
                const response = await fetch('../backend/users.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                });
                const data = await response.json();
                usersTable.innerHTML = '';
                data.forEach(user => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${user.id}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>
                            <a href="edit_users.php?id=${user.id}" class="text-indigo-500 hover:text-indigo-700">Edit</a>
                            <button class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteUser(${user.id})">Delete</button>
                        </td>
                    `;
                    usersTable.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        async function deleteUser(id) {
            if (confirm('Are you sure you want to delete this user?')) {
                try {
                    const response = await fetch('../backend/users.php', {
                        method: 'DELETE',
                        params: { id }
                    });
                    if (response.ok) {
                        searchUsers();
                    } else {
                        alert('Error deleting user');
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        }

        searchUsers();
    </script>
</body>
</html>


**users.php (backend)**

<?php
// Database connection
$db = new PDO('sqlite:users.db');

// Search query
$searchQuery = $_GET['search'] ?? '';

// SQL query
$query = "SELECT * FROM users";
if ($searchQuery) {
    $query .= " WHERE name LIKE :search OR email LIKE :search";
    $params = [':search' => '%' . $searchQuery . '%'];
} else {
    $params = [];
}

$stmt = $db->prepare($query);
$stmt->execute($params);

// Fetch data
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// JSON encode data
header('Content-Type: application/json');
echo json_encode($data);

$db = null;
?>


**create_users.php, edit_users.php, and logout.php are not included in this response as they are not part of the original request.**