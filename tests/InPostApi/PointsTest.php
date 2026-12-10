<?php

namespace Xgrz\InPost\Tests\InPostApi;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Xgrz\InPost\Facades\InPost;
use Xgrz\InPost\Tests\InPostTestCase;

class PointsTest extends InPostTestCase
{
    use RefreshDatabase;

    public function test_api_call_to_fetch_points_without_query()
    {
        Http::fake($this->fakePointsResponse());
        InPost::points();

        Http::assertSent(fn($request) => $request->url() === 'https://sandbox-api-shipx-pl.easypack24.net/v1/points');
        Http::assertSent(fn($request) => $request->method() === 'GET');
        Http::assertSent(fn($request) => $request->hasHeader('Authorization', 'Bearer INPOST-TOKEN'));
        Http::assertSent(fn($request) => $request->hasHeader('Accept', 'application/json'));
        Http::assertSent(fn($request) => $request->hasHeader('Content-Type', 'application/json'));
        Http::assertSent(fn($request) => $request->hasHeader('Accept-Language', 'pl-PL'));
    }

    public function test_api_call_to_fetch_points_with_name_search()
    {
        Http::fake($this->fakePointsResponse());
        InPost::points(['name' => 'WAW365']);

        Http::assertSent(fn($request) => $request->url() === 'https://sandbox-api-shipx-pl.easypack24.net/v1/points?name=WAW365');;
    }

    public function test_api_call_to_fetch_points_with_multiple_values_search()
    {
        Http::fake($this->fakePointsResponse());
        InPost::points(['name' => ['WAW365', 'WAW366']]);

        Http::assertSent(fn($request) => urldecode($request->url()) === 'https://sandbox-api-shipx-pl.easypack24.net/v1/points?name=WAW365,WAW366');
    }

}
