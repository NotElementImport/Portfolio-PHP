<?php

use App\Handlers\API\Auth\AuthLoginHandleAPI;
use App\Handlers\API\Auth\AuthLogoutHandleAPI;
use App\Handlers\API\Auth\AuthRefreshHandleAPI;
use App\Handlers\API\Auth\AuthRegisterHandleAPI;
use App\Handlers\API\Comment\CommentCreateHandleAPI;
use App\Handlers\API\Comment\CommentDeleteHandleAPI;
use App\Handlers\API\Comment\CommentListHandleAPI;
use App\Handlers\API\Comment\CommentListMyHandleAPI;
use App\Handlers\API\Comment\CommentUpdateHandleAPI;
use App\Handlers\API\Post\PostCreateHandleAPI;
use App\Handlers\API\Post\PostDeleteHandleAPI;
use App\Handlers\API\Post\PostGetHandleAPI;
use App\Handlers\API\Post\PostListHandleAPI;
use App\Handlers\API\Post\PostListMyHandleAPI;
use App\Handlers\API\Post\PostUpdateHandleAPI;
use App\Handlers\Middleware\AuthMiddleware;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function(App $app) {
    $app->options('/{routes:.+}', fn($req, $res) => $res);

    $app->group('/api/v1', function (RouteCollectorProxy $app) {

        // Auth
        $app->post('/auth/login',    AuthLoginHandleAPI::class);
        $app->post('/auth/register', AuthRegisterHandleAPI::class);
        $app->post('/auth/refresh',  AuthRefreshHandleAPI::class);
        $app->post('/auth/logout',   AuthLogoutHandleAPI::class)->add(AuthMiddleware::class);

        // Posts
        $app->get('/posts',          PostListHandleAPI::class);
        $app->get('/posts/my',       PostListMyHandleAPI::class)->add(AuthMiddleware::class);
        $app->get('/posts/{id}',     PostGetHandleAPI::class);

        $app->group('', function (RouteCollectorProxy $app) {
            $app->post('/posts',         PostCreateHandleAPI::class);
            $app->put('/posts/{id}',     PostUpdateHandleAPI::class);
            $app->delete('/posts/{id}',  PostDeleteHandleAPI::class);
        })->add(AuthMiddleware::class);

        // Comments
        $app->get('/posts/{id}/comments', CommentListHandleAPI::class);
        $app->get('/comments/my',         CommentListMyHandleAPI::class)->add(AuthMiddleware::class);

        $app->group('', function (RouteCollectorProxy $app) {
            $app->post('/posts/{id}/comments', CommentCreateHandleAPI::class);
            $app->put('/comments/{id}',        CommentUpdateHandleAPI::class);
            $app->delete('/comments/{id}',     CommentDeleteHandleAPI::class);
        })->add(AuthMiddleware::class);
    });
};
