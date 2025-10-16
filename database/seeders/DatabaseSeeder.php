<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            ClientSeeder::class,
            WorkerSeeder::class,
            // Add more seeders as needed
        ]);
    }
}

class ClientSeeder extends Seeder
{
    public function run()
    {
        $clients = [
            [
                'name' => 'شركة الأثاث المودرن',
                'phone' => '01500000001',
                'address' => 'القاهرة، مصر الجديدة',
                'client_type' => 'company',
                'email' => 'info@modern-furniture.com',
                'notes' => 'عميل مميز - خصم 5%',
            ],
            [
                'name' => 'أحمد محمد إبراهيم',
                'phone' => '01500000002',
                'address' => 'الجيزة، المهندسين',
                'client_type' => 'individual',
                'email' => 'ahmed.ibrahim@email.com',
                'notes' => 'عميل جديد',
            ],
            [
                'name' => 'مؤسسة الديكور الفاخر',
                'phone' => '01500000003',
                'address' => 'الإسكندرية، سموحة',
                'client_type' => 'company',
                'email' => 'contact@luxury-decor.com',
                'notes' => 'طلبات كبيرة - دفع بالتقسيط',
            ],
            [
                'name' => 'سارة أحمد علي',
                'phone' => '01500000004',
                'address' => 'القاهرة، المعادي',
                'client_type' => 'individual',
                'email' => 'sara.ahmed@email.com',
            ],
            [
                'name' => 'شركة المكاتب الذكية',
                'phone' => '01500000005',
                'address' => 'القاهرة، التجمع الخامس',
                'client_type' => 'company',
                'email' => 'orders@smart-offices.com',
                'notes' => 'متخصصون في أثاث المكاتب',
            ],
        ];

        foreach ($clients as $clientData) {
            \App\Models\Client::create($clientData);
        }
    }
}

class WorkerSeeder extends Seeder
{
    public function run()
    {
        $workers = [
            [
                'name' => 'محمد النجار',
                'phone' => '01600000001',
                'job_type' => 'carpenter',
                'daily_wage' => 150.00,
                'working_days' => 26,
                'hire_date' => '2023-01-15',
                'notes' => 'خبرة 10 سنوات في النجارة',
            ],
            [
                'name' => 'أحمد الحداد',
                'phone' => '01600000002',
                'job_type' => 'blacksmith',
                'daily_wage' => 140.00,
                'working_days' => 25,
                'hire_date' => '2023-02-01',
                'notes' => 'متخصص في الأعمال المعدنية',
            ],
            [
                'name' => 'علي المنجد',
                'phone' => '01600000003',
                'job_type' => 'upholsterer',
                'daily_wage' => 130.00,
                'working_days' => 24,
                'hire_date' => '2023-03-10',
                'notes' => 'خبير في تنجيد الأثاث',
            ],
            [
                'name' => 'حسن الخياط',
                'phone' => '01600000004',
                'job_type' => 'tailor',
                'daily_wage' => 120.00,
                'working_days' => 26,
                'hire_date' => '2023-04-05',
                'notes' => 'متخصص في الستائر والمفروشات',
            ],
            [
                'name' => 'عبدالله الدهان',
                'phone' => '01600000005',
                'job_type' => 'painter',
                'daily_wage' => 110.00,
                'working_days' => 25,
                'hire_date' => '2023-05-20',
                'notes' => 'خبرة في جميع أنواع الدهانات',
            ],
            [
                'name' => 'يوسف المساعد',
                'phone' => '01600000006',
                'job_type' => 'helper',
                'daily_wage' => 80.00,
                'working_days' => 26,
                'hire_date' => '2023-06-01',
                'notes' => 'مساعد عام نشيط',
            ],
        ];

        foreach ($workers as $workerData) {
            \App\Models\Worker::create($workerData);
        }
    }
}
