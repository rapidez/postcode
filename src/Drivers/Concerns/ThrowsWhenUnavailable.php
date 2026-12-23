<?php

namespace Rapidez\Postcode\Drivers\Concerns;

use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;

trait ThrowsWhenUnavailable
{
    /**
     * These failures say nothing about the address, so they must not end up as a cached "not found".
     *
     * @throws RequestException
     */
    protected function throwWhenUnavailable(Response $response): void
    {
        $response->throwIf($response->serverError() || in_array($response->status(), [401, 403, 408, 429]));
    }
}
