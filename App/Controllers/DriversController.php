<?php

namespace App\Controllers;

use App\Models\Driver;
use App\Models\UserFavoriteDriver;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
class DriversController extends BaseController
{

    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'toggleFavorite' => $this->user->isLoggedIn(),
            'index' => true,
            default => false,
        };
    }

    public function index(Request $request) : Response
    {
        $drivers = Driver::getAll(null,[], 'lastName ASC');
        $favoriteDriversIds = [];

        if ($this->user->isLoggedIn()) {
           $favoriteDrivers = $this->user->getFavoriteDrivers();
           $favoriteDriversIds = array_map(fn($driver) => $driver->getId(), $favoriteDrivers);
        }

        return $this->html(['drivers' => $drivers, 'favoriteDriversIds' => $favoriteDriversIds]);
    }

    public function toggleFavorite(Request $request) : Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }

        $driverId = (int)$request->value('driverId');
        $driver = Driver::getOne($driverId);
        if (!$driver) {
            throw new HttpException(404, 'Driver not found');
        }
        $userId = $this->user->getIdentity()->getId();
        $existingFavorite = UserFavoriteDriver::findForUserAndDriver($userId, $driverId);
        if($existingFavorite !== null) {
            $existingFavorite->delete();
            $isFavorite = false;
        } else {
            $favorite = new UserFavoriteDriver();
            $favorite->setUserId($userId);
            $favorite->setDriverId($driverId);
            $favorite->save();
            $isFavorite = true;
        }
        return $this->json(['favorite' => $isFavorite]);
    }
}