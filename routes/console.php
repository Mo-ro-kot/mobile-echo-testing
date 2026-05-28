<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Str;
use App\Models\Album;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('releases:publish-scheduled', function () {
    $updated = Album::query()
        ->whereNotNull('scheduled_at')
        ->where('scheduled_at', '<=', now())
        ->whereIn('release_status', ['draft', 'pending_review'])
        ->update([
            'release_status' => 'published',
            'release_date' => now()->toDateString(),
            'scheduled_at' => null,
            'updated_at' => now(),
        ]);

    $this->info("Published {$updated} scheduled releases.");
})->purpose('Publish artist releases once scheduled_at is reached');

Schedule::command('releases:publish-scheduled')->everyMinute();

Artisan::command('swagger:sync-routes', function () {
    $routes = collect(Route::getRoutes())->values();
    $target = app_path('Swagger/GeneratedRoutes.php');

    $requestBodies = [
        'App\\Http\\Controllers\\Api\\AuthController@register' => [
            'kind' => 'json',
            'required' => ['name', 'email', 'password'],
            'properties' => [
                ['name' => 'name', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'email', 'type' => 'string', 'format' => 'email', 'maxLength' => 255],
                ['name' => 'password', 'type' => 'string', 'minLength' => 8],
            ],
        ],
        'App\\Http\\Controllers\\Api\\AuthController@login' => [
            'kind' => 'json',
            'required' => ['email', 'password'],
            'properties' => [
                ['name' => 'email', 'type' => 'string', 'format' => 'email'],
                ['name' => 'password', 'type' => 'string'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\AuthController@firebaseLogin' => [
            'kind' => 'json',
            'required' => ['email'],
            'properties' => [
                ['name' => 'email', 'type' => 'string', 'format' => 'email'],
                ['name' => 'name', 'type' => 'string', 'nullable' => true, 'maxLength' => 255],
                ['name' => 'firebase_uid', 'type' => 'string', 'nullable' => true, 'maxLength' => 255],
                ['name' => 'provider', 'type' => 'string', 'nullable' => true, 'maxLength' => 50],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ProfileController@update' => [
            'kind' => 'json',
            'required' => ['name', 'email'],
            'properties' => [
                ['name' => 'name', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'email', 'type' => 'string', 'format' => 'email', 'maxLength' => 255],
                ['name' => 'image_url', 'type' => 'string', 'nullable' => true, 'maxLength' => 2048],
            ],
        ],
        'App\\Http\\Controllers\\Api\\AlbumController@store' => [
            'kind' => 'json',
            'required' => ['title', 'artist'],
            'properties' => [
                ['name' => 'title', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'artist', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'release_date', 'type' => 'string', 'format' => 'date', 'nullable' => true],
                ['name' => 'description', 'type' => 'string', 'nullable' => true],
                ['name' => 'release_status', 'type' => 'string', 'nullable' => true, 'enum' => ['draft', 'pending_review', 'published', 'rejected']],
                ['name' => 'scheduled_at', 'type' => 'string', 'format' => 'date-time', 'nullable' => true],
                ['name' => 'cover_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
            ],
        ],
        'App\\Http\\Controllers\\Api\\AlbumController@update' => [
            'kind' => 'json',
            'required' => ['title', 'artist'],
            'properties' => [
                ['name' => 'title', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'artist', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'release_date', 'type' => 'string', 'format' => 'date', 'nullable' => true],
                ['name' => 'description', 'type' => 'string', 'nullable' => true],
                ['name' => 'release_status', 'type' => 'string', 'nullable' => true, 'enum' => ['draft', 'pending_review', 'published', 'rejected']],
                ['name' => 'scheduled_at', 'type' => 'string', 'format' => 'date-time', 'nullable' => true],
                ['name' => 'cover_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
            ],
        ],
        'App\\Http\\Controllers\\Api\\SongController@store' => [
            'kind' => 'json',
            'required' => ['album_id', 'title', 'duration', 'track_number'],
            'properties' => [
                ['name' => 'album_id', 'type' => 'integer'],
                ['name' => 'title', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'artist', 'type' => 'string', 'nullable' => true, 'maxLength' => 255],
                ['name' => 'duration', 'type' => 'integer', 'minimum' => 1],
                ['name' => 'track_number', 'type' => 'integer', 'minimum' => 1],
                ['name' => 'lyrics', 'type' => 'string', 'nullable' => true],
                ['name' => 'original_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
                ['name' => 'cover_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
                ['name' => 'preview_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
            ],
        ],
        'App\\Http\\Controllers\\Api\\SongController@update' => [
            'kind' => 'json',
            'required' => ['album_id', 'title', 'duration', 'track_number'],
            'properties' => [
                ['name' => 'album_id', 'type' => 'integer'],
                ['name' => 'title', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'artist', 'type' => 'string', 'nullable' => true, 'maxLength' => 255],
                ['name' => 'duration', 'type' => 'integer', 'minimum' => 1],
                ['name' => 'track_number', 'type' => 'integer', 'minimum' => 1],
                ['name' => 'lyrics', 'type' => 'string', 'nullable' => true],
                ['name' => 'original_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
                ['name' => 'cover_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
                ['name' => 'preview_key', 'type' => 'string', 'nullable' => true, 'maxLength' => 1024],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ProductController@store' => [
            'kind' => 'json',
            'required' => ['name', 'price', 'quantity'],
            'properties' => [
                ['name' => 'name', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'description', 'type' => 'string', 'nullable' => true],
                ['name' => 'price', 'type' => 'number', 'minimum' => 0],
                ['name' => 'quantity', 'type' => 'integer', 'minimum' => 0],
                ['name' => 'sku', 'type' => 'string', 'nullable' => true, 'maxLength' => 255],
                ['name' => 'is_active', 'type' => 'boolean', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ProductController@update' => [
            'kind' => 'json',
            'required' => ['name', 'price', 'quantity'],
            'properties' => [
                ['name' => 'name', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'description', 'type' => 'string', 'nullable' => true],
                ['name' => 'price', 'type' => 'number', 'minimum' => 0],
                ['name' => 'quantity', 'type' => 'integer', 'minimum' => 0],
                ['name' => 'sku', 'type' => 'string', 'nullable' => true, 'maxLength' => 255],
                ['name' => 'is_active', 'type' => 'boolean', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\PlaylistController@store' => [
            'kind' => 'json',
            'required' => ['name'],
            'properties' => [
                ['name' => 'name', 'type' => 'string', 'maxLength' => 255],
            ],
        ],
        'App\\Http\\Controllers\\Api\\PlaylistController@addSong' => [
            'kind' => 'json',
            'required' => ['song_id'],
            'properties' => [
                ['name' => 'song_id', 'type' => 'integer'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\FavoriteController@addSong' => [
            'kind' => 'json',
            'required' => ['song_id'],
            'properties' => [
                ['name' => 'song_id', 'type' => 'integer'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\FavoriteController@addAlbum' => [
            'kind' => 'json',
            'required' => ['album_id'],
            'properties' => [
                ['name' => 'album_id', 'type' => 'integer'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\FavoriteController@removeSong' => [
            'kind' => 'json',
            'required' => ['song_id'],
            'properties' => [
                ['name' => 'song_id', 'type' => 'integer'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\FavoriteController@removeAlbum' => [
            'kind' => 'json',
            'required' => ['album_id'],
            'properties' => [
                ['name' => 'album_id', 'type' => 'integer'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\FavoriteController@checkSong' => [
            'kind' => 'json',
            'required' => ['song_id'],
            'properties' => [
                ['name' => 'song_id', 'type' => 'integer'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\FavoriteController@checkAlbum' => [
            'kind' => 'json',
            'required' => ['album_id'],
            'properties' => [
                ['name' => 'album_id', 'type' => 'integer'],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ListenHistoryController@track' => [
            'kind' => 'json',
            'required' => ['song_id'],
            'properties' => [
                ['name' => 'song_id', 'type' => 'integer'],
                ['name' => 'duration_listened', 'type' => 'integer', 'nullable' => true, 'minimum' => 0],
                ['name' => 'completed', 'type' => 'boolean', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Streaming\\PlaybackController@progress' => [
            'kind' => 'json',
            'required' => ['song_id', 'progress_seconds', 'duration_seconds'],
            'properties' => [
                ['name' => 'song_id', 'type' => 'integer'],
                ['name' => 'progress_seconds', 'type' => 'integer', 'minimum' => 0],
                ['name' => 'duration_seconds', 'type' => 'integer', 'minimum' => 1],
                ['name' => 'source', 'type' => 'string', 'nullable' => true, 'enum' => ['web', 'android']],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Streaming\\PlaybackController@complete' => [
            'kind' => 'json',
            'required' => ['song_id', 'duration_seconds'],
            'properties' => [
                ['name' => 'song_id', 'type' => 'integer'],
                ['name' => 'duration_seconds', 'type' => 'integer', 'minimum' => 1],
                ['name' => 'source', 'type' => 'string', 'nullable' => true, 'enum' => ['web', 'android']],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Artist\\UploadController@presignMedia' => [
            'kind' => 'json',
            'required' => ['purpose', 'filename', 'content_type', 'size'],
            'properties' => [
                ['name' => 'purpose', 'type' => 'string', 'enum' => ['album_cover', 'song_audio', 'artist_image', 'song_lyrics']],
                ['name' => 'filename', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'content_type', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'size', 'type' => 'integer', 'minimum' => 1],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Artist\\UploadController@media' => [
            'kind' => 'multipart',
            'required' => ['file', 'purpose'],
            'properties' => [
                ['name' => 'file', 'type' => 'string', 'format' => 'binary'],
                ['name' => 'purpose', 'type' => 'string', 'enum' => ['album_cover', 'song_audio', 'artist_image', 'song_lyrics']],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Artist\\UploadController@deleteMedia' => [
            'kind' => 'json',
            'required' => [],
            'description' => 'Provide either key or url.',
            'properties' => [
                ['name' => 'key', 'type' => 'string', 'nullable' => true],
                ['name' => 'url', 'type' => 'string', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Artist\\ArtistController@store' => [
            'kind' => 'json',
            'required' => ['name'],
            'properties' => [
                ['name' => 'name', 'type' => 'string', 'maxLength' => 255],
                ['name' => 'image_url', 'type' => 'string', 'nullable' => true, 'maxLength' => 2048],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Streaming\\StreamTicketController@show' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'quality', 'type' => 'string', 'nullable' => true, 'enum' => ['128', '320']],
            ],
        ],
        'App\\Http\\Controllers\\Api\\Streaming\\AudioStreamController@stream' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'uid', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\AlbumController@index' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'search', 'type' => 'string', 'nullable' => true],
                ['name' => 'sort_by', 'type' => 'string', 'nullable' => true, 'enum' => ['latest', 'oldest']],
                ['name' => 'per_page', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\SongController@index' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'search', 'type' => 'string', 'nullable' => true],
                ['name' => 'album_id', 'type' => 'integer', 'nullable' => true],
                ['name' => 'sort_by', 'type' => 'string', 'nullable' => true, 'enum' => ['track_number', 'latest']],
                ['name' => 'per_page', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ProductController@index' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'search', 'type' => 'string', 'nullable' => true],
                ['name' => 'is_active', 'type' => 'boolean', 'nullable' => true],
                ['name' => 'per_page', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ProfileController@getFavoriteSongs' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'per_page', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ProfileController@getFavoriteAlbums' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'per_page', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ListenHistoryController@myHistory' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'per_page', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ListenHistoryController@mostPlayedSongs' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'limit', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\ListenHistoryController@mostPlayedAlbums' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'limit', 'type' => 'integer', 'nullable' => true],
            ],
        ],
        'App\\Http\\Controllers\\Api\\FavoriteController@index' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'type', 'type' => 'string', 'nullable' => true, 'enum' => ['song', 'album']],
            ],
        ],
        'App\\Http\\Controllers\\Api\\SongController@getByAlbum' => [
            'kind' => 'query',
            'required' => [],
            'properties' => [
                ['name' => 'per_page', 'type' => 'integer', 'nullable' => true],
            ],
        ],
    ];

    $createdOperations = [
        'App\\Http\\Controllers\\Api\\AuthController@register',
        'App\\Http\\Controllers\\Api\\AlbumController@store',
        'App\\Http\\Controllers\\Api\\SongController@store',
        'App\\Http\\Controllers\\Api\\ProductController@store',
        'App\\Http\\Controllers\\Api\\PlaylistController@store',
        'App\\Http\\Controllers\\Api\\PlaylistController@addSong',
        'App\\Http\\Controllers\\Api\\FavoriteController@addSong',
        'App\\Http\\Controllers\\Api\\FavoriteController@addAlbum',
    ];

    $codeValue = function ($value): string {
        return var_export($value, true);
    };

    $buildPropertyCode = function (array $spec) use ($codeValue): string {
        $args = [
            'property: ' . $codeValue($spec['name']),
        ];

        foreach (['type', 'format', 'description', 'maximum', 'minimum', 'maxLength', 'minLength'] as $key) {
            if (array_key_exists($key, $spec) && $spec[$key] !== null) {
                $args[] = $key . ': ' . $codeValue($spec[$key]);
            }
        }

        if (array_key_exists('nullable', $spec) && $spec['nullable'] !== null) {
            $args[] = 'nullable: ' . ($spec['nullable'] ? 'true' : 'false');
        }

        if (array_key_exists('enum', $spec) && $spec['enum'] !== null) {
            $args[] = 'enum: ' . $codeValue($spec['enum']);
        }

        return 'new OA\\Property(' . implode(', ', $args) . ')';
    };

    $buildBodyCode = function (array $spec) use ($buildPropertyCode, $codeValue): string {
        $properties = array_map($buildPropertyCode, $spec['properties']);
        $required = $codeValue($spec['required'] ?? []);
        $description = isset($spec['description']) ? ', description: ' . $codeValue($spec['description']) : '';

        if (($spec['kind'] ?? 'json') === 'multipart') {
            return 'new OA\\RequestBody(required: true' . $description . ', content: new OA\\MediaType(mediaType: ' . $codeValue('multipart/form-data') . ', schema: new OA\\Schema(type: ' . $codeValue('object') . ', required: ' . $required . ', properties: [' . implode(', ', $properties) . '])))';
        }

        return 'new OA\\RequestBody(required: true' . $description . ', content: new OA\\JsonContent(type: ' . $codeValue('object') . ', required: ' . $required . ', properties: [' . implode(', ', $properties) . ']))';
    };

    $buildParamCode = function (array $spec, string $in) use ($buildPropertyCode, $codeValue): string {
        $propertyArgs = [
            'type: ' . $codeValue($spec['type'] ?? 'string'),
        ];

        if (array_key_exists('format', $spec) && $spec['format'] !== null) {
            $propertyArgs[] = 'format: ' . $codeValue($spec['format']);
        }

        if (array_key_exists('enum', $spec) && $spec['enum'] !== null) {
            $propertyArgs[] = 'enum: ' . $codeValue($spec['enum']);
        }

        $property = 'new OA\\Schema(' . implode(', ', $propertyArgs) . ')';

        $args = [
            'name: ' . $codeValue($spec['name']),
            'in: ' . $codeValue($in),
            'required: ' . (($spec['required'] ?? false) ? 'true' : 'false'),
            'schema: ' . $property,
        ];

        if (array_key_exists('description', $spec) && $spec['description'] !== null) {
            $args[] = 'description: ' . $codeValue($spec['description']);
        }

        return 'new OA\\Parameter(' . implode(', ', $args) . ')';
    };

    $detectController = function ($route): ?array {
        $actionName = $route->getActionName();

        if ($actionName === 'Closure' || ! str_contains($actionName, '@')) {
            return null;
        }

        [$controllerClass, $controllerMethod] = explode('@', $actionName, 2);

        if (! Str::startsWith($controllerClass, 'App\\Http\\Controllers\\Api\\')) {
            return null;
        }

        return [$controllerClass, $controllerMethod];
    };

    $tagFor = function (string $controllerClass, string $controllerMethod, string $uri, array $middlewares): string {
        $middlewareString = implode(',', $middlewares);

        if (Str::contains($middlewareString, 'role:admin')) {
            return 'Admin';
        }

        if (Str::contains($middlewareString, 'role:artist') || Str::contains($middlewareString, 'role:publicer') || Str::contains($uri, '/artist/')) {
            return 'Artist';
        }

        if (Str::contains($controllerClass, 'AuthController') || Str::contains($uri, ['/register', '/login', '/firebase/login', '/logout', '/me'])) {
            return 'Auth';
        }

        return 'User';
    };

    $securityFor = function (array $middlewares): string {
        return in_array('auth:sanctum', $middlewares, true)
            ? "\n        security: [[" . "'sanctum' => []" . "]],"
            : '';
    };

    $pathParamsFor = function ($route) use ($buildParamCode, $codeValue): array {
        $params = [];
        if (! preg_match_all('/\{([^}]+)\}/', $route->uri(), $matches)) {
            return $params;
        }

        foreach ($matches[1] as $rawParam) {
            $name = rtrim($rawParam, '?');
            $spec = ['name' => $name, 'required' => true, 'type' => 'string'];

            if ($name === 'quality') {
                $spec['enum'] = ['128', '320'];
            }

            $params[] = $buildParamCode($spec, 'path');
        }

        return $params;
    };

    $queryParamsFor = function (string $controllerClass, string $controllerMethod) use ($buildParamCode, $requestBodies): array {
        $key = $controllerClass . '@' . $controllerMethod;

        if (! isset($requestBodies[$key]) || ($requestBodies[$key]['kind'] ?? 'json') === 'multipart') {
            return [];
        }

        if (($requestBodies[$key]['kind'] ?? 'json') !== 'query') {
            return [];
        }

        return array_map(
            fn(array $spec) => $buildParamCode(array_merge($spec, ['required' => false]), 'query'),
            $requestBodies[$key]['properties']
        );
    };

    $requestBodyFor = function (string $controllerClass, string $controllerMethod) use ($requestBodies, $buildBodyCode): ?string {
        $key = $controllerClass . '@' . $controllerMethod;

        if (isset($requestBodies[$key]) && (($requestBodies[$key]['kind'] ?? 'json') === 'json' || ($requestBodies[$key]['kind'] ?? 'json') === 'multipart')) {
            return $buildBodyCode($requestBodies[$key]);
        }

        return null;
    };

    $responseCodesFor = function (string $controllerClass, string $controllerMethod, string $httpMethod, array $middlewares) use ($createdOperations): array {
        $codes = [200];

        if (in_array($controllerClass . '@' . $controllerMethod, $createdOperations, true)) {
            $codes[] = 201;
        }

        if (in_array('auth:sanctum', $middlewares, true)) {
            $codes[] = 401;
            $codes[] = 403;
        }

        return array_values(array_unique($codes));
    };

    $usedOperations = [];
    $definitions = [];
    $supportedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

    foreach ($routes as $route) {
        $controller = $detectController($route);

        if (! $controller) {
            continue;
        }

        [$controllerClass, $controllerMethod] = $controller;
        $uri = '/' . ltrim($route->uri(), '/');
        $middlewares = method_exists($route, 'gatherMiddleware') ? $route->gatherMiddleware() : $route->middleware();
        $tag = $tagFor($controllerClass, $controllerMethod, $uri, $middlewares);

        $pathParams = $pathParamsFor($route);
        $queryParams = $queryParamsFor($controllerClass, $controllerMethod);
        $requestBody = $requestBodyFor($controllerClass, $controllerMethod);
        $security = $securityFor($middlewares);

        foreach (array_values(array_intersect($route->methods(), $supportedMethods)) as $method) {
            $operationKey = $method . ' ' . $uri;

            if (isset($usedOperations[$operationKey])) {
                continue;
            }

            $usedOperations[$operationKey] = true;

            $methodSuffix = ucfirst(strtolower($method));
            $operationId = Str::camel($controllerMethod . '_' . strtolower($method) . '_' . trim(str_replace(['{', '}', '?', '/', '-'], [' ', ' ', '', ' ', ' '], $uri)));
            $responses = array_map(
                fn(int $code) => 'new OA\\Response(response: ' . $code . ', description: ' . var_export($code === 201 ? 'Created' : ($code === 401 ? 'Unauthenticated' : ($code === 403 ? 'Forbidden' : 'OK')), true) . ')',
                $responseCodesFor($controllerClass, $controllerMethod, $method, $middlewares)
            );

            $parameters = array_merge($pathParams, $queryParams);
            $parametersLine = ! empty($parameters) ? "\n        parameters: [" . implode(', ', $parameters) . '],' : '';
            $requestBodyLine = $requestBody ? "\n        requestBody: {$requestBody}," : '';
            $securityLine = $security;
            $functionName = Str::camel($controllerMethod . '_' . strtolower($method) . '_' . trim(str_replace(['{', '}', '?', '/', '-'], [' ', ' ', '', ' ', ' '], $uri)));

            $definitions[] = "    #[OA\\{$methodSuffix}(\n"
                . "        path: '" . $uri . "',\n"
                . "        operationId: '" . $operationId . "',\n"
                . "        tags: ['" . $tag . "'],\n"
                . "        summary: '" . $method . ' ' . $uri . "',"
                . $parametersLine
                . $requestBodyLine
                . $securityLine
                . "\n        responses: [" . implode(', ', $responses) . "]\n"
                . "    )]\n"
                . "    public function " . $functionName . "(): void\n"
                . "    {\n"
                . "    }";
        }
    }

    $content = "<?php\n\n"
        . "namespace App\\Swagger;\n\n"
        . "use OpenApi\\Attributes as OA;\n\n"
        . "// Auto-generated from Laravel routes.\n"
        . "// Run: php artisan swagger:sync-routes\n"
        . "class GeneratedRoutes\n"
        . "{\n"
        . implode("\n\n", $definitions)
        . "\n}\n";

    file_put_contents($target, $content);

    $this->info('Swagger route definitions generated at: ' . $target);
    $this->info('Total generated operations: ' . count($definitions));
})->purpose('Generate OpenAPI route definitions from all Laravel routes');

Artisan::command('swagger:generate-all', function () {
    $this->call('swagger:sync-routes');
    $this->call('l5-swagger:generate');
})->purpose('Sync all Laravel routes into OpenAPI and generate L5 Swagger docs');
