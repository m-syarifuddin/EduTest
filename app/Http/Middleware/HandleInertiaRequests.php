<?php

namespace App\Http\Middleware;

use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            //session
            'session' => [
                'status' 	=> fn () => $request->session()->get('status'),
                'success'   => fn () => $request->session()->get('success'),
                'error'    	=> fn () => $request->session()->get('error'),
            ],
            //user authenticated
            'auth'  =>[
                'user'          => auth()->user() ?   auth()->user() : null,
                'student'       => auth()->guard('student')->user()  ?   auth()->guard('student')->user() : null,
            ],
            'school' => function () {
                $settings = Schema::hasTable('school_settings')
                    ? SchoolSetting::first()
                    : null;

                return [
                    'name' => $settings ? $settings->school_name : 'EduTest',
                    'logo_url' => $settings && $settings->logo_path
                        ? Storage::disk('public')->url($settings->logo_path)
                        : null,
                ];
            },
        ]);
    }
}
