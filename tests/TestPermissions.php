<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestPermissions extends TestCase
{
    private $pdo;
    private $permissionsController;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->permissionsController = new PermissionsController($this->pdo);
    }

    public function testGetPermissions()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Permission 1'],
                ['id' => 2, 'name' => 'Permission 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM permissions')
            ->willReturn($stmt);

        $response = $this->permissionsController->getPermissions();
        $this->assertIsArray($response);
        $this->assertCount(2, $response);
    }

    public function testCreatePermission()
    {
        $data = ['name' => 'New Permission'];
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO permissions (name) VALUES (:name)')
            ->willReturn($stmt);

        $response = $this->permissionsController->createPermission($data);
        $this->assertIsArray($response);
        $this->assertArrayHasKey('id', $response);
        $this->assertArrayHasKey('name', $response);
    }

    public function testUpdatePermission()
    {
        $id = 1;
        $data = ['name' => 'Updated Permission'];
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE permissions SET name = :name WHERE id = :id')
            ->willReturn($stmt);

        $response = $this->permissionsController->updatePermission($id, $data);
        $this->assertIsArray($response);
        $this->assertArrayHasKey('id', $response);
        $this->assertArrayHasKey('name', $response);
    }

    public function testDeletePermission()
    {
        $id = 1;
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => $id]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM permissions WHERE id = :id')
            ->willReturn($stmt);

        $response = $this->permissionsController->deletePermission($id);
        $this->assertTrue($response);
    }
}

class PermissionsController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getPermissions()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM permissions');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createPermission(array $data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO permissions (name) VALUES (:name)');
        $stmt->execute($data);
        return ['id' => $this->pdo->lastInsertId(), 'name' => $data['name']];
    }

    public function updatePermission(int $id, array $data)
    {
        $stmt = $this->pdo->prepare('UPDATE permissions SET name = :name WHERE id = :id');
        $data['id'] = $id;
        $stmt->execute($data);
        return ['id' => $id, 'name' => $data['name']];
    }

    public function deletePermission(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM permissions WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return true;
    }
}