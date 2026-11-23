<?php

/** @noinspection AnonymousFunctionStaticInspection */
/** @noinspection NullPointerExceptionInspection */
/** @noinspection PhpFieldAssignmentTypeMismatchInspection */
/** @noinspection PhpPossiblePolymorphicInvocationInspection */
/** @noinspection PhpUndefinedClassInspection */
/** @noinspection PhpUnhandledExceptionInspection */
/** @noinspection PhpVoidFunctionResultUsedInspection */
/** @noinspection StaticClosureCanBeUsedInspection */
declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 guanguans<ityaozm@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * @see https://github.com/guanguans/laravel-exception-notify
 */

use Guanguans\LaravelExceptionNotify\Pipes\SprintfHtmlPipe;
use Guanguans\LaravelExceptionNotify\Pipes\SprintfMarkdownPipe;

it('can escape html in the content', function (): void {
    expect(
        (new SprintfHtmlPipe)->handle(collect(), fn (): string => '{"Message": "</pre><b data-x=1>"}')
    )->toString()->toBe('<pre style="overflow: auto;">{&quot;Message&quot;: &quot;&lt;/pre&gt;&lt;b data-x=1&gt;&quot;}</pre>');
})->group(__DIR__, __FILE__);

it('can keep markdown content unescaped', function (): void {
    expect(
        (new SprintfMarkdownPipe)->handle(collect(), fn (): string => '{"Message": "<b>"}')
    )->toString()->toBe("```\n{\"Message\": \"<b>\"}\n```");
})->group(__DIR__, __FILE__);
