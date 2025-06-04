<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::truncate();
        $heading = true;
        $input_file = fopen("./public/data/employee.csv", "r");
        while (($record = fgetcsv($input_file, 1000, ",")) !== FALSE)
        {
            if (!$heading)
            {
                $employee = array(
                    'id'                    => $record['0'],
                    'nama'                  => $record['1'],
                    'username'              => $record['2'],
                    'email'                 => $record['3'],
                    'nip'                   => $record['4'],
                    'phone'                 => $record['5'],
                    'status_user_id'        => $record['6'],
                    'fungsi_direktorat_id'  => $record['7'],
                    'role_id'               => $record['8'],
                );
                Employee::create($employee);
            }
            $heading = false;
        }
        fclose($input_file);
        DB::statement("select setval('employees_id_seq',(SELECT MAX(id) FROM employees))");
    }
}
