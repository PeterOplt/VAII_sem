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
        $text = trim((string)$request->get('text'));
        $status = $request->get('status');
        if (!in_array($status, ['all', 'upcoming', 'past'], true)) {
            $status = 'all';
        }
        return $this->html([
            'races' => $this->findRace($text, $status),
            'text' => $text,
            'status' => $status
        ]);

    }

    /**
     * Finds races based on search text and status.
     *
     * @param string $text
     * @param string $status
     * @return array
     */
    private function findRace(string $text, string $status) : array {
        $conditions = [];
        $params = [];

        if ($text !== '') {
            $conditions[] = '(name LIKE ? OR Country LIKE?)';
            $params[] = "%$text%";
            $params[] = "%$text%";
        }

        if($status === 'upcoming') {
            $conditions[] = 'raceDate > NOW()';
        } elseif ($status === 'past') {
            $conditions[] = 'raceDate < NOW()';
        }
        $where = $conditions ? implode(' AND ', $conditions) : null;
        return Race::getAll($where, $params, 'raceDate ASC');
    }
}