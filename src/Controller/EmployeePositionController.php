<?php

namespace App\Controller;

use App\Model\EmployeePosition;

class EmployeePositionController
{
    private EmployeePosition $model;
    public function __construct()
    {
        $this->model = new EmployeePosition();
    }
    public function index($query, $data)
    {
        $result['data'] = $this->model->getEmployeePositions();
        http_response_code(200);

        return $result;
    }

    public function show($query, $data) {
        if (empty($query['id']) || !is_numeric($query['id'])) {
            return ['error' => 'Неверный ID'];
        }

        $result['data'] = $this->model->getEmployeePosition($query['id']);
        http_response_code(200);

        return $result;
    }

    public function update($query, $data) {

        //file_put_contents('log.log', json_encode($data), FILE_APPEND);
        $validation = $this->validatePositions($data);

        if (is_string($validation)) {
            http_response_code(400);
            return ['error' => $validation];
        }

        $upsertResult = $this->model->upsert($data);
        //file_put_contents('log.log', $upsertResult . "\n", FILE_APPEND);

        if (is_string($upsertResult)) {
            http_response_code(500);
            return ['error' => $upsertResult];
        }

        http_response_code(200);
        //file_put_contents('log.log', "success \n", FILE_APPEND);
        return ['data' => []];
    }

    private function validatePositions(array $data): true|string
    {
        foreach ($data as $position) {
            if (!is_numeric($position['id'])) {
                return 'Id позиции должны быть числом';
            }
            if (empty($position['name']) || !is_string($position['name']) || empty(trim($position['name']))) {
                return 'Каждая должность должна содержать название';
            }
        }

        return true;
    }
}