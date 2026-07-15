<?php

namespace App\Model;

use App\Kernel\Db;

class Shift
{
    public function getMonthShifts(string $month, ?int $branch = null, ?int $employee = null): array
    {
        $branchCondition = ' AND s.branch_id = ?';
        $employeeCondition = ' AND s.employee_id = ?';
        $from = date('Y-m-d', strtotime($month));
        $to = date('Y-m-t', strtotime($branch));
        $query = 'SELECT s.*, e.name employee_name, e.is_active, p.name position_name, b.name branch_name
            FROM shifts s INNER JOIN employees e ON (s.employee_id = e.id)
            INNER JOIN employee_positions p ON (s.position_id = p.id)
            INNER JOIN branches b ON (s.branch_id = b.id)
            WHERE s.day BETWEEN ? AND ?';

        $bindings = [$from, $to];

        if ($branch) {
            $query .= $branchCondition;
            $bindings[] = $branch;
        }

        if ($employee) {
            $query .= $employeeCondition;
            $bindings[] = $employee;
        }

        return Db::query($query, $bindings)->fetchAll();
    }

    public function openShift(
        int $employeeId,
        int $branchId,
        int $positionId,
        string $day,
        string $time,
        string $lateReason = ""
    ): array
    {
        $result = [];

        if ($this->isShiftOpened($employeeId, $day)) {
            $result['error'] = "Смена уже открыта";

            return $result;
        }

        $realTime = date('H:i');
        try {
            $query = 'INSERT INTO shifts (employee_id, branch_id, position_id, day, start_time, real_start_time, late_reason) 
                VALUES (?, ?, ? ,?, ?, ?, ?)';
            $bindings = [$employeeId, $branchId, $positionId, $day, $time, $realTime, $lateReason];
            Db::query($query, $bindings);
        } catch(\Throwable $e) {
            $result['error'] = "Не удалось открыть смену";
        }

        return $result;
    }

    public function closeShift(int $shiftId, string $time, bool $isAutomatic = false): array
    {
        $result = [];

        if (!$this->isShiftExists($shiftId)) {
            $result['error'] = "Смена не открыта";

            return $result;
        }

        if ($this->isShiftClosed($shiftId)) {
            $result['error'] = "Смена уже закрыта";

            return $result;
        }

        $realTime = date('H:i');
        try {
            $query = 'UPDATE shifts SET end_time = ?, real_end_time = ?, is_close_automatic = ?
                WHERE id = ?';
            $bindings = [$time, $realTime, $isAutomatic, $shiftId];
            Db::query($query, $bindings);
        } catch(\Throwable $e) {
            $result['error'] = "Не удалось закрыть смену";
        }

        return $result;

    }

    private function isShiftClosed($shiftId): bool
    {
        $query = 'SELECT id FROM shifts WHERE id = ? AND end_time >= start_time';
        $bindings = [$shiftId];

        $closedShifts = Db::query($query, $bindings)->fetchAll();

        if ($closedShifts) {
            return true;
        }

        return false;
    }

    public function isShiftExists(int $shiftId): bool
    {
        $shift = Db::query('SELECT id FROM shifts WHERE id = ?',[$shiftId])->fetch();

        return !empty($shift);
    }

    public function getShiftById(int $shiftId)
    {
        return Db::query('SELECT * FROM shifts WHERE id = ?', [$shiftId])->fetch();
    }

    private function isShiftOpened($employeeId, $day) {

        $query = 'SELECT id FROM shifts WHERE day = ? AND employee_id = ? AND start_time > ?';
        $bindings = [$day, $employeeId, "00:00:00"];

        $openedShifts = Db::query($query, $bindings)->fetchAll();

        if ($openedShifts) {
            return true;
        }

        return false;
    }

    public function getEmployeeShiftByDay(int $employeeId, string $day): array
    {
        $query = 'SELECT id, start_time FROM shifts WHERE day = ? AND employee_id = ? LIMIT 1';
        $bindings = [$day, $employeeId];

        return Db::query($query, $bindings)->fetch();
    }
}