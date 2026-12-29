<?php

namespace App\Controllers;

use App\Models\Driver;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
class DriversController extends BaseController
{
    public function index(Request $request) : Response
    {
        $drivers = Driver::getAll(null,[], 'lastName ASC');
        return $this->html(['drivers' => $drivers]);
    }
}