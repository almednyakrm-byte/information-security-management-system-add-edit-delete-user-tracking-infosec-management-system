<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\RolesController;
use App\Repository\RolesRepository;
use App\Entity\Role;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestRoles extends TestCase
{
    private $rolesController;
    private $rolesRepository;
    private $router;

    protected function setUp(): void
    {
        $this->rolesRepository = $this->createMock(RolesRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->rolesController = new RolesController($this->rolesRepository, $this->router);
    }

    public function testGetRoles()
    {
        $expectedRoles = [new Role(1, 'admin'), new Role(2, 'user')];
        $this->rolesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedRoles);

        $response = $this->rolesController->getRoles();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedRoles), $response->getContent());
    }

    public function testCreateRole()
    {
        $role = new Role(1, 'admin');
        $this->rolesRepository->expects($this->once())
            ->method('save')
            ->with($this->equalTo($role));

        $request = new Request();
        $request->request->set('name', 'admin');
        $response = $this->rolesController->createRole($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateRole()
    {
        $role = new Role(1, 'admin');
        $this->rolesRepository->expects($this->once())
            ->method('find')
            ->with($this->equalTo(1))
            ->willReturn($role);
        $this->rolesRepository->expects($this->once())
            ->method('save')
            ->with($this->equalTo($role));

        $request = new Request();
        $request->request->set('name', 'admin');
        $response = $this->rolesController->updateRole(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteRole()
    {
        $role = new Role(1, 'admin');
        $this->rolesRepository->expects($this->once())
            ->method('find')
            ->with($this->equalTo(1))
            ->willReturn($role);
        $this->rolesRepository->expects($this->once())
            ->method('remove')
            ->with($this->equalTo($role));

        $response = $this->rolesController->deleteRole(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the CRUD API operations for the 'roles' module. It uses mocked PDO statements to simulate database interactions. The tests verify the expected behavior for GET, POST, PUT, and DELETE requests.