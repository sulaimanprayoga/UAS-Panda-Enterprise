<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $name = $this->displayNameFromEmail($user?->email ?? 'admin@example.com');

        // Dummy data to match UI
        $metrics = [
            ['label' => 'Total Users', 'value' => 4500, 'icon' => 'user'],
            ['label' => 'Female Users', 'value' => 2000, 'icon' => 'female'],
            ['label' => 'Male Users', 'value' => 2500, 'icon' => 'male'],
            ['label' => 'Average Time', 'value' => 154.25, 'icon' => 'clock'],
        ];

        // Chart.js datasets (dummy)
        $charts = [
            'daily' => [
                'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                'female' => [2200, 1900, 1400, 2300, 2000, 100, 300],
                'male' => [1200, 2100, 1900, 2400, 500, 1200, 250],
            ],
            'weekly' => [
                'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                'female' => [2200, 1800, 1300, 2400],
                'male' => [1100, 2100, 1900, 2600],
            ],
            'monthly' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
                'female' => [2200, 1900, 1400, 2300, 1400, 2200, 1000, 2000, 1500, 1800],
                'male' => [1200, 2100, 1900, 2400, 500, 300, 1200, 2000, 900, 2000],
            ],
            'avg_sleep' => [
                'labels' => ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
                'female' => [0.2, 1.1, 2.8, 3.5, 8.7, 6.2],
                'male' => [3.0, 2.1, 6.2, 1.9, 5.8, 7.6],
            ],
        ];

        return view('admin.dashboard', compact('name', 'metrics', 'charts'));
    }

    public function users()
    {
        $user = Auth::user();
        $name = $this->displayNameFromEmail($user?->email ?? 'admin@example.com');

        $stats = [
            ['label' => 'Total Users', 'value' => 4500, 'icon' => 'user'],
            ['label' => 'Active Users', 'value' => 3500, 'icon' => 'active'],
            ['label' => 'New Users', 'value' => 500, 'icon' => 'new'],
            ['label' => 'Inactive Users', 'value' => 500, 'icon' => 'inactive'],
        ];

        $users = [
            [
                'name' => 'Alfonso de',
                'user_id' => '#418230',
                'email' => 'alfonso.de@gmail.com',
                'phone' => '+62123456789',
                'avg_sleep' => '7.2h',
                'quality' => '85%',
                'status' => 'Active',
                'last_active' => '2024-02-01 14:30',
            ],
            [
                'name' => 'Alfonso de',
                'user_id' => '#418230',
                'email' => 'alfonso.de@gmail.com',
                'phone' => '+62123456789',
                'avg_sleep' => '1.2h',
                'quality' => '20%',
                'status' => 'Not Active',
                'last_active' => '2024-02-01 14:30',
            ],
        ];

        return view('admin.users', compact('name', 'stats', 'users'));
    }

    public function journal(Request $request, ?string $type = null)
    {
        $type = $type ?: 'daily';
        $type = in_array($type, ['daily', 'weekly', 'monthly'], true) ? $type : 'daily';

        $user = Auth::user();
        $name = $this->displayNameFromEmail($user?->email ?? 'admin@example.com');

        // Dummy chart data to mimic design
        $chart = match ($type) {
            'weekly' => [
                'labels' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                'data' => [5, 7, 4, 9, 7, 7, 3],
                'title' => 'Weekly',
            ],
            'monthly' => [
                'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                'data' => [5, 4, 7, 7],
                'title' => 'Monthly',
            ],
            default => [
                'labels' => ['0j', '1j', '2j', '3j', '4j', '5j', '6j', '7j', '8j'],
                'data' => [0, 1600, 900, 900, 300, 600, 900, 700, 2500],
                'title' => 'Daily',
            ],
        };

        return view('admin.journal', compact('name', 'type', 'chart'));
    }

    public function updateData()
    {
        $user = Auth::user();
        $name = $this->displayNameFromEmail($user?->email ?? 'admin@example.com');

        return view('admin.placeholder', [
            'name' => $name,
            'title' => 'Update Data',
            'message' => 'Halaman ini hanya placeholder.',
        ]);
    }

    public function resetPassword()
    {
        $user = Auth::user();
        $name = $this->displayNameFromEmail($user?->email ?? 'admin@example.com');

        return view('admin.placeholder', [
            'name' => $name,
            'title' => 'Reset Password',
            'message' => 'Gunakan menu Forgot Password dari halaman login untuk melakukan reset password.',
        ]);
    }

    private function displayNameFromEmail(string $email): string
    {
        $local = explode('@', $email)[0] ?? $email;
        $local = str_replace(['.', '_', '-'], ' ', $local);
        return ucwords($local);
    }
}
