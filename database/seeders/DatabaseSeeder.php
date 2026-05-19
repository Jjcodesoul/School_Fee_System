<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with Module 5 testing variables.
     */
    public function run(): void
    {
        // 1. Clean out existing entries using SQLite syntax safely
        DB::statement('PRAGMA foreign_keys = OFF;');
        DB::table('payments')->truncate();
        DB::table('students')->truncate();
        DB::table('fees')->truncate();
        DB::table('users')->truncate(); // Also wipe users so we seed fresh
        DB::statement('PRAGMA foreign_keys = ON;');

        // 2. Insert Core Authentication Profiles with Distinct System Roles
        User::create([
            'name' => 'Accounting Head Admin',
            'email' => 'admin@school.edu.ph',
            'password' => Hash::make('password123'),
            'role' => 'admin', // Full access (Dashboard and Configurations)
        ]);

        User::create([
            'name' => 'School Cashier',
            'email' => 'cashier@school.edu.ph',
            'password' => Hash::make('password123'),
            'role' => 'cashier', // Restricted access (Payments and Receipts only)
        ]);

        // 3. Insert Core Fees
        $tuitionFeeId = DB::table('fees')->insertGetId([
            'fee_name' => 'Tuition Fee',
            'amount' => 15000.00,
            'grade_level' => 'BSIT 3',
            'school_year' => '2026-2027',
            'semester' => '1st Semester',
            'category' => 'Mandatory',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $miscFeeId = DB::table('fees')->insertGetId([
            'fee_name' => 'Miscellaneous Fee',
            'amount' => 5000.00,
            'grade_level' => 'BSIT 3',
            'school_year' => '2026-2027',
            'semester' => '1st Semester',
            'category' => 'Mandatory',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // 4. Array of 12 Realistic Students to trigger Pagination (Requirement #11)
        $studentsData = [
            ['id' => '2026-0001', 'name' => 'John Doe', 'course' => 'BSIT 3', 'sec' => 'A'],
            ['id' => '2026-0002', 'name' => 'Jane Smith', 'course' => 'BSIT 3', 'sec' => 'B'],
            ['id' => '2026-0003', 'name' => 'Mark Decena', 'course' => 'BSCS 2', 'sec' => 'A'],
            ['id' => '2026-0004', 'name' => 'Chris Villanueva', 'course' => 'BSIT 3', 'sec' => 'A'],
            ['id' => '2026-0005', 'name' => 'Maria Santos', 'course' => 'BSIT 3', 'sec' => 'A'],
            ['id' => '2026-0006', 'name' => 'Ace Alcantara', 'course' => 'BSCS 4', 'sec' => 'B'],
            ['id' => '2026-0007', 'name' => 'Blessy Mendoza', 'course' => 'BSIT 1', 'sec' => 'C'],
            ['id' => '2026-0008', 'name' => 'Dave Roxas', 'course' => 'BSIT 3', 'sec' => 'B'],
            ['id' => '2026-0009', 'name' => 'Erica Reyes', 'course' => 'BSCS 2', 'sec' => 'B'],
            ['id' => '2026-0010', 'name' => 'Francis Lim', 'course' => 'BSIT 2', 'sec' => 'A'],
            ['id' => '2026-0011', 'name' => 'Gelo Castro', 'course' => 'BSIT 3', 'sec' => 'A'],
            ['id' => '2026-0012', 'name' => 'Hazel Bautista', 'course' => 'BSCS 3', 'sec' => 'A'],
        ];

        $studentIds = [];
        foreach ($studentsData as $s) {
            $studentIds[] = DB::table('students')->insertGetId([
                'student_id'     => $s['id'],
                'full_name'      => $s['name'],
                'grade_level'    => $s['course'],
                'section'        => $s['sec'],
                'guardian_name'  => 'Guardian of ' . $s['name'],
                'contact_number' => '0917' . rand(1000000, 9999999),
                'created_at'     => now(),
                'updated_at'     => now()
            ]);
        }

        // 5. Generate Core Payments matching live tracking metrics
        $todayStr = Carbon::today()->format('Y-m-d');
        $prevStr  = Carbon::now()->subDays(4)->format('Y-m-d');

        DB::table('payments')->insert([
            // Payments made TODAY (Will increment Daily Collections)
            ['student_id' => $studentIds[0], 'fee_id' => $tuitionFeeId, 'amount_paid' => 15000.00, 'payment_method' => 'GCash', 'payment_date' => $todayStr, 'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[1], 'fee_id' => $miscFeeId,    'amount_paid' => 3200.00,  'payment_method' => 'Cash',  'payment_date' => $todayStr, 'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[3], 'fee_id' => $tuitionFeeId, 'amount_paid' => 7500.00,  'payment_method' => 'Bank',  'payment_date' => $todayStr, 'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[4], 'fee_id' => $miscFeeId,    'amount_paid' => 5000.00,  'payment_method' => 'GCash', 'payment_date' => $todayStr, 'created_at' => now(), 'updated_at' => now()],

            // Historical Payments (Will populate Monthly/Semester balances)
            ['student_id' => $studentIds[2], 'fee_id' => $tuitionFeeId, 'amount_paid' => 5000.00,  'payment_method' => 'Bank',  'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[5], 'fee_id' => $tuitionFeeId, 'amount_paid' => 15000.00, 'payment_method' => 'GCash', 'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[6], 'fee_id' => $miscFeeId,    'amount_paid' => 2500.00,  'payment_method' => 'Cash',  'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[7], 'fee_id' => $tuitionFeeId, 'amount_paid' => 10000.00, 'payment_method' => 'Bank',  'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[8], 'fee_id' => $miscFeeId,    'amount_paid' => 5000.00,  'payment_method' => 'GCash', 'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[9], 'fee_id' => $tuitionFeeId, 'amount_paid' => 6000.00,  'payment_method' => 'Cash',  'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[10], 'fee_id' => $miscFeeId,   'amount_paid' => 5000.00,  'payment_method' => 'GCash', 'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[11], 'fee_id' => $tuitionFeeId, 'amount_paid' => 12000.00, 'payment_method' => 'Bank',  'payment_date' => $prevStr,  'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}