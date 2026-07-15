<?php

namespace App\Model;

use App\Kernel\Db;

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
            file_put_contents('log.log', json_encode($data) . "\n", FILE_APPEND);
            foreach ($data as $employee) {
                if (in_array($employee['id'], $serverEmployeesIds)) {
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
                } else {
                    $query = 'INSERT INTO employees (name, branch_id, position_id, is_active, password)
                        VALUES (?, ?, ?, ?, ?)';

                    $bindings = [
                        $employee['name'],
                        $employee['branch_id'],
                        $employee['position_id'],
                        $employee['is_active'],
                        $employee['password']
                    ];
                }

                Db::query($query, $bindings);
            }
        } catch (\Throwable $e) {
            file_put_contents('log.log', $e->getMessage() . "\n", FILE_APPEND);
            return 'Обновление сотрудников завершилось с ошибкой';
        }

        return true;
    }

}