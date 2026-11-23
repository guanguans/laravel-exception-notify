<?php

declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/laravel-exception-notify
 */

namespace Guanguans\LaravelExceptionNotify\Pipes;

use Guanguans\LaravelExceptionNotify\Support\Traits\WithPipeArgs;
use Illuminate\Support\Collection;
use Illuminate\Support\Stringable;

class SprintfHtmlPipe
{
    use WithPipeArgs;

    /**
     * @api
     *
     * @param \Illuminate\Support\Collection<string, array<string, mixed>> $collectors
     */
    public function handle(
        Collection $collectors,
        \Closure $next,
        string $format = '<pre style="overflow: auto;">%s</pre>'
    ): Stringable {
        // The content carries request data and exception messages: escape it, it is rendered as HTML.
        return str(\sprintf($format, e((string) $next($collectors))));
    }
}
