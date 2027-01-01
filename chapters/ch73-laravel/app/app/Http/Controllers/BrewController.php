<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\BrewRequest;
use App\Tea\TeaShelf;
use Illuminate\Http\RedirectResponse;

final class BrewController extends Controller
{
    public function store(BrewRequest $request, TeaShelf $shelf): RedirectResponse
    {
        $grams = $shelf->gramsFor($request->integer('cups'));

        return redirect()
            ->route('teas.show', $request->validated('tea'))
            ->with('status', "You need $grams grams. Enjoy!");
    }
}
