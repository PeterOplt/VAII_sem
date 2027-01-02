<?php

namespace App\Controllers;

use App\Models\Race;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\HttpException;

class RaceController extends BaseController
{

    public function authorize(Request $request, string $action): bool
    {
        return $this->isAdmin();
    }

    public function index(Request $request): Response
    {
        $races = Race::getAll(null,[], 'raceDate ASC');
        return $this->html([
            'races' => $races,
        ]);
    }

    /**
     * Displays the form for editing an existing race.
     *
     * @return Response The response object containing the rendered form filled with the race data.
     * @throws HttpException If the edited race does not exist.
     */
    public function edit(Request $request): Response
    {
        $race = $this->findRace($request);

        return $this->html([
            'errors' => [],
            'values' => [
                'id' => $race->getId(),
                'name' => $race->getName(),
                'country' => $race->getCountry(),
                'location' => $race->getLocation(),
                'circuitName' => $race->getCircuitName(),
                'raceDate' => date(Race::DATE_FORMAT, strtotime($race->getRaceDate())),
                'laps' => $race->getLaps(),
                'description' => $race->getDescription(),
            ],
        ], 'form');
    }

    public function add(Request $request): Response
    {
        return $this->html(['errors' => [], 'values' => []], 'form');
    }

    public function delete(Request $request): Response
    {
        if(!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }
        $race = $this->findRace($request);
        $race->delete();
        return $this->redirect($this->url('race.index'));
    }

    public function save(Request $request): Response
    {
        if(!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }
        $race = (int)$request->value('id') > 0 ? $this->findRace($request) : new Race();

        $errors = Race::validate($request->post());
        if (!empty($errors)) {
            return $this->html([
                'errors' => $errors,
                'values' => array_filter($request->post(), 'is_string'),
            ], 'form');
        }
        $race->setFromRequest($request);
        $race->save();
        return $this->redirect($this->url('race.index'));
    }


    private function findRace(Request $request): Race
    {
        $id = (int)$request->value('id');
        $race = Race::getOne($id);
        if (!$race) {
            throw new HttpException(404, 'Race not found');
        }
        return $race;
    }

    private function isAdmin(): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }
}