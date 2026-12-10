<?php

namespace App\Controllers;

use App\Models\FarmRecordModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function landing()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('site/landing', [
            'title' => 'AgroClimat Smart | Gestion agricole intelligente',
        ]);
    }

    public function dashboard()
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));
        if ($user === null) {
            session()->destroy();

            return redirect()->to(site_url('login'));
        }

        $records = (new FarmRecordModel())
            ->where('user_id', (int) $user['id'])
            ->orderBy('created_at', 'DESC')
            ->findAll();
        $recordsByType = [];
        foreach ($records as $record) {
            $record['data'] = json_decode($record['payload'], true, 512, JSON_THROW_ON_ERROR);
            $recordsByType[$record['record_type']][] = $record;
        }

        $sumField = static function (array $items, string $field): float {
            return array_reduce($items, static function (float $total, array $record) use ($field): float {
                $value = $record['data'][$field] ?? 0;

                return $total + (is_numeric($value) ? (float) $value : 0.0);
            }, 0.0);
        };
        $stockCategories = array_unique(array_filter(array_map(
            static fn (array $record): string => trim((string) ($record['data']['category'] ?? '')),
            $recordsByType['stocks'] ?? [],
        )));

        $moduleStats = [
            'parcels' => [
                'count' => count($recordsByType['parcelles-cultures'] ?? []),
                'area'  => $sumField($recordsByType['parcelles-cultures'] ?? [], 'area'),
            ],
            'livestock' => [
                'lots'    => count($recordsByType['elevage'] ?? []),
                'animals' => $sumField($recordsByType['elevage'] ?? [], 'count'),
            ],
            'stocks' => [
                'items'      => count($recordsByType['stocks'] ?? []),
                'categories' => count($stockCategories),
                'lastUpdate' => $recordsByType['stocks'][0]['created_at'] ?? null,
            ],
            'machinery' => [
                'items' => count($recordsByType['materiel'] ?? []),
                'hours' => $sumField($recordsByType['materiel'] ?? [], 'hours'),
            ],
            'finance' => [
                'operations' => count($recordsByType['finance'] ?? []),
                'amount'     => $sumField($recordsByType['finance'] ?? [], 'amount'),
                'lastDate'   => $recordsByType['finance'][0]['data']['date'] ?? null,
            ],
            'market' => [
                'listings' => count($recordsByType['marche'] ?? []),
            ],
        ];

        return view('Acceuil', [
            'user'         => $user,
            'recordsByType' => $recordsByType,
            'moduleStats'  => $moduleStats,
            'message'      => session()->getFlashdata('message'),
            'errors'       => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function index()
    {
        return $this->landing();
    }
}
