<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Contract;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем администратора
        $admin = User::create([
            'name' => 'Администратор',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // Правильное хеширование
        ]);

        // Создаем тестового пользователя
        $user = User::create([
            'name' => 'Тестовый Пользователь',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);

        // Создаем отделы
        $departments = [
            ['name' => 'Следственный отдел'],
            ['name' => 'Технический отдел'],
            ['name' => 'Проектный отдел'],
        ];

        foreach ($departments as $departmentData) {
            Department::create($departmentData);
        }

        // Создаем сотрудников
        $employees = [
            [
                'name' => 'Иванов Иван Иванович',
                'position' => 'Главный конструктор',
                'department_id' => 1,
                'category' => 'конструктор',
                'attributes' => '5 авторских свидетельств'
            ],
            [
                'name' => 'Петров Петр Петрович',
                'position' => 'Инженер-проектировщик',
                'department_id' => 2,
                'category' => 'инженер',
                'attributes' => 'Специализация: системы вентиляции'
            ],
            [
                'name' => 'Сидорова Анна Михайловна',
                'position' => 'Техник',
                'department_id' => 2,
                'category' => 'техник',
                'attributes' => 'Оборудование: измерительные приборы'
            ],
        ];

        foreach ($employees as $employeeData) {
            Employee::create($employeeData);
        }

        // Создаем договоры
        $contracts = [
            [
                'number' => 'ДГ-2024-001',
                'client' => 'ООО "СтройГрад"',
                'description' => 'Договор на проектирование жилого комплекса',
                'start_date' => '2024-01-15',
                'end_date' => '2024-12-31',
                'total_sum' => 5000000,
                'status' => 'active'
            ],
            [
                'number' => 'ДГ-2024-002', 
                'client' => 'ЗАО "ПромСтрой"',
                'description' => 'Договор на техническое обследование зданий',
                'start_date' => '2024-02-01',
                'end_date' => '2024-06-30',
                'total_sum' => 1500000,
                'status' => 'active'
            ],
        ];

        foreach ($contracts as $contractData) {
            Contract::create($contractData);
        }

        // Создаем проекты
        $projects = [
            [
                'title' => 'Проект жилого комплекса "Северный"',
                'description' => 'Разработка проектной документации для жилого комплекса',
                'start_date' => '2024-01-20',
                'end_date' => '2024-11-30',
                'status' => 'active',
                'budget' => 3500000,
                'manager_id' => 1
            ],
            [
                'title' => 'Техническое обследование промышленных зданий',
                'description' => 'Обследование технического состояния производственных корпусов',
                'start_date' => '2024-02-10',
                'end_date' => '2024-05-31',
                'status' => 'planning',
                'budget' => 800000,
                'manager_id' => 2
            ],
        ];

        foreach ($projects as $projectData) {
            Project::create($projectData);
        }

        // Связываем проекты с договорами
        $project1 = Project::find(1);
        $project1->contracts()->attach(1, ['percentage' => 70]);
        $project1->contracts()->attach(2, ['percentage' => 30]);

        $project2 = Project::find(2);
        $project2->contracts()->attach(2, ['percentage' => 100]);

        $this->command->info('База данных заполнена тестовыми данными!');
        $this->command->info('Администратор: admin@example.com / password');
        $this->command->info('Пользователь: user@example.com / password');
    }
}