<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Race;
class CalendarController extends BaseController
{
    public function index(Request $request) : Response
    {
        $data = $this->readData($request);

        return $this->html([
            'races' => $this->findRaces($data['text'], $data['status']),
            'text' => $data['text'],
            'status' => $data['status']
        ]);

    }

    /**
     * Finds races based on search text and status.
     *
     * @param string $text
     * @param string $status
     * @return array
     */
    private function findRaces(string $text, string $status) : array {
        $conditions = [];
        $params = [];

        if ($text !== '') {
            $conditions[] = '(name LIKE ? OR Country LIKE?)';
            $params[] = "%$text%";
            $params[] = "%$text%";
        }

        if($status === 'upcoming') {
            $conditions[] = 'raceDate > ?';
            $params[] = date('Y-m-d H:i:s');
        } elseif ($status === 'past') {
            $conditions[] = 'raceDate < ?';
            $params[] = date('Y-m-d H:i:s');
        }
        $where = $conditions ? implode(' AND ', $conditions) : null;
        return Race::getAll($where, $params, 'raceDate ASC');
    }

    /**
     * Filters the races based on the provided request.
     *
     * @param Request $request
     * @return Response
     */
    public function filter(Request $request) : Response
    {
        $data = $this->readData($request);

        return $this->html([
            'races' => $this->findRaces($data['text'], $data['status']),
        ]);
    }

    private function readData(Request $request): array
    {
        $text = $request->get('text');
        $text = is_string($text) ? trim($text) : '';

        $status = $request->get('status');
        if (!in_array($status, ['all', 'upcoming', 'past'], true)) {
            $status = 'all';
        }
        return ['text' => $text, 'status' => $status];
    }
}