<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'hero' => [
                'title' => 'Invoice Portal Pro',
                'subtitle' => 'Immersive 3D Invoice Management for Modern Professionals',
                'description' => 'Experience the future of invoice management with our cutting-edge 3D interface, glass-morphism design, and seamless workflow automation.',
                'cta_primary' => 'Start Free Trial',
                'cta_secondary' => 'View Demo'
            ],
            'features' => [
                [
                    'icon' => 'cube-transparent',
                    'title' => '3D Interface Design',
                    'description' => 'Immersive floating cards and blur layers create an engaging user experience that makes invoice management enjoyable.'
                ],
                [
                    'icon' => 'lightning-bolt',
                    'title' => 'Instant Client Management',
                    'description' => 'Manage clients with beautiful 3D cards showing country, currency, and contact details with smooth animations.'
                ],
                [
                    'icon' => 'chart-bar',
                    'title' => 'Real-time Analytics',
                    'description' => 'Track paid/unpaid invoices with interactive charts and get instant alerts for overdue payments.'
                ],
                [
                    'icon' => 'mail',
                    'title' => 'Smart Email Integration',
                    'description' => 'Send professional invoice emails with plain-text formatting and real-time preview capabilities.'
                ],
                [
                    'icon' => 'cog',
                    'title' => 'Advanced Settings',
                    'description' => 'Configure SMTP, default taxes, themes, and email templates with an intuitive settings panel.'
                ],
                [
                    'icon' => 'eye',
                    'title' => 'Request Tracking',
                    'description' => 'Monitor all invoice requests with card/table views, filters, and detailed slide-out panels.'
                ]
            ],
            'stats' => [
                ['label' => 'Active Users', 'value' => '12,000+'],
                ['label' => 'Invoices Processed', 'value' => '2.5M+'],
                ['label' => 'Time Saved', 'value' => '85%'],
                ['label' => 'Customer Satisfaction', 'value' => '99.8%']
            ]
        ];

        return view('welcome', compact('data'));
    }
}