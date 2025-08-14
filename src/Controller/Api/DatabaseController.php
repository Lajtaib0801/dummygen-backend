<?php

namespace App\Controller\Api;

use Doctrine\DBAL\DriverManager;
use MongoDB\Client;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Storage\Handler\MongoDbSessionHandler;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class DatabaseController extends AbstractController
{
    #[Route('/mysql', name: 'mysql_connect', methods: ['GET'])]
    public function mysql_connect(Request $request): JsonResponse
    {
        $connectionParams = [
            'dbname'   => $request->query->get('dbname', 'mysql'),
            'user'     => $request->query->get('user', 'root'),
            'password' => $request->query->get('password', ''),
            'host'     => $request->query->get('host', '127.0.0.1'),
            'driver'   => $request->query->get('driver', 'pdo_mysql'),
        ];

        try {
            $conn = DriverManager::getConnection($connectionParams);
            $conn->connect();

            return $this->json([
                'status'  => 'connected',
                'server'  => $conn->getDatabasePlatform()->getName(),
                'version' => $conn->fetchOne('SELECT VERSION()'),
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/mongodb', name: 'mongodb_connect', methods: ['GET'])]
    public function mongodb_connect(Request $request): JsonResponse
    {
        $connectionParams = [
            'dbname'   => $request->query->get('dbname', 'mysql'),
            'user'     => $request->query->get('user', 'root'),
            'password' => $request->query->get('password', ''),
            'host'     => $request->query->get('host', '127.0.0.1'),
            'driver'   => $request->query->get('driver', 'pdo_mysql'),
        ];

        try {
            $host = $request->query->get('host', 'localhost');
            $port = $request->query->get('port', '27017');
            $user = $request->query->get('user', null);
            $pass = $request->query->get('pass', null);
            $dbName = $request->query->get('db', 'test');

            $uri = 'mongodb://';

            if ($user && $pass) {
                $uri .= "{$user}:{$pass}@";
            }
            $uri .= "{$host}:{$port}";

            $client = new Client($uri);

            return $this->json(['status' => 'connected', 'databases' => $client->listDatabaseNames()]);
        } catch (\Exception $e) {
            return $this->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
