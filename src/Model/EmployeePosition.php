<?php

namespace App\Model;

use App\Kernel\Db;

class EmployeePosition
{
    public function getEmployeePositions()
    {
        return DB::query('SELECT * FROM employee_positions')->fetchAll();
    }

    public function getEmployeePosition($id)
    {
        return DB::query('SELECT * FROM employee_positions WHERE id = ?', [$id])->fetch();
    }

    public function getEmployeePositionByName($name)
    {
        return DB::query('SELECT * FROM employee_positions WHERE name = ?', [$name])->fetch();
    }

    public function upsert(array $data): true|string
    {
        try {
            $serverPositions = $this->getEmployeePositions();
            $serverPositionsIds = array_column($serverPositions, 'id');
            //file_put_contents('log.log', json_encode($serverPositionsIds) . "\n", FILE_APPEND);
            foreach ($data as $position) {
                if (in_array($position['id'], $serverPositionsIds)) {
                    $query = 'UPDATE employee_positions SET name = ? WHERE id = ?';
                    $bindings = [$position['name'], $position['id']];
                } else {
                    $query = "INSERT INTO employee_positions (name) VALUES (?)";
                    $bindings = [$position['name']];
                }

                Db::query($query, $bindings);
            }
        } catch (\Throwable $e) {
            //return $e->getMessage();
            return 'Обновление должностей завершилось с ошибкой';
        }

        return true;
    }
}