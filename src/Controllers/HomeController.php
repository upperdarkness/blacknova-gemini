<?php

declare(strict_types=1);

namespace BlackNova\Controllers;

use BlackNova\Core\Request;
use BlackNova\Core\Response;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        if ($request->session('user_id')) {
            return $this->redirect('/game');
        }

        return $this->view('home');
    }
}
