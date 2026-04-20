<?php

namespace Contensio\Plugins\CodeInjection\Http\Controllers;

use Contensio\Plugins\CodeInjection\Support\InjectionConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function edit()
    {
        $config = InjectionConfig::all();
        return view('contensio-code-injection::admin.settings', compact('config'));
    }

    public function update(Request $request)
    {
        InjectionConfig::save([
            'head'       => $request->input('head',       ''),
            'body_start' => $request->input('body_start', ''),
            'body_end'   => $request->input('body_end',   ''),
        ]);

        return back()->with('success', 'Code injection settings saved.');
    }
}
