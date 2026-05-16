<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        $userId = auth()->id();

        $postCount = Post::where('author_id', $userId)->count();
        $pengumumanCount = Pengumuman::where('author_id', $userId)->count();

        $labels = [];
        $postValues = [];
        $pengumumanValues = [];

        for ($i = 4; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $labels[] = $date->translatedFormat('D');

            $postValues[] = Post::where('author_id', $userId)
                ->whereDate('created_at', $date)
                ->count();

            $pengumumanValues[] = Pengumuman::where('author_id', $userId)
                ->whereDate('created_at', $date)
                ->count();
        }

        return view('dashboard.index', [
            'totalPosts' => $postCount,
            'totalPengumuman' => $pengumumanCount,
            'recentPosts' => Post::latest()->take(5)->get(),
            'recentAnnouncements' => Pengumuman::latest()->take(5)->get(),
            'chartData' => [
                'labels' => $labels,
                'post' => $postValues,
                'pengumuman' => $pengumumanValues
            ]
        ]);
    }


}
