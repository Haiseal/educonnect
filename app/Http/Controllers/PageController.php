<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class PageController extends Controller 
{
    /**
     * Display the homepage
     */
    public function home()
    {
        $stats = [
            'total_courses'      => Course::count(),
            'active_students'    => Course::sum('students_count'),
            'expert_instructors' => 89, // TODO: add instructors table later
            'success_rate'       => 94,
        ];

        return view('pages.home', compact('stats'));
    }

    /**
     * Display the about page
     */
    public function about()
    {
        $company_info = [
            'mission'      => 'Empowering learners worldwide through quality education',
            'vision'       => 'To be the leading online learning platform in Southeast Asia',
            'founded_year' => 2020,
        ];

        $team = [
            [
                'name' => 'Nguyen Van A',
                'role' => 'Founder & CEO',
                'bio'  => 'Edtech enthusiast with a passion for transforming education through technology.',
            ],
            [
                'name' => 'Tran Thi B',
                'role' => 'Head of Curriculum',
                'bio'  => 'Experienced educator focusing on high-quality learning experiences.',
            ],
            [
                'name' => 'Le Van C',
                'role' => 'Lead Engineer',
                'bio'  => 'Full-stack developer building scalable learning platforms.',
            ],
        ];

        return view('pages.about', compact('company_info', 'team'));
    }

    /**
     * Display the contact page
     */
    public function contact()
    {
        $contact_info = [
            'email'         => 'info@educonnect.com',
            'phone'         => '+84 (28) 1234 5678',
            'address'       => 'Ho Chi Minh City, Vietnam',
            'working_hours' => 'Monday - Friday, 9:00 AM - 6:00 PM',
        ];

        return view('pages.contact', compact('contact_info'));
    }
}
