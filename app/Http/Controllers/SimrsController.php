<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SimrsController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        return view('simrs.dashboard', [
            'user' => $user,
            'loginMethod' => $request->session()->get('login_method', 'password'),
            'portalProfile' => $request->session()->get('portal_oidc.profile'),
            'allMenus' => config('simrs.menus'),
        ]);
    }

    public function menu(Request $request, string $slug): View
    {
        $menu = config("simrs.menus.{$slug}");
        abort_unless(is_array($menu), 404);

        // Hak akses ditegakkan di server, bukan hanya disembunyikan dari sidebar.
        abort_unless($request->user()->canOpenMenu($slug), 403, 'Role Anda tidak punya akses ke menu "'.$menu['label'].'".');

        return view('simrs.menu', [
            'user' => $request->user(),
            'slug' => $slug,
            'menu' => $menu,
        ]);
    }
}
