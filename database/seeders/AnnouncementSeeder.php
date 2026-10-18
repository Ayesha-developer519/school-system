<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $notices = [
            ['audience' => 'public', 'days' => 1, 'title' => 'Admissions open for the new session',
             'body' => "Admissions are now open from Play Group to 10th.\nPlease visit the school office with the required documents."],
            ['audience' => 'public', 'days' => 6, 'title' => 'Annual Sports Day',
             'body' => 'Our Annual Sports Day will be held next month. Parents are warmly invited to attend.'],
            ['audience' => 'public', 'days' => 12, 'title' => 'School timings update',
             'body' => 'School timings are now 8:00 AM to 2:00 PM, Monday to Saturday.'],

            ['audience' => 'students', 'days' => 2, 'title' => 'Final term exam preparation',
             'body' => 'Students should collect their date sheets from their class teachers and begin revision.'],
            ['audience' => 'students', 'days' => 8, 'title' => 'Library membership',
             'body' => 'New library cards are being issued. Please bring your school ID.'],

            ['audience' => 'teachers', 'days' => 3, 'title' => 'Marks entry deadline',
             'body' => "Please complete subject-wise marks entry in the portal before Friday.\nContact the office if you face any issue."],
            ['audience' => 'teachers', 'days' => 9, 'title' => 'Staff meeting',
             'body' => 'A staff meeting will be held on Saturday after school hours.'],

            ['audience' => 'parents', 'days' => 4, 'title' => 'Parent-teacher meeting',
             'body' => 'The parent-teacher meeting will be held next week. Please check the portal for your child\'s progress beforehand.'],
            ['audience' => 'parents', 'days' => 10, 'title' => 'Monthly fee reminder',
             'body' => 'Kindly clear the monthly fee before the 10th of every month to avoid a late fee.'],
        ];

        foreach ($notices as $notice) {
            $announcement = new Announcement([
                'title' => $notice['title'],
                'body' => $notice['body'],
                'audience' => $notice['audience'],
                'posted_by' => $admin->id,
            ]);
            $announcement->created_at = now()->subDays($notice['days']);
            $announcement->save();
        }
    }
}
