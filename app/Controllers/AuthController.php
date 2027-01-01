<?php

namespace App\Controllers;

use App\Models\PlanModel;

/**
 * AuthController - Handles authentication views redirect
 *
 * Login/Register views are handled by Shield automatically
 * via Config\Auth::$views configuration.
 */
class AuthController extends BaseController
{
    /**
     * Root URL: halaman depan billing ApotekPOS, atau dashboard bila sudah login
     */
    public function login()
    {
        if (auth()->loggedIn()) {
            return redirect()->to('/dashboard');
        }

        return view('home', [
            'title' => 'Billing ApotekPOS',
            'plans' => (new PlanModel())->getActivePlans(),
        ]);
    }
}
