# نظام إدارة أمان المعلومات (إضافة، تعديل، حذف، تتبع المستخدمين)

## Overview & Project Purpose
نظام إدارة أمان المعلومات هو تطبيق يهدف إلى توفير إدارة أمان المعلومات بشكل فعال. يتيح للمستخدمين إضافة، تعديل، حذف وتتبع المستخدمين بشكل آمن. هذا التطبيق مصمم لتحسين إدارة الأمان في المنظمات.

## Project Structure Mapping

.
├── docker-compose.yml
├── .env
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── user.py
│   │   └── role.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── user_routes.py
│   │   └── role_routes.py
│   ├── schema
│   │   ├── __init__.py
│   │   ├── user_schema.py
│   │   └── role_schema.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── user_service.py
│   │   └── role_service.py
│   ├── utils
│   │   ├── __init__.py
│   │   └── auth.py
│   └── main.py
├── requirements.txt
└── README.md


## Step-by-Step Instructions for Running the Environment
### 1. Clone the Repository
bash
git clone https://github.com/your-username/your-repo-name.git


### 2. Install Dependencies
bash
pip install -r requirements.txt


### 3. Create a .env File
makefile
DB_HOST=localhost
DB_PORT=5432
DB_USER=postgres
DB_PASSWORD=postgres
DB_NAME=information_security


### 4. Run the Environment using Docker-compose
bash
docker-compose up


### 5. Access the Application
bash
http://localhost:5000


## Modules, Tables, and Roles
### Modules
- **User Module**: يتيح للمستخدمين إضافة، تعديل، حذف وتتبع المستخدمين.
- **Role Module**: يتيح للمستخدمين إضافة، تعديل، حذف وتتبع الأدوار.

### Tables
- **users**: يحتفظ بتاريخ إضافة، تعديل، حذف وتتبع المستخدمين.
- **roles**: يحتفظ بتاريخ إضافة، تعديل، حذف وتتبع الأدوار.

### Roles
- **admin**: يمتلك جميع الصلاحيات.
- **moderator**: يمتلك صلاحيات إضافة، تعديل، حذف وتتبع المستخدمين.
- **user**: يمتلك صلاحيات إضافة، تعديل، حذف وتتبع المستخدمين.

## Contact Developer Details
- **Developer Name**: [Your Name]
- **Email**: [your-email@example.com](mailto:your-email@example.com)
- **Phone**: [Your Phone Number]
- **GitHub**: [Your GitHub Profile](https://github.com/your-username)

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
