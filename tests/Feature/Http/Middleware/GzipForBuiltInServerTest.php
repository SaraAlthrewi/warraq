<?php

use App\Http\Middleware\GzipForBuiltInServer;
use App\Models\Quote;

use function Pest\Laravel\get;

afterEach(fn () => GzipForBuiltInServer::$enabled = null);

it('gzips a large page when the browser accepts gzip and the work-around is on', function () {
    GzipForBuiltInServer::$enabled = true;
    Quote::factory()->count(3)->create();

    $response = get('/', ['Accept-Encoding' => 'gzip, deflate'])->assertOk()->assertHeader('Content-Encoding', 'gzip');

    expect(gzdecode($response->getContent()))->toContain('Contents');
});

it('leaves the page alone when the browser does not accept gzip', function () {
    GzipForBuiltInServer::$enabled = true;
    Quote::factory()->create();

    get('/', ['Accept-Encoding' => 'identity'])->assertOk()->assertHeaderMissing('Content-Encoding')->assertSee('Contents');
});

it('is off outside the built-in server by default', function () {
    Quote::factory()->create();

    get('/', ['Accept-Encoding' => 'gzip'])->assertOk()->assertHeaderMissing('Content-Encoding')->assertSee('Contents');
});
