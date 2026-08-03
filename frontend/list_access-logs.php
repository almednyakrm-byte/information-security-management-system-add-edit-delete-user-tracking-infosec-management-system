**list_access-logs.php**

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
    <title>Access Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B7280;
        }
    </style>
</head>
<body class="bg-slate-900 text-indigo-500">
    <header class="p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-2">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-lg font-bold">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Access Logs</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_access-logs.php'">Add New Item</button>
        <div class="flex justify-between mt-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:border-gray-600" placeholder="Search...">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">Search</button>
        </div>
        <table class="w-full mt-4">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Username</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $record['id']; ?></td>
                        <td class="px-4 py-2"><?php echo $record['username']; ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_access-logs.php?id=<?php echo $record['id']; ?>" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(<?php echo $record['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        function fetchRecords() {
            return fetch('../backend/access-logs.php')
                .then(response => response.json())
                .then(data => data.records);
        }

        function searchRecords() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetchRecords().then(records => {
                    const filteredRecords = records.filter(record => record.username.includes(searchQuery));
                    renderRecords(filteredRecords);
                });
            } else {
                fetchRecords().then(records => renderRecords(records));
            }
        }

        function renderRecords(records) {
            const recordsElement = document.getElementById('records');
            recordsElement.innerHTML = '';
            records.forEach(record => {
                const recordElement = document.createElement('tr');
                recordElement.innerHTML = `
                    <td class="px-4 py-2">${record.id}</td>
                    <td class="px-4 py-2">${record.username}</td>
                    <td class="px-4 py-2">
                        <a href="edit_access-logs.php?id=${record.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                        <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">Delete</button>
                    </td>
                `;
                recordsElement.appendChild(recordElement);
            });
        }

        function deleteRecord(id) {
            fetch(`../backend/access-logs.php?action=delete&id=${id}`, { method: 'DELETE' })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        fetchRecords().then(records => renderRecords(records));
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => console.error(error));
        }
    </script>
</body>
</html>

<?php
function fetchRecords() {
    $records = [];
    // Fetch records from backend
    $response = file_get_contents('../backend/access-logs.php');
    $data = json_decode($response, true);
    $records = $data['records'];
    return $records;
}
?>


**access-logs.php (backend)**

<?php
// Fetch records from database
$records = [];
$records = [
    ['id' => 1, 'username' => 'john'],
    ['id' => 2, 'username' => 'jane'],
    ['id' => 3, 'username' => 'bob'],
];

// Output records as JSON
header('Content-Type: application/json');
echo json_encode(['records' => $records]);
?>


**create_access-logs.php**

<?php
// Create new record
$record = [];
$record['username'] = $_POST['username'];
$record['action'] = $_POST['action'];

// Output record as JSON
header('Content-Type: application/json');
echo json_encode($record);
?>


**edit_access-logs.php**

<?php
// Edit existing record
$record = [];
$record['id'] = $_GET['id'];
$record['username'] = $_POST['username'];
$record['action'] = $_POST['action'];

// Output record as JSON
header('Content-Type: application/json');
echo json_encode($record);
?>


**delete_access-logs.php**

<?php
// Delete existing record
$record = [];
$record['id'] = $_GET['id'];

// Output record as JSON
header('Content-Type: application/json');
echo json_encode(['success' => true]);
?>