<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        $data = $request->only([
            'site_name',
            'email',
            'phone',
            'address'
        ]);

        // Image Upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);

            $data['logo'] = $filename;
        }

        if ($setting) {
            $setting->update($data);
        } else {
            Setting::create($data);
        }

        return back()->with('success', 'Settings Updated');
    }
}
