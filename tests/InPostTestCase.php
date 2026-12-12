<?php

namespace Xgrz\InPost\Tests;

use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use Xgrz\InPost\InPostServiceProvider;

abstract class InPostTestCase extends TestCase
{

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function getEnvironmentSetUp($app): void
    {
        // @phpstan-ignore larastan.noEnvCallsOutsideOfConfig
        $app['config']->set('inpost.organization', env('INPOST_API_ORGANIZATION'));
        // @phpstan-ignore larastan.noEnvCallsOutsideOfConfig
        $app['config']->set('inpost.token', env('INPOST_API_TOKEN'));
        // @phpstan-ignore larastan.noEnvCallsOutsideOfConfig
        $app['config']->set('inpost.url', env('INPOST_API_URL'));

        $app['config']->set('inpost.widget', 'WIDGET-TOKEN');
        $app['config']->set('inpost.minimum_insurance_value', 500);
        $app['config']->set('inpost.synchronize_points_chunk_size', 500);
        $app['config']->set('inpost.cache.statuses.key', 'inpost-statuses');
        $app['config']->set('inpost.cache.statuses.ttl', 86400);
        $app['config']->set('inpost.cache.services.key', 'inpost-services');
        $app['config']->set('inpost.cache.services.ttl', 86400);
        $app['config']->set('inpost.label_type', 'A6');
        $app['config']->set('inpost.label_format', 'pdf');
        $app['config']->set('inpost.webhook_ip_restriction', '91.216.25.0/24');
    }

    protected function getPackageProviders($app): array
    {
        return [
            InPostServiceProvider::class,
        ];
    }

    public function fakeOrganizationsResponse(): array
    {
        return ['*' => Http::response(self::fromFile('OrganizationResponse.json'))];
    }

    public function fakeStatusesResponse(): array
    {
        return ['*' => Http::response(self::fromFile('StatusesResponse.json'))];
    }

    public function fakeServicesResponse(): array
    {
        return ['*' => Http::response(self::fromFile('ServicesResponse.json'))];
    }

    public function fakeCostCentersListResponse(): array
    {
        return ['*' => Http::response(self::fromFile('CostCentersListResponse.json'))];
    }

    public function fakeCostCenterCreateResponse(): array
    {
        return ['*' => Http::response(self::fromFile('CostCenterCreateResponse.json'), 201)];
    }

    public function fakeCostCenterDetailsResponse(): array
    {
        return ['*' => Http::response(self::fromFile('CostCenterDetailsResponse.json'))];
    }

    public function fakeCostCenterUpdateResponse(): array
    {
        return ['*' => Http::response(self::fromFile('CostCenterUpdateResponse.json'))];
    }

    public function fakeTrackingResponse(): array
    {
        return ['*' => Http::response(self::fromFile('TrackingResponse.json'))];
    }

    public function fakeTrackingErrorResponse(): array
    {
        return ['*' => Http::response(self::fromFile('TrackingErrorResponse.json'), 404)];
    }

    public function fakeSendingMethodsResponse(): array
    {
        return ['*' => Http::response(self::fromFile('SendingMethodsResponse.json'))];
    }

    public function fakePointsResponse(): array
    {
        return ['*' => Http::response(self::fromFile('PointsResponse.json'))];
    }

    public function fakePointResponse(): array
    {
        return ['*' => Http::response(self::fromFile('PointResponse.json'))];
    }

    public function fakeRequestPayload($fileName): array
    {
        return json_decode(file_get_contents(__DIR__ . '/JsonRequests/' . $fileName), true);
    }

    public function fakeDispatchOrderListResponse(): array
    {
        return ['*' => Http::response(self::fromFile('DispatchOrderListResponse.json'))];
    }

    public function fakeCreateDispatchOrderResponse(): array
    {
        return ['*' => Http::response(self::fromFile('CreateDispatchOrderResponse.json'))];
    }

    protected function fromFile(string $file): array
    {
        return json_decode(file_get_contents(__DIR__ . '/JsonResponses/' . $file), true);
    }

}

