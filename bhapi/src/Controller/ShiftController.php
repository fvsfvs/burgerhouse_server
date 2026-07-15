<?php

namespace App\Controller;

use App\Enums\Roles;
use App\Kernel\Auth;
use App\Model\Branch;
use App\Model\Employee;
use App\Model\EmployeePosition;
use App\Model\Shift;

class ShiftController
{
    private Shift $model;
    public function __construct()
    {
        $this->model = new Shift();
    }
    public function openShift(array $query, array $data)
    {
        $result = [];
        $validation = $this->validateOpenShiftRequest($data);

        if (is_string($validation)) {
            $result['error'] = $validation;

            return $result;
        }

        return $this->model->openShift(
            $data['employeeId'],
            $data['branchId'],
            $data['positionId'],
            $data['day'],
            $data['time'],
            $data['lateReason'] ?? ""
        );
    }

    public function closeShift(array $query, array $data): array
    {
        $result = [];
        $validation = $this->validateCloseShiftRequest($data);

        if (is_string($validation)) {
            $result['error'] = $validation;

            return $result;
        }

        $data['isAutomatic'] = $data['isAutomatic'] ?? false;

        return $this->model->closeShift(
            $data['shiftId'],
            $data['time'],
            (bool)$data['isAutomatic'],
        );
    }

    public function getOneShift(array $query, array $data): array
    {
        $result = [];
        $validation = $this->validateGetOneShiftRequest($data);

        if (is_string($validation)) {
            $result['error'] = $validation;

            return $result;
        }

        $result['data'] = $this->model->getShiftById($data['shiftId']);

        return $result;
    }

    private function validateGetOneShiftRequest(array $data): true|string
    {
        if (empty($data['employeeId']) || !is_numeric($data['employeeId'])) {
            return "Не указан неверный id сотрудника";
        }

        $pattern = '/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/';
        if (empty($data['day']) || !preg_match($pattern, $data['day'])) {
            return "Неправильный формат даты смены";
        }

        return true;
    }

    private function validateOpenShiftRequest(array $data): true|string
    {
        $app = Auth::getApp();
        $time = date('Y-m-d H:i');
        $branchModel = new Branch();
        $positionModel = new EmployeePosition();
        $employeeModel = new Employee();

        if (empty($data['employeeId']) || !is_numeric($data['employeeId'])) {
            return "Не указан или неверный id сотрудника";
        }

        if (empty($data['branchId']) || !is_numeric($data['branchId'])) {
            return "Не указан неверный id филиала";
        }

        if (empty($data['positionId']) || !is_numeric($data['positionId'])) {
            return "Не указан неверный id должности сотрудника";
        }

        $branch = $branchModel->getBranch($data['branchId']);
        if (!$branch) {
            return "Филиал не существует";
        }

        $position = $positionModel->getEmployeePosition($data['positionId']);
        if (!$position) {
            return "Должность не существует";
        }

        $employee = $employeeModel->getEmployee($data['employeeId']);
        if (!$employee) {
            return "Сотрудник не существует";
        }

        $pattern = '/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/';
        if (empty($data['day']) || !preg_match($pattern, $data['day'])) {
            return "Неправильный формат даты смены";
        }

        $pattern = '/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/';
        if (empty($data['time']) || !preg_match($pattern, $data['time'])) {
            return "Неправильный формат времени начала смены";
        }

        if ($app['role_name'] !== Roles::ADMIN->value) {

            $today = date('Y-m-d');

            if ($today !== $data['day']) {
                return "Дата не соответствует сегодняшней";
            }

            if ($time > $data['time'] && empty($data['lateReason'])) {
                return "Не указана причина опоздания";
            }
        }

        return true;
    }

    private function validateCloseShiftRequest(array $data): true|string
    {
        if (empty($data['shiftId']) || !is_numeric($data['shiftId'])) {
            return "Не указан или неверный id смены";
        }

        $pattern = '/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/';
        if (!preg_match($pattern, $data['time'])) {
            return "Неправильный формат времени кончания смены";
        }

        if (isset($data['isAutomatic']) && ($data['isAutomatic'] > 1 || $data['isAutomatic'] < 0)) {
            return "Неправильный формат признака автоматического закрытия смены, не 0 и не 1";
        }

        $model = new Shift();
        $openedShift = $model->getShiftById($data['shiftId']);

        if (empty($openedShift) || $data['time'] < $openedShift['start_time']) {
            return "Смена не открыта или время закрытия смены меньше времени открытия";
        }

        return true;
    }
}