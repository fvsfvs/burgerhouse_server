<?php

namespace App\Model;

use App\Kernel\Db;
use App\Kernel\Log;

class Branch
{
    public function getBranches()
    {
        $query = 'SELECT * FROM branches';

        return DB::query($query)->fetchAll();
    }

    public function getBranch($id)
    {
        $query = 'SELECT * FROM branches WHERE id = ?';

        return DB::query($query, [$id])->fetch();
    }

    public function addBranch($data)
    {
        try {
            $query = 'INSERT INTO branches (id, name, sbis_id) VALUES (?, ?, ?)';
            $bindigs = [$data['id'], $data['name'], $data['sbis_id']];

            DB::query($query, $bindigs);
        } catch (\Throwable $th) {
            return ['error' => 'Не удалось добавить филиал ' . $data['name']];
        }

        return ['data' => []];
    }

    public function updateBranch($data)
    {
        try {
            $query = 'UPDATE branches SET name = ?, sbis_id = ? WHERE id = ?';
            $bindigs = [$data['name'], $data['sbis_id'], $data['id']];

            DB::query($query, $bindigs);
        } catch (\Throwable $th) {
            return ['error' => 'Не удалось обновить филиал ' . $data['name']];
        }

        return ['data' => []];
    }

    public function upsert(array $data): true|string
    {
        try {
            $serverBranches = $this->getBranches();
            $serverBranchesIds = array_column($serverBranches, 'id');
            $serverBranchesNames = array_column($serverBranches, 'name');

            foreach ($data as $branch) {
                if (in_array($branch['id'], $serverBranchesIds)) {
                    $query = 'UPDATE branches SET name = ?, sbis_id = ? WHERE id = ?';
                    $bindings = [$branch['name'], $branch['sbisId'], $branch['id']];
                } else {
                    $query = "INSERT INTO branches (name, sbis_id) VALUES (?, ?)";
                    $bindings = [$branch['name'], $branch['sbisId']];
                }

                Db::query($query, $bindings);
            }
        } catch (\Throwable $e) {
            Log::write($e->getMessage());
            return 'Обновление филиалов завершилось с ошибкой';
        }

        return true;
    }
}