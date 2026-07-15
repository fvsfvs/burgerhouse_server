<?php

namespace App\Model;

use App\Kernel\Db;
use App\Kernel\Log;

class Employee
{
    public function getEmployees(): array
    {
        $query = 'SELECT * FROM employees';

        return DB::query($query)->fetchAll();
    }

    public function getEmployee($id): array
    {
        $query = 'SELECT * FROM employees WHERE id = ?';

        return DB::query($query, [$id])->fetch();
    }

    public function upsert(array $data): true|string
    {
        try {
            $serverEmployees = $this->getEmployees();
            $serverEmployeesIds = array_column($serverEmployees, 'id');
            $serverEmployeesNames = array_column($serverEmployees, 'name');

            foreach ($data as $employee) {
                if (in_array($employee['id'], $serverEmployeesIds) && !in_array($employee['name'], $serverEmployeesNames)) {
                    $query = 'UPDATE employees SET name = ?, branch_id = ?, position_id = ?, is_active = ?, password = ?
                        WHERE id = ?';

                    $bindings = [
                        $employee['name'],
                        $employee['branch_id'],
                        $employee['position_id'],
                        $employee['is_active'],
                        $employee['password'],
                        $employee['id'],
                    ];

                    Db::query($query, $bindings);

                }else if (!in_array($employee['id'], $serverEmployeesIds) && in_array($employee['name'], $serverEmployeesNames)) {
                    $query = 'UPDATE employees SET branch_id = ?, position_id = ?, is_active = ?, password = ?
                        WHERE name = ?';

                    $bindings = [
                        $employee['branch_id'],
                        $employee['position_id'],
                        $employee['is_active'],
                        $employee['password'],
                        $employee['name'],
                    ];

                    Db::query($query, $bindings);

                } else if (!in_array($employee['id'], $serverEmployeesIds) && !in_array($employee['name'], $serverEmployeesNames)){
                    $query = 'INSERT INTO employees (name, branch_id, position_id, is_active, password)
                        VALUES (?, ?, ?, ?, ?)';

                    $bindings = [
                        $employee['name'],
                        $employee['branch_id'],
                        $employee['position_id'],
                        $employee['is_active'],
                        $employee['password']
                    ];

                    Db::query($query, $bindings);
                }
            }
        } catch (\Throwable $e) {
            Log::write($e->getMessage());
            return 'Обновление сотрудников завершилось с ошибкой';
        }

        return true;
    }

}