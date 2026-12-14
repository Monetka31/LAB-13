<?php
// routes/web.php — таблица маршрутов: «какой адрес — какой контроллер и метод».
// Переменная $router создаётся в public/index.php. Все маршруты готовы.

use App\Controllers\Api\AuthController;
use App\Controllers\Api\DebugController;
use App\Controllers\Api\EventApiController;
use App\Controllers\Api\NotificationApiController;
use App\Controllers\Api\WorkplaceApiController;
use App\Controllers\Api\ReportApiController;
use App\Controllers\Api\SearchApiController;
use App\Controllers\Api\BookingApiController;
use App\Controllers\Api\UserApiController;
use App\Controllers\HomeController;

$router->get('/', [HomeController::class, 'index']);       // главная отправляет в клиентское приложение /client/

// ---------- Вход и выход ----------
$router->post('/api/auth/login', [AuthController::class, 'login']);     // единственный адрес API без входа
$router->get('/api/auth/me', [AuthController::class, 'me']);
$router->post('/api/auth/logout', [AuthController::class, 'logout']);

// ---------- REST API ----------
$router->get('/api/bookings', [BookingApiController::class, 'index']);
$router->post('/api/bookings', [BookingApiController::class, 'store']);
$router->get('/api/bookings/{id}', [BookingApiController::class, 'show']);
$router->put('/api/bookings/{id}', [BookingApiController::class, 'update']);
$router->patch('/api/bookings/{id}', [BookingApiController::class, 'update']);
$router->delete('/api/bookings/{id}', [BookingApiController::class, 'destroy']);

$router->get('/api/workplaces', [WorkplaceApiController::class, 'index']);
$router->post('/api/workplaces', [WorkplaceApiController::class, 'store']);
$router->get('/api/workplaces/{id}', [WorkplaceApiController::class, 'show']);
$router->put('/api/workplaces/{id}', [WorkplaceApiController::class, 'update']);
$router->patch('/api/workplaces/{id}', [WorkplaceApiController::class, 'update']);
$router->delete('/api/workplaces/{id}', [WorkplaceApiController::class, 'destroy']);
$router->get('/api/workplaces/{id}/bookings', [WorkplaceApiController::class, 'bookings']);

$router->get('/api/reports/summary', [ReportApiController::class, 'summary']);          // этот маршрут должен стоять выше /api/reports/{id}
$router->post('/api/reports', [ReportApiController::class, 'create']);                  // заказать отчёт (строится в фоне, ответ 202)
$router->get('/api/reports/{id}', [ReportApiController::class, 'show']);                // состояние заявки на отчёт
$router->get('/api/reports/{id}/download', [ReportApiController::class, 'download']);   // скачать готовый файл

$router->get('/api/notifications', [NotificationApiController::class, 'index']);        // уведомления вошедшего участника

$router->get('/api/users', [UserApiController::class, 'index']);
$router->post('/api/users', [UserApiController::class, 'store']);
$router->get('/api/users/{id}', [UserApiController::class, 'show']);
$router->put('/api/users/{id}', [UserApiController::class, 'update']);
$router->patch('/api/users/{id}', [UserApiController::class, 'update']);
$router->delete('/api/users/{id}', [UserApiController::class, 'destroy']);

// ---------- Журнал событий (лабораторная работа №12) ----------
$router->get('/api/events', [EventApiController::class, 'index']);              // просмотр журнала (только руководитель)
$router->get('/api/debug/error', [DebugController::class, 'error']);            // учебная ошибка для проверки журнала (только при debug)

// ---------- Полнотекстовый поиск (лабораторная работа №13) ----------
$router->get('/api/search', [SearchApiController::class, 'index']);            // поиск по задачам в OpenSearch
