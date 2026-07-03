<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Domain\Link\Repositories\LinkRepositoryInterface;
use App\Domain\Link\Events\UrlRedirected;

class RedirectController extends Controller
{
    public function __construct(private readonly LinkRepositoryInterface $linkRepository)
    {}

    public function __invoke(Request $request, string $code)
    {
        $link = $this->linkRepository->findByCode($code);

        if (!$link) {
            abort(404);
        }

        UrlRedirected::dispatch($link, $request->ip() ?? 'unknown');

        return redirect()->away($link->url);
    }
}
