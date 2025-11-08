<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\About;
use App\Models\Service;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        // Create Sample About
        About::create([
            'title' => 'About Our Company',
            'description' => 'We are a leading company providing innovative solutions for businesses worldwide. With years of experience and a dedicated team, we help our clients achieve their goals.',
            'vision' => 'To be the most trusted partner in business transformation and digital innovation.',
            'mission' => 'Delivering exceptional value through innovative solutions, quality service, and customer-centric approach.',
        ]);

        // Create Sample Services
        Service::create([
            'name' => 'Web Development',
            'description' => 'Custom web applications built with modern technologies to meet your business needs.',
            'icon' => 'bi bi-code-slash',
        ]);

        Service::create([
            'name' => 'Mobile App Development',
            'description' => 'Native and cross-platform mobile applications for iOS and Android devices.',
            'icon' => 'bi bi-phone',
        ]);

        Service::create([
            'name' => 'UI/UX Design',
            'description' => 'Beautiful and intuitive user interfaces that enhance user experience.',
            'icon' => 'bi bi-palette',
        ]);

        Service::create([
            'name' => 'Cloud Solutions',
            'description' => 'Scalable cloud infrastructure and migration services for modern businesses.',
            'icon' => 'bi bi-cloud',
        ]);

        Service::create([
            'name' => 'Digital Marketing',
            'description' => 'Comprehensive digital marketing strategies to grow your online presence.',
            'icon' => 'bi bi-megaphone',
        ]);

        Service::create([
            'name' => 'IT Consulting',
            'description' => 'Expert technology consulting to optimize your business operations.',
            'icon' => 'bi bi-lightbulb',
        ]);

        // Create Sample Projects
        Project::create([
            'title' => 'E-Commerce Platform',
            'description' => 'Built a comprehensive e-commerce platform with advanced features including payment gateway integration, inventory management, and analytics dashboard.',
            'client' => 'Retail Corp',
            'status' => 'completed',
            'start_date' => '2024-01-01',
            'end_date' => '2024-06-30',
        ]);

        Project::create([
            'title' => 'Mobile Banking App',
            'description' => 'Developed a secure mobile banking application with biometric authentication and real-time transaction monitoring.',
            'client' => 'Finance Bank',
            'status' => 'completed',
            'start_date' => '2024-03-01',
            'end_date' => '2024-09-15',
        ]);

        Project::create([
            'title' => 'Healthcare Management System',
            'description' => 'Created an integrated healthcare management system for patient records, appointments, and billing.',
            'client' => 'Medical Center',
            'status' => 'ongoing',
            'start_date' => '2024-07-01',
        ]);

        Project::create([
            'title' => 'Logistics Tracking Platform',
            'description' => 'Real-time logistics and shipment tracking system with GPS integration and automated notifications.',
            'client' => 'Logistics Pro',
            'status' => 'ongoing',
            'start_date' => '2024-08-01',
        ]);

        Project::create([
            'title' => 'Learning Management System',
            'description' => 'Online learning platform with video streaming, quizzes, and progress tracking features.',
            'client' => 'Education Institute',
            'status' => 'completed',
            'start_date' => '2024-02-01',
            'end_date' => '2024-07-31',
        ]);

        Project::create([
            'title' => 'Restaurant Management App',
            'description' => 'Complete restaurant management solution with POS system, inventory, and online ordering.',
            'client' => 'Food Chain',
            'status' => 'ongoing',
            'start_date' => '2024-09-01',
        ]);
    }
}
