<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

// Auto-generated from Laravel routes.
// Run: php artisan swagger:sync-routes
class GeneratedRoutes
{
    #[OA\Get(
        path: '/api/test',
        operationId: 'testGetApiTest',
        tags: ['User'],
        summary: 'GET /api/test',
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function testGetApiTest(): void
    {
    }

    #[OA\Post(
        path: '/api/register',
        operationId: 'registerPostApiRegister',
        tags: ['Auth'],
        summary: 'POST /api/register',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'name',
  1 => 'email',
  2 => 'password',
), properties: [new OA\Property(property: 'name', type: 'string', maxLength: 255), new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255), new OA\Property(property: 'password', type: 'string', minLength: 8)])),
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created')]
    )]
    public function registerPostApiRegister(): void
    {
    }

    #[OA\Post(
        path: '/api/login',
        operationId: 'loginPostApiLogin',
        tags: ['Auth'],
        summary: 'POST /api/login',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'email',
  1 => 'password',
), properties: [new OA\Property(property: 'email', type: 'string', format: 'email'), new OA\Property(property: 'password', type: 'string')])),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function loginPostApiLogin(): void
    {
    }

    #[OA\Post(
        path: '/api/firebase/login',
        operationId: 'firebaseLoginPostApiFirebaseLogin',
        tags: ['Auth'],
        summary: 'POST /api/firebase/login',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'email',
), properties: [new OA\Property(property: 'email', type: 'string', format: 'email'), new OA\Property(property: 'name', type: 'string', maxLength: 255, nullable: true), new OA\Property(property: 'firebase_uid', type: 'string', maxLength: 255, nullable: true), new OA\Property(property: 'provider', type: 'string', maxLength: 50, nullable: true)])),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function firebaseLoginPostApiFirebaseLogin(): void
    {
    }

    #[OA\Get(
        path: '/api/products',
        operationId: 'indexGetApiProducts',
        tags: ['User'],
        summary: 'GET /api/products',
        parameters: [new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'is_active', in: 'query', required: false, schema: new OA\Schema(type: 'boolean')), new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function indexGetApiProducts(): void
    {
    }

    #[OA\Get(
        path: '/api/products/{product}',
        operationId: 'showGetApiProductsProduct',
        tags: ['User'],
        summary: 'GET /api/products/{product}',
        parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function showGetApiProductsProduct(): void
    {
    }

    #[OA\Get(
        path: '/api/albums',
        operationId: 'indexGetApiAlbums',
        tags: ['User'],
        summary: 'GET /api/albums',
        parameters: [new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'sort_by', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: array (
  0 => 'latest',
  1 => 'oldest',
))), new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function indexGetApiAlbums(): void
    {
    }

    #[OA\Get(
        path: '/api/albums/{album}',
        operationId: 'showGetApiAlbumsAlbum',
        tags: ['User'],
        summary: 'GET /api/albums/{album}',
        parameters: [new OA\Parameter(name: 'album', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function showGetApiAlbumsAlbum(): void
    {
    }

    #[OA\Get(
        path: '/api/albums/{albumId}/songs',
        operationId: 'getByAlbumGetApiAlbumsAlbumIdSongs',
        tags: ['User'],
        summary: 'GET /api/albums/{albumId}/songs',
        parameters: [new OA\Parameter(name: 'albumId', in: 'path', required: true, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function getByAlbumGetApiAlbumsAlbumIdSongs(): void
    {
    }

    #[OA\Get(
        path: '/api/albums/{album}/cover-url',
        operationId: 'coverUrlGetApiAlbumsAlbumCoverUrl',
        tags: ['User'],
        summary: 'GET /api/albums/{album}/cover-url',
        parameters: [new OA\Parameter(name: 'album', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function coverUrlGetApiAlbumsAlbumCoverUrl(): void
    {
    }

    #[OA\Get(
        path: '/api/songs',
        operationId: 'indexGetApiSongs',
        tags: ['User'],
        summary: 'GET /api/songs',
        parameters: [new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'album_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'sort_by', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: array (
  0 => 'track_number',
  1 => 'latest',
))), new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function indexGetApiSongs(): void
    {
    }

    #[OA\Get(
        path: '/api/songs/{song}',
        operationId: 'showGetApiSongsSong',
        tags: ['User'],
        summary: 'GET /api/songs/{song}',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function showGetApiSongsSong(): void
    {
    }

    #[OA\Get(
        path: '/api/stats/most-played-songs',
        operationId: 'mostPlayedSongsGetApiStatsMostPlayedSongs',
        tags: ['User'],
        summary: 'GET /api/stats/most-played-songs',
        parameters: [new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function mostPlayedSongsGetApiStatsMostPlayedSongs(): void
    {
    }

    #[OA\Get(
        path: '/api/stats/most-played-albums',
        operationId: 'mostPlayedAlbumsGetApiStatsMostPlayedAlbums',
        tags: ['User'],
        summary: 'GET /api/stats/most-played-albums',
        parameters: [new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function mostPlayedAlbumsGetApiStatsMostPlayedAlbums(): void
    {
    }

    #[OA\Get(
        path: '/api/artists',
        operationId: 'indexGetApiArtists',
        tags: ['User'],
        summary: 'GET /api/artists',
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function indexGetApiArtists(): void
    {
    }

    #[OA\Get(
        path: '/api/artists/{artist}/image-url',
        operationId: 'imageUrlGetApiArtistsArtistImageUrl',
        tags: ['User'],
        summary: 'GET /api/artists/{artist}/image-url',
        parameters: [new OA\Parameter(name: 'artist', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function imageUrlGetApiArtistsArtistImageUrl(): void
    {
    }

    #[OA\Post(
        path: '/api/logout',
        operationId: 'logoutPostApiLogout',
        tags: ['Auth'],
        summary: 'POST /api/logout',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function logoutPostApiLogout(): void
    {
    }

    #[OA\Get(
        path: '/api/me',
        operationId: 'meGetApiMe',
        tags: ['Auth'],
        summary: 'GET /api/me',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function meGetApiMe(): void
    {
    }

    #[OA\Get(
        path: '/api/users/by-role',
        operationId: 'usersByRoleGetApiUsersByRole',
        tags: ['Admin'],
        summary: 'GET /api/users/by-role',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function usersByRoleGetApiUsersByRole(): void
    {
    }

    #[OA\Get(
        path: '/api/profile',
        operationId: 'showGetApiProfile',
        tags: ['User'],
        summary: 'GET /api/profile',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function showGetApiProfile(): void
    {
    }

    #[OA\Put(
        path: '/api/profile',
        operationId: 'updatePutApiProfile',
        tags: ['User'],
        summary: 'PUT /api/profile',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'name',
  1 => 'email',
), properties: [new OA\Property(property: 'name', type: 'string', maxLength: 255), new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255), new OA\Property(property: 'image_url', type: 'string', maxLength: 2048, nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function updatePutApiProfile(): void
    {
    }

    #[OA\Get(
        path: '/api/profile/favorite-songs',
        operationId: 'getFavoriteSongsGetApiProfileFavoriteSongs',
        tags: ['User'],
        summary: 'GET /api/profile/favorite-songs',
        parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function getFavoriteSongsGetApiProfileFavoriteSongs(): void
    {
    }

    #[OA\Get(
        path: '/api/profile/favorite-albums',
        operationId: 'getFavoriteAlbumsGetApiProfileFavoriteAlbums',
        tags: ['User'],
        summary: 'GET /api/profile/favorite-albums',
        parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function getFavoriteAlbumsGetApiProfileFavoriteAlbums(): void
    {
    }

    #[OA\Post(
        path: '/api/upload/media/presign',
        operationId: 'presignMediaPostApiUploadMediaPresign',
        tags: ['Artist'],
        summary: 'POST /api/upload/media/presign',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'purpose',
  1 => 'filename',
  2 => 'content_type',
  3 => 'size',
), properties: [new OA\Property(property: 'purpose', type: 'string', enum: array (
  0 => 'album_cover',
  1 => 'song_audio',
  2 => 'artist_image',
  3 => 'song_lyrics',
)), new OA\Property(property: 'filename', type: 'string', maxLength: 255), new OA\Property(property: 'content_type', type: 'string', maxLength: 255), new OA\Property(property: 'size', type: 'integer', minimum: 1)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function presignMediaPostApiUploadMediaPresign(): void
    {
    }

    #[OA\Post(
        path: '/api/upload/media',
        operationId: 'mediaPostApiUploadMedia',
        tags: ['Artist'],
        summary: 'POST /api/upload/media',
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(type: 'object', required: array (
  0 => 'file',
  1 => 'purpose',
), properties: [new OA\Property(property: 'file', type: 'string', format: 'binary'), new OA\Property(property: 'purpose', type: 'string', enum: array (
  0 => 'album_cover',
  1 => 'song_audio',
  2 => 'artist_image',
  3 => 'song_lyrics',
))]))),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function mediaPostApiUploadMedia(): void
    {
    }

    #[OA\Delete(
        path: '/api/upload/media',
        operationId: 'deleteMediaDeleteApiUploadMedia',
        tags: ['Artist'],
        summary: 'DELETE /api/upload/media',
        requestBody: new OA\RequestBody(required: true, description: 'Provide either key or url.', content: new OA\JsonContent(type: 'object', required: array (
), properties: [new OA\Property(property: 'key', type: 'string', nullable: true), new OA\Property(property: 'url', type: 'string', nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function deleteMediaDeleteApiUploadMedia(): void
    {
    }

    #[OA\Post(
        path: '/api/albums',
        operationId: 'storePostApiAlbums',
        tags: ['Artist'],
        summary: 'POST /api/albums',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'title',
  1 => 'artist',
), properties: [new OA\Property(property: 'title', type: 'string', maxLength: 255), new OA\Property(property: 'artist', type: 'string', maxLength: 255), new OA\Property(property: 'release_date', type: 'string', format: 'date', nullable: true), new OA\Property(property: 'description', type: 'string', nullable: true), new OA\Property(property: 'release_status', type: 'string', nullable: true, enum: array (
  0 => 'draft',
  1 => 'pending_review',
  2 => 'published',
  3 => 'rejected',
)), new OA\Property(property: 'scheduled_at', type: 'string', format: 'date-time', nullable: true), new OA\Property(property: 'cover_key', type: 'string', maxLength: 1024, nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function storePostApiAlbums(): void
    {
    }

    #[OA\Put(
        path: '/api/albums/{album}',
        operationId: 'updatePutApiAlbumsAlbum',
        tags: ['Artist'],
        summary: 'PUT /api/albums/{album}',
        parameters: [new OA\Parameter(name: 'album', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'title',
  1 => 'artist',
), properties: [new OA\Property(property: 'title', type: 'string', maxLength: 255), new OA\Property(property: 'artist', type: 'string', maxLength: 255), new OA\Property(property: 'release_date', type: 'string', format: 'date', nullable: true), new OA\Property(property: 'description', type: 'string', nullable: true), new OA\Property(property: 'release_status', type: 'string', nullable: true, enum: array (
  0 => 'draft',
  1 => 'pending_review',
  2 => 'published',
  3 => 'rejected',
)), new OA\Property(property: 'scheduled_at', type: 'string', format: 'date-time', nullable: true), new OA\Property(property: 'cover_key', type: 'string', maxLength: 1024, nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function updatePutApiAlbumsAlbum(): void
    {
    }

    #[OA\Delete(
        path: '/api/albums/{album}',
        operationId: 'destroyDeleteApiAlbumsAlbum',
        tags: ['Artist'],
        summary: 'DELETE /api/albums/{album}',
        parameters: [new OA\Parameter(name: 'album', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function destroyDeleteApiAlbumsAlbum(): void
    {
    }

    #[OA\Post(
        path: '/api/songs',
        operationId: 'storePostApiSongs',
        tags: ['Artist'],
        summary: 'POST /api/songs',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'album_id',
  1 => 'title',
  2 => 'duration',
  3 => 'track_number',
), properties: [new OA\Property(property: 'album_id', type: 'integer'), new OA\Property(property: 'title', type: 'string', maxLength: 255), new OA\Property(property: 'artist', type: 'string', maxLength: 255, nullable: true), new OA\Property(property: 'duration', type: 'integer', minimum: 1), new OA\Property(property: 'track_number', type: 'integer', minimum: 1), new OA\Property(property: 'lyrics', type: 'string', nullable: true), new OA\Property(property: 'original_key', type: 'string', maxLength: 1024, nullable: true), new OA\Property(property: 'cover_key', type: 'string', maxLength: 1024, nullable: true), new OA\Property(property: 'preview_key', type: 'string', maxLength: 1024, nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function storePostApiSongs(): void
    {
    }

    #[OA\Put(
        path: '/api/songs/{song}',
        operationId: 'updatePutApiSongsSong',
        tags: ['Artist'],
        summary: 'PUT /api/songs/{song}',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'album_id',
  1 => 'title',
  2 => 'duration',
  3 => 'track_number',
), properties: [new OA\Property(property: 'album_id', type: 'integer'), new OA\Property(property: 'title', type: 'string', maxLength: 255), new OA\Property(property: 'artist', type: 'string', maxLength: 255, nullable: true), new OA\Property(property: 'duration', type: 'integer', minimum: 1), new OA\Property(property: 'track_number', type: 'integer', minimum: 1), new OA\Property(property: 'lyrics', type: 'string', nullable: true), new OA\Property(property: 'original_key', type: 'string', maxLength: 1024, nullable: true), new OA\Property(property: 'cover_key', type: 'string', maxLength: 1024, nullable: true), new OA\Property(property: 'preview_key', type: 'string', maxLength: 1024, nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function updatePutApiSongsSong(): void
    {
    }

    #[OA\Delete(
        path: '/api/songs/{song}',
        operationId: 'destroyDeleteApiSongsSong',
        tags: ['Artist'],
        summary: 'DELETE /api/songs/{song}',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function destroyDeleteApiSongsSong(): void
    {
    }

    #[OA\Get(
        path: '/api/artist/analytics',
        operationId: 'showGetApiArtistAnalytics',
        tags: ['Artist'],
        summary: 'GET /api/artist/analytics',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function showGetApiArtistAnalytics(): void
    {
    }

    #[OA\Post(
        path: '/api/artist/create',
        operationId: 'storePostApiArtistCreate',
        tags: ['Artist'],
        summary: 'POST /api/artist/create',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'name',
), properties: [new OA\Property(property: 'name', type: 'string', maxLength: 255), new OA\Property(property: 'image_url', type: 'string', maxLength: 2048, nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function storePostApiArtistCreate(): void
    {
    }

    #[OA\Get(
        path: '/api/favorites',
        operationId: 'indexGetApiFavorites',
        tags: ['User'],
        summary: 'GET /api/favorites',
        parameters: [new OA\Parameter(name: 'type', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: array (
  0 => 'song',
  1 => 'album',
)))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function indexGetApiFavorites(): void
    {
    }

    #[OA\Post(
        path: '/api/favorites/songs',
        operationId: 'addSongPostApiFavoritesSongs',
        tags: ['User'],
        summary: 'POST /api/favorites/songs',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'song_id',
), properties: [new OA\Property(property: 'song_id', type: 'integer')])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function addSongPostApiFavoritesSongs(): void
    {
    }

    #[OA\Post(
        path: '/api/favorites/albums',
        operationId: 'addAlbumPostApiFavoritesAlbums',
        tags: ['User'],
        summary: 'POST /api/favorites/albums',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'album_id',
), properties: [new OA\Property(property: 'album_id', type: 'integer')])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function addAlbumPostApiFavoritesAlbums(): void
    {
    }

    #[OA\Post(
        path: '/api/favorites/songs/check',
        operationId: 'checkSongPostApiFavoritesSongsCheck',
        tags: ['User'],
        summary: 'POST /api/favorites/songs/check',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'song_id',
), properties: [new OA\Property(property: 'song_id', type: 'integer')])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function checkSongPostApiFavoritesSongsCheck(): void
    {
    }

    #[OA\Post(
        path: '/api/favorites/albums/check',
        operationId: 'checkAlbumPostApiFavoritesAlbumsCheck',
        tags: ['User'],
        summary: 'POST /api/favorites/albums/check',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'album_id',
), properties: [new OA\Property(property: 'album_id', type: 'integer')])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function checkAlbumPostApiFavoritesAlbumsCheck(): void
    {
    }

    #[OA\Post(
        path: '/api/favorites/songs/remove',
        operationId: 'removeSongPostApiFavoritesSongsRemove',
        tags: ['User'],
        summary: 'POST /api/favorites/songs/remove',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'song_id',
), properties: [new OA\Property(property: 'song_id', type: 'integer')])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function removeSongPostApiFavoritesSongsRemove(): void
    {
    }

    #[OA\Post(
        path: '/api/favorites/albums/remove',
        operationId: 'removeAlbumPostApiFavoritesAlbumsRemove',
        tags: ['User'],
        summary: 'POST /api/favorites/albums/remove',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'album_id',
), properties: [new OA\Property(property: 'album_id', type: 'integer')])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function removeAlbumPostApiFavoritesAlbumsRemove(): void
    {
    }

    #[OA\Delete(
        path: '/api/favorites/{favorite}',
        operationId: 'destroyDeleteApiFavoritesFavorite',
        tags: ['User'],
        summary: 'DELETE /api/favorites/{favorite}',
        parameters: [new OA\Parameter(name: 'favorite', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function destroyDeleteApiFavoritesFavorite(): void
    {
    }

    #[OA\Post(
        path: '/api/listen-history',
        operationId: 'trackPostApiListenHistory',
        tags: ['User'],
        summary: 'POST /api/listen-history',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'song_id',
), properties: [new OA\Property(property: 'song_id', type: 'integer'), new OA\Property(property: 'duration_listened', type: 'integer', minimum: 0, nullable: true), new OA\Property(property: 'completed', type: 'boolean', nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function trackPostApiListenHistory(): void
    {
    }

    #[OA\Get(
        path: '/api/listen-history',
        operationId: 'myHistoryGetApiListenHistory',
        tags: ['User'],
        summary: 'GET /api/listen-history',
        parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function myHistoryGetApiListenHistory(): void
    {
    }

    #[OA\Get(
        path: '/api/songs/{song}/stream-ticket',
        operationId: 'showGetApiSongsSongStreamTicket',
        tags: ['User'],
        summary: 'GET /api/songs/{song}/stream-ticket',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'quality', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: array (
  0 => '128',
  1 => '320',
)))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function showGetApiSongsSongStreamTicket(): void
    {
    }

    #[OA\Post(
        path: '/api/playback/progress',
        operationId: 'progressPostApiPlaybackProgress',
        tags: ['User'],
        summary: 'POST /api/playback/progress',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'song_id',
  1 => 'progress_seconds',
  2 => 'duration_seconds',
), properties: [new OA\Property(property: 'song_id', type: 'integer'), new OA\Property(property: 'progress_seconds', type: 'integer', minimum: 0), new OA\Property(property: 'duration_seconds', type: 'integer', minimum: 1), new OA\Property(property: 'source', type: 'string', nullable: true, enum: array (
  0 => 'web',
  1 => 'android',
))])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function progressPostApiPlaybackProgress(): void
    {
    }

    #[OA\Post(
        path: '/api/playback/complete',
        operationId: 'completePostApiPlaybackComplete',
        tags: ['User'],
        summary: 'POST /api/playback/complete',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'song_id',
  1 => 'duration_seconds',
), properties: [new OA\Property(property: 'song_id', type: 'integer'), new OA\Property(property: 'duration_seconds', type: 'integer', minimum: 1), new OA\Property(property: 'source', type: 'string', nullable: true, enum: array (
  0 => 'web',
  1 => 'android',
))])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function completePostApiPlaybackComplete(): void
    {
    }

    #[OA\Get(
        path: '/api/playback/recent',
        operationId: 'recentlyPlayedGetApiPlaybackRecent',
        tags: ['User'],
        summary: 'GET /api/playback/recent',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function recentlyPlayedGetApiPlaybackRecent(): void
    {
    }

    #[OA\Get(
        path: '/api/songs/{song}/lyrics',
        operationId: 'showGetApiSongsSongLyrics',
        tags: ['User'],
        summary: 'GET /api/songs/{song}/lyrics',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function showGetApiSongsSongLyrics(): void
    {
    }

    #[OA\Get(
        path: '/api/playlists',
        operationId: 'indexGetApiPlaylists',
        tags: ['User'],
        summary: 'GET /api/playlists',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function indexGetApiPlaylists(): void
    {
    }

    #[OA\Post(
        path: '/api/playlists',
        operationId: 'storePostApiPlaylists',
        tags: ['User'],
        summary: 'POST /api/playlists',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'name',
), properties: [new OA\Property(property: 'name', type: 'string', maxLength: 255)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function storePostApiPlaylists(): void
    {
    }

    #[OA\Delete(
        path: '/api/playlists/{playlist}',
        operationId: 'destroyDeleteApiPlaylistsPlaylist',
        tags: ['User'],
        summary: 'DELETE /api/playlists/{playlist}',
        parameters: [new OA\Parameter(name: 'playlist', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function destroyDeleteApiPlaylistsPlaylist(): void
    {
    }

    #[OA\Get(
        path: '/api/playlists/{playlist}/songs',
        operationId: 'songsGetApiPlaylistsPlaylistSongs',
        tags: ['User'],
        summary: 'GET /api/playlists/{playlist}/songs',
        parameters: [new OA\Parameter(name: 'playlist', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function songsGetApiPlaylistsPlaylistSongs(): void
    {
    }

    #[OA\Post(
        path: '/api/playlists/{playlist}/songs',
        operationId: 'addSongPostApiPlaylistsPlaylistSongs',
        tags: ['User'],
        summary: 'POST /api/playlists/{playlist}/songs',
        parameters: [new OA\Parameter(name: 'playlist', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'song_id',
), properties: [new OA\Property(property: 'song_id', type: 'integer')])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function addSongPostApiPlaylistsPlaylistSongs(): void
    {
    }

    #[OA\Delete(
        path: '/api/playlists/{playlist}/songs/{song}',
        operationId: 'removeSongDeleteApiPlaylistsPlaylistSongsSong',
        tags: ['User'],
        summary: 'DELETE /api/playlists/{playlist}/songs/{song}',
        parameters: [new OA\Parameter(name: 'playlist', in: 'path', required: true, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function removeSongDeleteApiPlaylistsPlaylistSongsSong(): void
    {
    }

    #[OA\Get(
        path: '/api/playlists/{playlist}/songs/{song}/exists',
        operationId: 'hasSongGetApiPlaylistsPlaylistSongsSongExists',
        tags: ['User'],
        summary: 'GET /api/playlists/{playlist}/songs/{song}/exists',
        parameters: [new OA\Parameter(name: 'playlist', in: 'path', required: true, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function hasSongGetApiPlaylistsPlaylistSongsSongExists(): void
    {
    }

    #[OA\Post(
        path: '/api/products',
        operationId: 'storePostApiProducts',
        tags: ['Admin'],
        summary: 'POST /api/products',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'name',
  1 => 'price',
  2 => 'quantity',
), properties: [new OA\Property(property: 'name', type: 'string', maxLength: 255), new OA\Property(property: 'description', type: 'string', nullable: true), new OA\Property(property: 'price', type: 'number', minimum: 0), new OA\Property(property: 'quantity', type: 'integer', minimum: 0), new OA\Property(property: 'sku', type: 'string', maxLength: 255, nullable: true), new OA\Property(property: 'is_active', type: 'boolean', nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 201, description: 'Created'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function storePostApiProducts(): void
    {
    }

    #[OA\Put(
        path: '/api/products/{product}',
        operationId: 'updatePutApiProductsProduct',
        tags: ['Admin'],
        summary: 'PUT /api/products/{product}',
        parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: array (
  0 => 'name',
  1 => 'price',
  2 => 'quantity',
), properties: [new OA\Property(property: 'name', type: 'string', maxLength: 255), new OA\Property(property: 'description', type: 'string', nullable: true), new OA\Property(property: 'price', type: 'number', minimum: 0), new OA\Property(property: 'quantity', type: 'integer', minimum: 0), new OA\Property(property: 'sku', type: 'string', maxLength: 255, nullable: true), new OA\Property(property: 'is_active', type: 'boolean', nullable: true)])),
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function updatePutApiProductsProduct(): void
    {
    }

    #[OA\Delete(
        path: '/api/products/{product}',
        operationId: 'destroyDeleteApiProductsProduct',
        tags: ['Admin'],
        summary: 'DELETE /api/products/{product}',
        parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK'), new OA\Response(response: 401, description: 'Unauthenticated'), new OA\Response(response: 403, description: 'Forbidden')]
    )]
    public function destroyDeleteApiProductsProduct(): void
    {
    }

    #[OA\Get(
        path: '/api/stream/{song}/{quality}',
        operationId: 'streamGetApiStreamSongQuality',
        tags: ['User'],
        summary: 'GET /api/stream/{song}/{quality}',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'quality', in: 'path', required: true, schema: new OA\Schema(type: 'string', enum: array (
  0 => '128',
  1 => '320',
))), new OA\Parameter(name: 'uid', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function streamGetApiStreamSongQuality(): void
    {
    }

    #[OA\Get(
        path: '/api/songs/{song}/signed-url',
        operationId: 'signedUrlGetApiSongsSongSignedUrl',
        tags: ['User'],
        summary: 'GET /api/songs/{song}/signed-url',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function signedUrlGetApiSongsSongSignedUrl(): void
    {
    }

    #[OA\Get(
        path: '/api/songs/{song}/cover-url',
        operationId: 'coverUrlGetApiSongsSongCoverUrl',
        tags: ['User'],
        summary: 'GET /api/songs/{song}/cover-url',
        parameters: [new OA\Parameter(name: 'song', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function coverUrlGetApiSongsSongCoverUrl(): void
    {
    }
}
