<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class TestProducts extends TestCase
{
    private $pdo;
    private $request;
    private $response;
    private $stream;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->stream = $this->createMock(StreamInterface::class);
    }

    public function testGetProducts()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products')
            ->willReturn($this->createMock(\PDOStatement::class));

        $productsModule = new ProductsModule($this->pdo);
        $response = $productsModule->getProducts($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testGetProductById()
    {
        $productId = 1;
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($productId);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM products WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $productsModule = new ProductsModule($this->pdo);
        $response = $productsModule->getProductById($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testCreateProduct()
    {
        $data = [
            'name' => 'Test Product',
            'description' => 'Test product description',
            'price' => 10.99,
        ];

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO products (name, description, price) VALUES (:name, :description, :price)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $productsModule = new ProductsModule($this->pdo);
        $response = $productsModule->createProduct($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testUpdateProduct()
    {
        $productId = 1;
        $data = [
            'name' => 'Updated Test Product',
            'description' => 'Updated test product description',
            'price' => 12.99,
        ];

        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($productId);

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE products SET name = :name, description = :description, price = :price WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $productsModule = new ProductsModule($this->pdo);
        $response = $productsModule->updateProduct($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testDeleteProduct()
    {
        $productId = 1;

        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($productId);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM products WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $productsModule = new ProductsModule($this->pdo);
        $response = $productsModule->deleteProduct($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
    }
}