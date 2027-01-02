<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Race;
use App\Models\Driver;
use App\Models\Prediction;
use App\Models\User;
use Framework\Http\HttpException;

class FantasyController extends BaseController
{

    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index', 'save', 'delete' => $this->user->isLoggedIn(),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        $session = $this->app->getSession();
        $error = $session->get('predictionError');
        $session->remove('predictionError');
        $editId = (int)$request->value('edit');
        $editing = new Prediction();
        if ($editId > 0) {
            $found = $this->findOwnPrediction($editId);
            if (!$found->getRace()->predictionClosed()) {
                $editing = $found;
            }
        }

        return $this->html($this->viewData() + ['error' => $error , 'editing' => $editing]);
    }

    private function viewData(): array
    {
        $races = Race::getAll('raceDate > ?', [date('Y-m-d H:i:s' , time() + Race::DEADLINE_DIFF)], 'raceDate ASC');
        $drivers = Driver::getAll(null,[], 'lastName ASC');
        $predictions = Prediction::getAll('userId = ?', [$this->getCurrentUserId()], 'createdAt DESC');
        $topUsers = User::getTopUsers(5);
        $currentUserId = $this->getCurrentUserId();
        return [
            'races' => $races,
            'drivers' => $drivers,
            'predictions' => $predictions,
            'topUsers' => $topUsers,
            'currentUserId' => $currentUserId
        ];
    }

    public function delete(Request $request): Response {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }
        $prediction = $this->findOwnPrediction((int)$request->value('id'));

        if ($prediction->getRace()?->predictionClosed()) {
            throw new HttpException(400, 'Predikcia sa nedá zmazať.');
        }

        $prediction->delete();
        return $this->redirect($this->url('fantasy.index'));
    }

    public function save(Request $request): Response
    {
        if(!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }
        $id = (int)$request->value('id');
        if($id > 0) {
            $prediction = $this->findOwnPrediction($id);
            if ($prediction->getRace()?->predictionClosed()) {
                $this->app->getSession()->set('predictionError', 'Predikcia sa nedá uložiť, pretože predikcie sú uzatvorené.');
                return $this->redirect($this->url('fantasy.index'));
            }
        } else {
            $prediction = new Prediction();
        }

        $error = Prediction::validate($request->post());
        if ($error !== null) {
            $this->app->getSession()->set('predictionError', $error);
            return $this->redirect($this->url('fantasy.index'));
        }

        $prediction->setFromRequest($request);
        $prediction->setUserId($this->getCurrentUserId());


        $error = null;
        $race = Race::getOne($prediction->getRaceId());
        if ($race === null) {
            $error = 'Predikcia sa nedá uložiť, pretože preteky neexistujú.';
        } else if($race->predictionClosed()) {
            $error = 'Predikcia sa nedá uložiť, pretože predikcie sú uzatvorené.';
        } else {
            $existing = Prediction::findForUserAndRace($this->getCurrentUserId(), $prediction->getRaceId());
            if ($existing !== null && $existing->getId() !== $prediction->getId()) {
                $error = 'Predikcia pre tieto preteky už existuje.';
            }
        }

        if ($error !== null) {
            $this->app->getSession()->set('predictionError', $error);
            return $this->redirect($this->url('fantasy.index'));
        }

        $prediction->save();

        return $this->redirect($this->url('fantasy.index'));
    }

    private function findOwnPrediction(int $id): Prediction
    {
        $prediction = Prediction::getOne($id);
        if (!$prediction || $prediction->getUserId() !== $this->getCurrentUserId()) {
            throw new HttpException(404, 'Prediction not found');
        }
        return $prediction;
    }

    private function getCurrentUserId(): int
    {
        return $this->user->getIdentity()->getId();
    }
}