<?php

namespace App\Controller;

use App\Kernel\Db;
use App\Model\Branch;

class BranchController
{
    private Branch $model;

    public function __construct()
    {
        $this->model = new Branch();
    }

    public function index($query, $data)
    {
        $result['data'] = $this->model->getBranches();
        http_response_code(200);

        //file_put_contents('log.log', json_encode($result), FILE_APPEND);
        return $result;
    }

    public function show($query, $data) {
        if (empty($query['id']) || !is_numeric($query['id'])) {
            return ['error' => 'Неверный ID'];
        }

        $result['data'] = $this->model->getBranch($query['id']);
        http_response_code(200);

        return $result;
    }

    public function update($query, $data) {

        //file_put_contents('log.log', json_encode($data), FILE_APPEND);
        $validation = $this->validateBranches($data);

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

    private function validateBranches(array $data): true|string
    {
        foreach ($data as $branch) {
            if (!is_numeric($branch['id'])) {
                return 'Id филиала должен быть числом';
            }

            if (empty($branch['sbisId']) || !is_numeric($branch['sbisId'])) {
                return 'sbisId филиала должен быть числом больше 0';
            }

            if (empty($branch['name']) || !is_string($branch['name']) || empty(trim($branch['name']))) {
                return 'Каждый филиал должен содержать название';
            }
        }

        return true;
    }
}