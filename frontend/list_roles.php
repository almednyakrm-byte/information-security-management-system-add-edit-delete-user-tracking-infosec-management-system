**list_roles.php**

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
    <title>Roles Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1d23;
        }
        .text-indigo-500 {
            color: #6b7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4">
        <header class="bg-slate-900 py-4">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-indigo-500 hover:text-white">Back to Index</a>
                <div class="flex items-center">
                    <span class="text-indigo-500 mr-2">Hello, <?= $_SESSION['username'] ?></span>
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">Logout</button>
                </div>
            </nav>
        </header>
        <main class="bg-slate-900 py-4">
            <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
                <h2 class="text-lg font-bold mb-4">Roles Management</h2>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_roles.php'">Add New Item</button>
                <div class="mt-4">
                    <input type="search" id="search" class="w-full p-2 mb-2 border border-gray-300 rounded" placeholder="Search...">
                </div>
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Name</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="roles-list">
                        <!-- List of roles will be populated here -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const rolesList = document.getElementById('roles-list');

        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const roles = Array.from(rolesList.children);
            roles.forEach((role, index) => {
                const roleName = role.cells[1].textContent.toLowerCase();
                if (roleName.includes(searchQuery)) {
                    role.style.display = 'table-row';
                } else {
                    role.style.display = 'none';
                }
            });
        });

        async function fetchRoles() {
            try {
                const response = await fetch('../backend/roles.php', { method: 'GET' });
                const data = await response.json();
                const rolesHtml = data.map((role) => {
                    return `
                        <tr>
                            <td class="px-4 py-2">${role.id}</td>
                            <td class="px-4 py-2">${role.name}</td>
                            <td class="px-4 py-2">
                                <a href="edit_roles.php?id=${role.id}" class="text-indigo-500 hover:text-white">Edit</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRole(${role.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                }).join('');
                rolesList.innerHTML = rolesHtml;
            } catch (error) {
                console.error(error);
            }
        }

        async function deleteRole(id) {
            try {
                const response = await fetch('../backend/roles.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                if (response.ok) {
                    fetchRoles();
                } else {
                    console.error('Error deleting role');
                }
            } catch (error) {
                console.error(error);
            }
        }

        fetchRoles();
    </script>
</body>
</html>


**roles.php (backend)**

<?php
// Database connection code
// ...

// Fetch all roles
$roles = [];
$stmt = $db->prepare('SELECT * FROM roles');
$stmt->execute();
while ($row = $stmt->fetch()) {
    $roles[] = [
        'id' => $row['id'],
        'name' => $row['name'],
    ];
}

// Output JSON data
header('Content-Type: application/json');
echo json_encode($roles);


**delete.php (backend)**

<?php
// Database connection code
// ...

// Delete role
$id = $_POST['id'];
$stmt = $db->prepare('DELETE FROM roles WHERE id = :id');
$stmt->bindParam(':id', $id);
$stmt->execute();

// Output success message
echo 'Role deleted successfully';