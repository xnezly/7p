<?php

namespace Src\Controllers;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\PhpRenderer;
use Src\Services\CartServices;

class HomeController extends Controller
{
    public function __construct(
        PhpRenderer $renderer,
        private CartServices $cartService
    )
    {
        parent::__construct($renderer);
    }

    public function index(RequestInterface $request, ResponseInterface $response)
    {
        $products = ORM::forTable('products')->findMany();
        $cartItems = $this->cartService->getGroupedCartItems();

        return $this->renderer->render($response, 'products/index.php', [
            'products' => $products,
            'cartItems' => $cartItems
        ]);
    }

    public function show(RequestInterface $request, ResponseInterface $response, array $args)
    {
        $product = ORM::forTable('products')->findOne($args['id']);
        return $this->renderer->render($response, 'products/show.php', [
            'product' => $product
        ]);
    }

    public function cart(RequestInterface $request, ResponseInterface $response, array $args)
    {
        $cartItems = ORM::forTable('cart_items')
            ->select('products.name', 'product_name')
            ->select('products.price', 'product_price')
            ->select('count')
            ->leftOuterJoin('products', ['products.id', '=', 'cart_items.product_id'])
            ->where('cart_id', $args['cartId'])
            ->findMany();

        $totalAmount = $this->cartService->getCartTotal($args['cartId']);

        return $this->renderer->render($response, 'products/cart.php', [
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount
        ]);
    }

    public function logout(RequestInterface $request, ResponseInterface $response)
    {
        session_unset();
        $cartId = $this->cartService->getCartId();
        setcookie('cart_id', $cartId, time() - 60 * 60 * 24 * 31, '/');
        return $response->withHeader('Location', '/products')->withStatus(302);
    }

}