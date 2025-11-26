<?php

namespace App\Http\Controllers;

use App\Http\Requests\TinNhanCreateRequest;
use App\Models\TinNhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TinNhanController extends Controller
{
    public function chatData(Request $request)
    {
        $id_login = Auth::guard('sanctum')->user()->id;
        $id_dang_click = $request->id;

        $data  =TinNhan::where(function($query) use ($id_login, $id_dang_click){
                            $query->where('id_nguoi_gui', $id_login)
                                ->where('id_nguoi_nhan', $id_dang_click);
                        })->orWhere(function($query) use ($id_login, $id_dang_click){
                            $query->where('id_nguoi_gui', $id_dang_click)
                            ->where('id_nguoi_nhan', $id_login);
                        })
                        ->join('nhan_viens as nguoi_gui', 'tin_nhans.id_nguoi_gui', '=', 'nguoi_gui.id')
                        ->join('nhan_viens as nguoi_nhan', 'tin_nhans.id_nguoi_nhan', '=', 'nguoi_nhan.id')
                        ->select(
                            'tin_nhans.*',
                            'nguoi_gui.ho_va_ten as ten_nguoi_nhan',
                            'nguoi_nhan.ho_va_ten as ten_nguoi_gui'
                        )
                        ->get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function store(TinNhanCreateRequest $request)
    {
        $id_login = Auth::guard('sanctum')->user()->id;

        TinNhan::create([
            'id_nguoi_nhan' => $request->id,
            'id_nguoi_gui'  => $id_login,
            'noi_dung'      => $request->noi_dung,
        ]);
        // return response()->json([
        //     'status' => true,
        //     'message' => 'Đã tạo tin nhắn ' . $request->id_nguoi_ca . ' mới.',
        // ]);
    }
}
