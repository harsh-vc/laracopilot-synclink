<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'stats' => [
                ['label' => 'Total Invoices', 'value' => '1,247', 'change' => '+12.5%', 'trend' => 'up', 'color' => 'blue'],
                ['label' => 'Paid Amount', 'value' => '$89,420', 'change' => '+8.2%', 'trend' => 'up', 'color' => 'green'],
                ['label' => 'Pending Amount', 'value' => '$23,180', 'change' => '-3.1%', 'trend' => 'down', 'color' => 'orange'],
                ['label' => 'Overdue', 'value' => '23', 'change' => '+2', 'trend' => 'up', 'color' => 'red']
            ],
            'recent_invoices' => [
                ['id' => 'INV-2024-001', 'client' => 'TechCorp Inc', 'amount' => '$5,420', 'status' => 'paid', 'date' => '2024-01-15'],
                ['id' => 'INV-2024-002', 'client' => 'Design Studio', 'amount' => '$3,200', 'status' => 'pending', 'date' => '2024-01-14'],
                ['id' => 'INV-2024-003', 'client' => 'StartupXYZ', 'amount' => '$7,800', 'status' => 'overdue', 'date' => '2024-01-10'],
                ['id' => 'INV-2024-004', 'client' => 'Global Solutions', 'amount' => '$12,500', 'status' => 'paid', 'date' => '2024-01-12'],
                ['id' => 'INV-2024-005', 'client' => 'Creative Agency', 'amount' => '$4,100', 'status' => 'pending', 'date' => '2024-01-13']
            ],
            'chart_data' => [
                'paid' => 68,
                'pending' => 23,
                'overdue' => 9
            ]
        ];

        return view('admin.dashboard', compact('data'));
    }

    public function clients()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'clients' => [
                ['id' => 1, 'name' => 'TechCorp Inc', 'email' => 'contact@techcorp.com', 'country' => 'United States', 'currency' => 'USD', 'total_invoices' => 15, 'total_amount' => '$45,200'],
                ['id' => 2, 'name' => 'Design Studio Pro', 'email' => 'hello@designstudio.com', 'country' => 'United Kingdom', 'currency' => 'GBP', 'total_invoices' => 8, 'total_amount' => '£18,500'],
                ['id' => 3, 'name' => 'StartupXYZ', 'email' => 'team@startupxyz.com', 'country' => 'Canada', 'currency' => 'CAD', 'total_invoices' => 12, 'total_amount' => 'C$32,100'],
                ['id' => 4, 'name' => 'Global Solutions Ltd', 'email' => 'billing@globalsol.com', 'country' => 'Australia', 'currency' => 'AUD', 'total_invoices' => 22, 'total_amount' => 'A$67,800'],
                ['id' => 5, 'name' => 'Creative Agency', 'email' => 'invoices@creative.com', 'country' => 'Germany', 'currency' => 'EUR', 'total_invoices' => 6, 'total_amount' => '€15,300'],
                ['id' => 6, 'name' => 'Innovation Labs', 'email' => 'finance@innolabs.com', 'country' => 'Japan', 'currency' => 'JPY', 'total_invoices' => 9, 'total_amount' => '¥2,140,000']
            ]
        ];

        return view('admin.clients', compact('data'));
    }

    public function invoices()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.invoices');
    }

    public function createInvoice()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'clients' => [
                ['id' => 1, 'name' => 'TechCorp Inc', 'email' => 'contact@techcorp.com', 'currency' => 'USD'],
                ['id' => 2, 'name' => 'Design Studio Pro', 'email' => 'hello@designstudio.com', 'currency' => 'GBP'],
                ['id' => 3, 'name' => 'StartupXYZ', 'email' => 'team@startupxyz.com', 'currency' => 'CAD'],
                ['id' => 4, 'name' => 'Global Solutions Ltd', 'email' => 'billing@globalsol.com', 'currency' => 'AUD'],
                ['id' => 5, 'name' => 'Creative Agency', 'email' => 'invoices@creative.com', 'currency' => 'EUR']
            ],
            'tax_rates' => [
                ['name' => 'No Tax', 'rate' => 0],
                ['name' => 'VAT (20%)', 'rate' => 20],
                ['name' => 'GST (10%)', 'rate' => 10],
                ['name' => 'Sales Tax (8.5%)', 'rate' => 8.5]
            ]
        ];

        return view('admin.invoice-create', compact('data'));
    }

    public function tracker()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'invoices' => [
                ['id' => 'INV-2024-001', 'client' => 'TechCorp Inc', 'subject' => 'Web Development Services', 'amount' => '$5,420', 'status' => 'paid', 'date' => '2024-01-15', 'due_date' => '2024-02-15'],
                ['id' => 'INV-2024-002', 'client' => 'Design Studio', 'subject' => 'UI/UX Design Project', 'amount' => '$3,200', 'status' => 'pending', 'date' => '2024-01-14', 'due_date' => '2024-02-14'],
                ['id' => 'INV-2024-003', 'client' => 'StartupXYZ', 'subject' => 'Mobile App Development', 'amount' => '$7,800', 'status' => 'overdue', 'date' => '2024-01-10', 'due_date' => '2024-01-25'],
                ['id' => 'INV-2024-004', 'client' => 'Global Solutions', 'subject' => 'Consulting Services', 'amount' => '$12,500', 'status' => 'paid', 'date' => '2024-01-12', 'due_date' => '2024-02-12'],
                ['id' => 'INV-2024-005', 'client' => 'Creative Agency', 'subject' => 'Brand Identity Design', 'amount' => '$4,100', 'status' => 'pending', 'date' => '2024-01-13', 'due_date' => '2024-02-13']
            ]
        ];

        return view('admin.tracker', compact('data'));
    }

    public function email()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.email');
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'smtp_settings' => [
                'host' => 'smtp.gmail.com',
                'port' => '587',
                'username' => 'your-email@gmail.com',
                'encryption' => 'tls'
            ],
            'default_settings' => [
                'tax_rate' => '20',
                'currency' => 'USD',
                'due_days' => '30',
                'theme' => 'dark'
            ]
        ];

        return view('admin.settings', compact('data'));
    }
}