<?php

namespace App\Controllers;

use App\Models\FarmRecordModel;

class FarmActions extends BaseController
{
    private const ACTIONS = [
        'parcelles-cultures' => [
            'name' => ['required', 'Nom de la parcelle', 'text', 80],
            'crop' => ['required', 'Culture', 'text', 80],
            'area' => ['required', 'Surface (ha)', 'number', 12],
        ],
        'elevage' => [
            'name' => ['required', 'Nom du lot', 'text', 80],
            'animal' => ['required', 'Type d’animal', 'text', 60],
            'count' => ['required', 'Nombre d’animaux', 'number', 10],
        ],
        'stocks' => [
            'name' => ['required', 'Article', 'text', 100],
            'category' => ['required', 'Catégorie', 'text', 60],
            'quantity' => ['required', 'Quantité', 'number', 12],
        ],
        'materiel' => [
            'name' => ['required', 'Matériel', 'text', 100],
            'hours' => ['required', 'Heures d’utilisation', 'number', 12],
            'status' => ['required', 'État', 'text', 40],
        ],
        'finance' => [
            'name' => ['required', 'Libellé', 'text', 100],
            'amount' => ['required', 'Montant', 'number', 12],
            'date' => ['required', 'Date', 'date', 10],
        ],
        'marche' => [
            'name' => ['required', 'Titre de l’annonce', 'text', 100],
            'quantity' => ['required', 'Quantité proposée ou recherchée', 'text', 60],
            'details' => ['required', 'Description', 'textarea', 500],
        ],
    ];

    public function create(string $type)
    {
        if (! isset(self::ACTIONS[$type])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $payload = $this->validatedPayload($type);
        if ($payload === null) {
            return redirect()->to(site_url('/#' . $type))
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }

        $record = new FarmRecordModel();
        if (! $record->insert([
            'user_id'     => (int) session()->get('user_id'),
            'record_type' => $type,
            'payload'     => json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            'created_at'  => date('Y-m-d H:i:s'),
        ])) {
            return redirect()->to(site_url('/#' . $type))
                ->with('errors', $record->errors() ?: ['record' => 'L’enregistrement a échoué.']);
        }

        return redirect()->to(site_url('/#' . $type))
            ->with('message', 'Élément enregistré dans votre exploitation.');
    }

    public function update(int $recordId)
    {
        $record = (new FarmRecordModel())
            ->where('id', $recordId)
            ->where('user_id', (int) session()->get('user_id'))
            ->first();

        if ($record === null || ! isset(self::ACTIONS[$record['record_type']])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $type    = $record['record_type'];
        $payload = $this->validatedPayload($type);
        if ($payload === null) {
            return redirect()->to(site_url('/#' . $type))
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }

        $records = new FarmRecordModel();
        $records->where('user_id', (int) session()->get('user_id'));
        if (! $records->update($recordId, [
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        ])) {
            return redirect()->to(site_url('/#' . $type))
                ->with('errors', $records->errors() ?: ['record' => 'La modification a échoué.']);
        }

        return redirect()->to(site_url('/#' . $type))
            ->with('message', 'Élément modifié.');
    }

    public function delete(int $recordId)
    {
        $records = new FarmRecordModel();
        $record  = $records
            ->where('id', $recordId)
            ->where('user_id', (int) session()->get('user_id'))
            ->first();

        if ($record === null || ! isset(self::ACTIONS[$record['record_type']])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $type = $record['record_type'];
        if (! $records->delete($recordId)) {
            return redirect()->to(site_url('/#' . $type))
                ->with('errors', ['record' => 'La suppression a échoué.']);
        }

        return redirect()->to(site_url('/#' . $type))
            ->with('message', 'Élément supprimé.');
    }

    private function validatedPayload(string $type): ?array
    {
        $rules   = [];
        $payload = [];
        foreach (self::ACTIONS[$type] as $field => [$required, $label, $inputType, $limit]) {
            $rules[$field] = ($required === 'required' ? 'required' : 'permit_empty')
                . '|max_length[' . $limit . ']';
            if ($inputType === 'number') {
                $rules[$field] .= $field === 'count' ? '|integer|greater_than[0]' : '|numeric|greater_than[0]';
            } elseif ($inputType === 'date') {
                $rules[$field] .= '|valid_date[Y-m-d]';
            }
            $payload[$field] = trim((string) $this->request->getPost($field));
        }

        if (! $this->validate($rules)) {
            return null;
        }

        return $payload;
    }

    public function contact()
    {
        $rules = [
            'listing' => 'required|max_length[120]',
            'message' => 'required|min_length[5]|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('/#marche'))
                ->with('errors', $this->validator->getErrors());
        }

        $record = new FarmRecordModel();
        if (! $record->insert([
            'user_id'     => (int) session()->get('user_id'),
            'record_type' => 'contact',
            'payload'     => json_encode([
                'listing' => trim((string) $this->request->getPost('listing')),
                'message' => trim((string) $this->request->getPost('message')),
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            'created_at'  => date('Y-m-d H:i:s'),
        ])) {
            return redirect()->to(site_url('/#marche'))
                ->with('errors', $record->errors() ?: ['contact' => 'Votre demande n’a pas pu être enregistrée.']);
        }

        return redirect()->to(site_url('/#marche'))
            ->with('message', 'Votre demande de contact a été enregistrée. Elle n’a pas été envoyée à l’annonceur.');
    }
}
