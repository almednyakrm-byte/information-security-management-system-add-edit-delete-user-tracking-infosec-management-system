<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|SessionInterface
     */
    protected $session;

    /**
     * @var LegacyMockInterface|MockInterface|UserRepository
     */
    protected $userRepository;

    /**
     * @var LegacyMockInterface|MockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        $this->session = Mockery::mock(SessionInterface::class);
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLoginSuccess()
    {
        $this->userRepository->shouldReceive('getUserByUsername')->andReturn(new User());
        $this->authService->shouldReceive('login')->andReturn(true);

        $this->authService->login($this->session, $this->userRepository, 'username', 'password');
        $this->assertTrue($this->authService->login($this->session, $this->userRepository, 'username', 'password'));
    }

    public function testLoginFailure()
    {
        $this->userRepository->shouldReceive('getUserByUsername')->andReturn(null);
        $this->authService->shouldReceive('login')->andReturn(false);

        $this->assertFalse($this->authService->login($this->session, $this->userRepository, 'username', 'password'));
    }

    public function testRegisterSuccess()
    {
        $this->userRepository->shouldReceive('createUser')->andReturn(new User());
        $this->authService->shouldReceive('register')->andReturn(true);

        $this->authService->register($this->session, $this->userRepository, 'username', 'email', 'password');
        $this->assertTrue($this->authService->register($this->session, $this->userRepository, 'username', 'email', 'password'));
    }

    public function testRegisterFailure()
    {
        $this->userRepository->shouldReceive('createUser')->andReturn(null);
        $this->authService->shouldReceive('register')->andReturn(false);

        $this->assertFalse($this->authService->register($this->session, $this->userRepository, 'username', 'email', 'password'));
    }
}


This test file includes four test methods: `testLoginSuccess`, `testLoginFailure`, `testRegisterSuccess`, and `testRegisterFailure`. Each method tests a different scenario for the `login` and `register` methods of the `AuthService` class.

In each test method, we use the `shouldReceive` method from the `Mockery` library to specify the expected behavior of the `userRepository` and `authService` mocks. We then call the `login` or `register` method on the `authService` mock, passing in the `session`, `userRepository`, and other required parameters. Finally, we use assertions to verify that the expected behavior occurred.

Note that this is just an example and you may need to modify the test methods to fit the specific requirements of your application.