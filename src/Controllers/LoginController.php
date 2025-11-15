<?php

namespace Src\Controllers;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\PhpRenderer;
use Src\Services\CartServices;

class LoginController extends Controller
{
    public function __construct(PhpRenderer $renderer, protected CartServices $cartServices)
    {
        parent::__construct($renderer);
    }

    public function setLayout(): void
    {

    }
    public function loginPage(RequestInterface $request, ResponseInterface $response)
    {
        return $this->renderer->render($response, '/auth/login.php');
    }

    public  function login(RequestInterface $request, ResponseInterface $response)
    {
        $login = $request->getParsedBody()['login'];
        $password = $request->getParsedBody()['password'];

        $user = \ORM::forTable('users')->where('login', $login)->findOne();

        if (!$user) {
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        if ($user['password'] !== $password) {
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        $_SESSION['user_id'] = $user['id'];
        $cartId = $this->cartServices->getCartId();
        \ORM::forTable('carts')->findOne($cartId)->set([
            'user_id' => $user['id'],
        ])->save();

        return $response
            ->withHeader('Location', '/products')
            ->withStatus(302);
    }
}