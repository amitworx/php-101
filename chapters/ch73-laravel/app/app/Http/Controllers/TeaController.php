<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Tea\TeaShelf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class TeaController extends Controller
{
    public function index(Request $request, TeaShelf $shelf): View
    {
        $evening = $request->boolean('evening');

        return view('teas.index', ['teas' => $shelf->all(withoutCaffeine: $evening), 'evening' => $evening]);
    }

    public function show(string $slug, TeaShelf $shelf): View
    {
        $tea = $shelf->find($slug) ?? abort(404);

        return view('teas.show', ['slug' => $slug, 'tea' => $tea]);
    }
}
