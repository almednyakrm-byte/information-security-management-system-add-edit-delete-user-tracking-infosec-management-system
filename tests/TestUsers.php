<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\UsersController;
use App\Repository\UserRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestUsers extends TestCase
{
    private $usersController;
    private $userRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->usersController = new UsersController($this->userRepository);
    }

    public function testGetUsers()
    {
        $users = [
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Doe'],
        ];

        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users')
            ->willReturn($this->createMock(PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('fetch')
            ->willReturnCallback(function ($statement) use ($users) {
                return $users[array_shift($users)];
            });

        $this->userRepository->expects($this->once())
            ->method('getAll')
            ->willReturn($users);

        $response = $this->usersController->getUsers($this->pdo);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode($users), $response->getBody()->getContents());
    }

    public function testCreateUser()
    {
        $user = ['name' => 'John Doe', 'email' => 'john@example.com'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $user['name'], 'email' => $user['email']]);

        $response = $this->usersController->createUser($this->pdo, $user);

        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateUser()
    {
        $user = ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE users SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $user['name'], 'email' => $user['email'], 'id' => $user['id']]);

        $response = $this->usersController->updateUser($this->pdo, $user['id'], $user);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteUser()
    {
        $user = ['id' => 1];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM users WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $user['id']]);

        $response = $this->usersController->deleteUser($this->pdo, $user['id']);

        $this->assertEquals(200, $response->getStatusCode());
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'users' module. It uses mocked PDO statements to simulate database interactions. The tests cover the following scenarios:

- `testGetUsers`: Tests the GET request to retrieve all users.
- `testCreateUser`: Tests the POST request to create a new user.
- `testUpdateUser`: Tests the PUT request to update an existing user.
- `testDeleteUser`: Tests the DELETE request to delete a user.

Note that this is a basic example and you may need to modify it to fit your specific use case. Additionally, you will need to implement the `UsersController` and `UserRepository` classes to make this test file work.