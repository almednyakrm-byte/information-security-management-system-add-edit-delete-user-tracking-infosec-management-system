<?php
session_start();

// Check if user is authenticated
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
    <title>نظام إدارة أمان المعلومات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900">
        <h1 class="text-3xl text-white">نظام إدارة أمان المعلومات</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>

    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white mb-4">مرحباً</h2>
            <p class="text-white">إليك هذه الصفحة الرئيسية لمنظومة إدارة أمان المعلومات.</p>
        </div>
    </div>

    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white mb-4">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <!-- Overview stats will be fetched dynamically via Javascript API calls -->
                <div class="bg-white rounded-lg p-4 shadow-md">
                    <h3 class="text-lg text-gray-600 mb-2">إجمالي المستخدمين</h3>
                    <p class="text-3xl text-gray-900" id="total-users">0</p>
                </div>
                <div class="bg-white rounded-lg p-4 shadow-md">
                    <h3 class="text-lg text-gray-600 mb-2">إجمالي الدور</h3>
                    <p class="text-3xl text-gray-900" id="total-roles">0</p>
                </div>
                <div class="bg-white rounded-lg p-4 shadow-md">
                    <h3 class="text-lg text-gray-600 mb-2">إجمالي الصلاحيات</h3>
                    <p class="text-3xl text-gray-900" id="total-permissions">0</p>
                </div>
                <div class="bg-white rounded-lg p-4 shadow-md">
                    <h3 class="text-lg text-gray-600 mb-2">إجمالي سجلات الدخول</h3>
                    <p class="text-3xl text-gray-900" id="total-access-logs">0</p>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white mb-4">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="mb-2">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='users.php'">إدارة المستخدمين</button>
                </li>
                <li class="mb-2">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='roles.php'">إدارة الدور</button>
                </li>
                <li class="mb-2">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='permissions.php'">إدارة الصلاحيات</button>
                </li>
                <li class="mb-2">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='access-logs.php'">إدارة سجلات الدخول</button>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-users').textContent = data.total_users;
                document.getElementById('total-roles').textContent = data.total_roles;
                document.getElementById('total-permissions').textContent = data.total_permissions;
                document.getElementById('total-access-logs').textContent = data.total_access_logs;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: This code assumes that you have a PHP file named `api/stats.php` that returns a JSON object with the stats data. You'll need to create this file and implement the API call to fetch the stats data.