<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Controllers\CustomersController;
use App\Models\Customer;

class TestCustomers extends TestCase
{
    private $customersController;
    private $mockPdo;

    protected function setUp(): void
    {
        $this->mockPdo = $this->createMock(\PDO::class);
        $this->customersController = new CustomersController($this->mockPdo);
    }

    public function testGetCustomers()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $this->mockPdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM customers')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->customersController->getCustomers($request, $response);
    }

    public function testGetCustomerById()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM customers WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->customersController->getCustomerById($request, $response);
    }

    public function testCreateCustomer()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'John Doe', 'email' => 'john@example.com']);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO customers (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->customersController->createCustomer($request, $response);
    }

    public function testUpdateCustomer()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Jane Doe', 'email' => 'jane@example.com']);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE customers SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->customersController->updateCustomer($request, $response);
    }

    public function testDeleteCustomer()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM customers WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->customersController->deleteCustomer($request, $response);
    }
}