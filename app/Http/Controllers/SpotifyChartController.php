<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpotifyChartController extends Controller
{
    public function index()
    {
        // 1. ดึงข้อมูล 10 อันดับแรก
        // ตรวจสอบชื่อตารางให้ตรงกับใน SQL เป๊ะๆ
        $topTracks = DB::table('spotify_most_streamed_2024')
            ->select('track', 'spotify_streams')
            ->orderBy('spotify_streams', 'desc')
            ->limit(10)
            ->get();

        // 2. ถ้าไม่มีข้อมูล ให้ส่งค่าว่างไปป้องกัน Error
        if ($topTracks->isEmpty()) {
            $labels = [];
            $data = [];
        } else {
            $labels = $topTracks->pluck('track')->toArray();
            $data = $topTracks->pluck('spotify_streams')->toArray();
        }

        // 3. ส่งข้อมูลไปหน้า View
        return view('spotify_chart', compact('labels', 'data'));
    }
}