<?php

namespace App\Http\Controllers;

use App\Models\ThongBao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThongBaoController extends Controller
{
    public function getdataThongBao(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        $data = ThongBao::where('id_nhan_vien', $user->id)->orderByDESC('id')->take(10)->get();

        return response()->json([
            'data' => $data
        ]);
    }
    // $user = Auth::guard('sanctum')->user();

    // ThongBao::create([
    //     'tieu_de'           =>   'Tạo mới phòng ban ' . $request->ten_phong_ban,
    //     'noi_dung'          =>   'đã thêm mới phòng ban',
    //     'icon_thong_bao'    =>   'bx bx-group',
    //     'color_thong_bao'   =>   'text-primary',
    //     'id_nhan_vien'      =>     $user->id

    // ]);
}
