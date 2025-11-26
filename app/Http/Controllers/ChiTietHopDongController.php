<?php

namespace App\Http\Controllers;

use App\Exports\ExcelChiTietHopDongExport;
use App\Http\Requests\NhanVienCreateHopDongRequest;
use App\Models\ChiTietHopDong;
use App\Models\NhanVien;
use App\Models\PhanQuyen;
use App\Models\ThongBao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ChiTietHopDongController extends Controller
{
    public function getData()
    {
        $id_chuc_nang = 46;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = ChiTietHopDong::join('nhan_viens', 'nhan_viens.id', 'chi_tiet_hop_dongs.id_nhan_vien')
            ->join('loai_hop_dongs', 'loai_hop_dongs.id', 'chi_tiet_hop_dongs.id_loai_hop_dong')
            ->get();

        return response()->json([
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $data = NhanVien::join('chi_tiet_hop_dongs', 'chi_tiet_hop_dongs.id_nhan_vien', 'nhan_viens.id')
            ->select('nhan_viens.*', 'chi_tiet_hop_dongs.ngay_ky', 'chi_tiet_hop_dongs.ngay_bat_dau', 'chi_tiet_hop_dongs.ngay_ket_thuc')
            ->get();
        return response()->json([
         
            'data' => $data,
            'message' => 'Đã tạo mới hợp đồng thành công.',
        ]);
    }

    public function xuatExcelChiTietHopDong()
    {
        $id_chuc_nang = 48;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = ChiTietHopDong::join('nhan_viens', 'nhan_viens.id', 'chi_tiet_hop_dongs.id_nhan_vien')
            ->join('loai_hop_dongs', 'loai_hop_dongs.id', 'chi_tiet_hop_dongs.id_loai_hop_dong')
            ->get();
        foreach ($data as $key => $value) {
            $value->stt = $key + 1;
        }
        ThongBao::create([
            'tieu_de'           =>   'Xuất Hợp Đồng',
            'noi_dung'          =>   'đã xuất hợp đồng',
            'icon_thong_bao'    =>   'fa-regular fa-file-excel',
            'color_thong_bao'   =>   'text-success',
            'id_nhan_vien'      =>     $user_login->id

        ]);


        return Excel::download(new ExcelChiTietHopDongExport($data), 'chi_tiet_hop_dong.xlsx');
    }
}

