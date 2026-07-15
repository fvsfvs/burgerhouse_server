<?php

namespace App\Controller;

use App\Kernel\Log;
use App\Model\Branch;
use App\Model\Employee;
use App\Model\EmployeePosition;

class EmployeeController
{
    public function index(array $query, array $data): array
    {
        $model = new Employee();

        $result['data'] = $model->getEmployees();
        http_response_code(200);

        return $result;
    }

    public function update(array $query, array $data): array
    {
        $result = [];
        http_response_code(200);
        $validateResult = $this->validate($data);

        if (is_string($validateResult)) {

            http_response_code(400);
            $result['error'] = $validateResult;

            return $result;
        }

        $model = new Employee();
        $upsertResult = $model->upsert($data);

        if (is_string($upsertResult)) {
            http_response_code(500);
            return ['error' => $upsertResult];
        }

        return ['data' => [], 'error' => ''];
    }

    public function show(array $query, array $data): array
    {
        $result = [];
        $model = new Employee();
        http_response_code(200);

        if (empty($data['id'])) {
            http_response_code(401);
            $result['error'] = 'Не указан id сотрудника';
        }

        $employee = $model->getEmployee($data['id']);
        if ($employee) {
            $result['data'] = $employee;
        } else {
            http_response_code(404);
            $result['error'] = 'Сотрудник не найден';
        }

        return $result;
    }

    private function validate(array $data): true|string
    {
        $branchModel = new Branch();
        $positionModel = new EmployeePosition();

        foreach ($data as $employee) {
            $branch = $branchModel->getBranch($employee['branch_id']);

            if (!$branch) {
                return "Филиал не существует";
            }

            $position = $positionModel->getEmployeePosition($employee['position_id']);
            if (!$position) {
                return "Должность не существует";
            }

            $name = explode(' ', $employee['name']);

            Log::write($employee['name'] . ' ' . $name[0] . ' ' . $name[1]);
            if (count($name) < 2 || mb_strlen(trim($name[0]) < 3) || mb_strlen(trim($name[1])) < 3) {
                return "Имя должно содержать минимум 2 слова разделенных пробелом, каждое не менее 3 букв";
            }

            if ($employee['is_active'] !== true && $employee['is_active'] !== false) {
                return "Не указан статус пользователя";
            }
        }

        return true;
    }
}