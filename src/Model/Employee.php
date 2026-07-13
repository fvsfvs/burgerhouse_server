<?php

namespace App\Model;

use App\Kernel\Db;

class Employee
{
    public function getEmployees()
    {
        $query = 'SELECT * FROM employees';

        return DB::query($query)->fetchAll();
    }

    public function getEmployee($id)
    {
        $query = 'SELECT * FROM employees WHERE id = ?';

        return DB::query($query, [$id])->fetch();
    }

    public function addEmployee($data): array
    {
        try {
            $query = 'INSERT INTO employees (name, branch_id, position_id, password, is_active) VALUES (?, ?, ?, ?, ?)';

            $bindings = [
                $data['name'],
                $data['branchId'],
                $data['positionId'],
                hash('sha256', $data['password']),
                $data['isActive']
            ];

            Db::query($query, $bindings);
            $result['data'] = Db::query('SELECT * FROM employees ORDER BY created_at DESC LIMIT 1')->fetch();
        } catch (\Exception $e) {
            $result['error'] = "Не удалось создать сотрудника";
        }

        return $result;
    }

    public function updateEmployee($data): array
    {
        try {
            $query = 'UPDATE employees SET name = ?, branch_id = ?, position_id = ?, is_active = ?
                 WHERE id = ?';

            $bindings = [
                $data['name'],
                $data['branchId'],
                $data['positionId'],
                $data['isActive'],
                $data['id']
            ];

            Db::query($query, $bindings);
            $result['data'] = Db::query('SELECT * FROM employees ORDER BY created_at DESC LIMIT 1')->fetch();
        } catch (\Exception $e) {
            $result['error'] = "Не удалось обновить сотрудника";
        }

        return $result;
    }

    public function updateEmployeePassword($data): array
    {
        try {
            $query = 'UPDATE employees SET password = ? WHERE id = ?';
            Db::query($query, [hash('sha256', $data['password']), $data['id']]);
        } catch (\Exception $e) {
            $result['error'] = "Не удалось обновить пароль сотрудника";
        }

        return $result;
    }
}