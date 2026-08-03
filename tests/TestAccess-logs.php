<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\AccessLogsController;
use App\Repository\AccessLogsRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestAccessLogs extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(AccessLogsRepository::class);
        $this->controller = new AccessLogsController($this->repository);
    }

    public function testGetAccessLogs()
    {
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn([
                ['id' => 1, 'user_id' => 1, 'action' => 'login'],
                ['id' => 2, 'user_id' => 2, 'action' => 'logout']
            ]);

        $response = $this->controller->getAccessLogs();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'user_id' => 1, 'action' => 'login'],
            ['id' => 2, 'user_id' => 2, 'action' => 'logout']
        ], $response->getBody()->getContents());
    }

    public function testCreateAccessLog()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO access_logs (user_id, action) VALUES (:user_id, :action)');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['user_id' => 1, 'action' => 'login']);

        $response = $this->controller->createAccessLog(['user_id' => 1, 'action' => 'login']);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateAccessLog()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE access_logs SET user_id = :user_id, action = :action WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['user_id' => 1, 'action' => 'login', 'id' => 1]);

        $response = $this->controller->updateAccessLog(1, ['user_id' => 1, 'action' => 'login']);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteAccessLog()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM access_logs WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $response = $this->controller->deleteAccessLog(1);
        $this->assertEquals(204, $response->getStatusCode());
    }
}



// AccessLogsController.php
namespace App\Controller;

use App\Repository\AccessLogsRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class AccessLogsController
{
    private $repository;

    public function __construct(AccessLogsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAccessLogs(): Response
    {
        $accessLogs = $this->repository->getAll();
        return new JsonResponse($accessLogs);
    }

    public function createAccessLog(Request $request): Response
    {
        $this->pdo->prepare('INSERT INTO access_logs (user_id, action) VALUES (:user_id, :action)')->execute($request->request->all());
        return new JsonResponse(null, 201);
    }

    public function updateAccessLog(int $id, Request $request): Response
    {
        $this->pdo->prepare('UPDATE access_logs SET user_id = :user_id, action = :action WHERE id = :id')->execute($request->request->all());
        return new JsonResponse(null, 200);
    }

    public function deleteAccessLog(int $id): Response
    {
        $this->pdo->prepare('DELETE FROM access_logs WHERE id = :id')->execute(['id' => $id]);
        return new JsonResponse(null, 204);
    }
}