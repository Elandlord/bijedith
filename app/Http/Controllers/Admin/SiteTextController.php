<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteTextsRequest;
use App\SiteTexts;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;

class SiteTextController extends Controller
{
    public function edit(): Renderable
    {
        return view('admin.texts.edit', ['fields' => config('texts')]);
    }

    public function update(SiteTextsRequest $request, SiteTexts $texts): RedirectResponse
    {
        $texts->update($request->validated());

        return redirect()->route('admin.texts.edit')->with('success', 'De teksten zijn opgeslagen.');
    }
}
