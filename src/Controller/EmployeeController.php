<?php

namespace App\Controller;

use App\Model\Branch;
use App\Model\Employee;
use App\Model\EmployeePosition;

class EmployeeController
{
    public function index(array $query, array $data): array
    {
        $model = new Employee();

        return $model->getEmployees();
    }

    public function create(array $query, array $data): array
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
        $result = $model->addEmployee($data);

        if(!empty($result['error'])){
            http_response_code(500);
        }

        return $result;
    }

    public function show(array $query, array $data): array
    {
        $result = [];
        http_response_code(200);

        if (empty($data['id'])) {
            http_response_code(401);
            $result['error'] = 'Не указан id сотрудника';
        }

        http_response_code(200);
        $validateResult = $this->validate($data);

        if (is_string($validateResult)) {
            http_response_code(400);
            $result['error'] = $validateResult;

            return $result;
        }

        $model = new Employee();
        $result = $model->updateEmployee($data);

        if(!empty($result['error'])){
            http_response_code(500);
        }

        return $result;
    }

    public function update(array $query, array $data): array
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

        $branch = $branchModel->getBranch($data['branchId']);
        if (!$branch) {
            return "Филиал не существует";
        }

        $position = $positionModel->getEmployeePosition($data['employeePositionId']);
        if (!$position) {
            return "Должность не существует";
        }

        $name = explode(' ', $data['name']);

        if (count($name) < 2 || mb_strlen(trim($name[0]) < 3) || mb_strlen(trim($name[1])) < 3) {
            return "Имя должно содержать минимум 2 слова разделенных пробелом, каждое не менее 3 букв";
        }

        if ($data['isActive'] !== 'true' && $data['isActive'] !== 'false') {
            return "Не указан статус пользователя";
        }

        return true;
    }
}