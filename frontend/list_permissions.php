**list_permissions.php**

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
    <title>Permissions</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4">
        <header class="bg-indigo-500 p-4 rounded-t-lg">
            <nav class="flex justify-between">
                <a href="index.php" class="text-white hover:text-indigo-400">Back to Index</a>
                <div class="flex items-center">
                    <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?></span>
                    <button class="bg-indigo-500 hover:bg-indigo-400 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">Logout</button>
                </div>
            </nav>
        </header>
        <main class="p-4">
            <h2 class="text-white text-2xl mb-4">Permissions</h2>
            <div class="flex justify-between mb-4">
                <button class="bg-indigo-500 hover:bg-indigo-400 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_permissions.php'">Add New Item</button>
                <input type="search" id="search" class="bg-gray-200 rounded w-full py-2 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Search...">
            </div>
            <table class="w-full border-collapse border border-slate-500">
                <thead>
                    <tr>
                        <th class="border border-slate-500 p-2">ID</th>
                        <th class="border border-slate-500 p-2">Name</th>
                        <th class="border border-slate-500 p-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be fetched from backend using AJAX -->
                </tbody>
            </table>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');

        searchInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const records = Array.from(recordsTable.children);
            records.forEach(record => {
                const text = record.textContent.toLowerCase();
                if (text.includes(searchValue)) {
                    record.style.display = 'table-row';
                } else {
                    record.style.display = 'none';
                }
            });
        });

        fetch('../backend/permissions.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-slate-500 p-2">${record.id}</td>
                        <td class="border border-slate-500 p-2">${record.name}</td>
                        <td class="border border-slate-500 p-2">
                            <a href="edit_permissions.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-400">Edit</a>
                            <button class="text-red-500 hover:text-red-400" onclick="deleteRecord(${record.id})">Delete</button>
                        </td>
                    `;
                    recordsTable.appendChild(row);
                });
            })
            .catch(error => console.error(error));

        function deleteRecord(id) {
            fetch(`../backend/permissions.php?delete=${id}`, { method: 'DELETE' })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting record!');
                    }
                })
                .catch(error => console.error(error));
        }
    </script>
</body>
</html>

**permissions.php (backend)**

<?php
// Database connection code here
// ...

// Fetch all records
$records = array();
$query = "SELECT * FROM permissions";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}

// Delete record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM permissions WHERE id = '$id'";
    mysqli_query($conn, $query);
    echo json_encode(array('success' => true));
} else {
    echo json_encode($records);
}
?>