<?php

namespace App\Http\Controllers;

use App\Exports\ExcelChucVuExport;
use App\Http\Requests\ChucVuChangeStatusRequest;
use App\Http\Requests\ChucVuCreateRequest;
use App\Http\Requests\ChucVuDeleteRequest;
use App\Http\Requests\ChucVuUpdateRequest;
use App\Models\ChucVu;
use App\Models\PhanQuyen;
use App\Models\ThongBao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ChucVuController extends Controller
{

    public function getData()
    {
        $id_chuc_nang = 11;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = ChucVu::get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function getDataOpen()
    {
        $id_chuc_nang = 12;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = ChucVu::where('tinh_trang', 1)->get();

        ThongBao::create([
            'tieu_de'           =>   'Xem Chức Vụ',
            'noi_dung'          =>   'đã xem Chức Vụ',
            'icon_thong_bao'    =>   'bx bx-time',
            'color_thong_bao'   =>   'text-primary',
            'id_nhan_vien'      =>     $user_login->id

        ]);

        return response()->json([
            'data' => $data
        ]);
    }

    public function store(ChucVuCreateRequest $request)
    {
        $id_chuc_nang = 13;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        ChucVu::create([
            'ten_chuc_vu'   => $request->ten_chuc_vu,
            'tinh_trang'    => $request->tinh_trang,
        ]);

        ThongBao::create([
            'tieu_de'           =>   'Tạo Chức Vụ',
            'noi_dung'          =>   'đã tạo Chức Vụ ' . $request->ten_chuc_vu . ' thành công',
            'icon_thong_bao'    =>   'bx bx-plus',
            'color_thong_bao'   =>   'text-success',
            'id_nhan_vien'      =>     $user_login->id

        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã tạo mới chức vụ ' . $request->ten_chuc_vu . ' thành công.',
        ]);
    }
    public function changeStatus(ChucVuChangeStatusRequest $request)
    {
        $id_chuc_nang = 14;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $chuc_vu = ChucVu::find($request->id);
        if ($chuc_vu) {
            $chuc_vu->tinh_trang = !$chuc_vu->tinh_trang;
        }
        $chuc_vu->save();

        ThongBao::create([
            'tieu_de'           =>   'Cập nhật Chức Vụ',
            'noi_dung'          =>   'đã cập nhật đổi tình trạng Chức Vụ ' . $chuc_vu->ten_chuc_vu . ' thành công ',
            'icon_thong_bao'    =>   'bx bx-user-check',
            'color_thong_bao'   =>   'text-info',
            'id_nhan_vien'      =>     $user_login->id

        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã đổi tình trạng ' . $chuc_vu->ten_chuc_vu . ' thành công ',
        ]);
    }
    public function updateChucVu(ChucVuUpdateRequest $request)
    {
        $id_chuc_nang = 15;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        ChucVu::where('id', $request->id)->update([
            'ten_chuc_vu'   => $request->ten_chuc_vu,
            'tinh_trang'    => $request->tinh_trang,
        ]);

        ThongBao::create([
            'tieu_de'           =>   'Cập nhật Chức Vụ',
            'noi_dung'          =>   'đã cập nhật Chức Vụ ' . $request->ten_chuc_vu . ' thành công',
            'icon_thong_bao'    =>   'bx bx-edit',
            'color_thong_bao'   =>   'text-warning',
            'id_nhan_vien'      =>     $user_login->id

        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã cập nhật thành công'
        ]);
    }
    public function deleteChucVu(ChucVuDeleteRequest $request)
    {
        $id_chuc_nang = 16;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        ChucVu::where('id', $request->id)->delete();

        ThongBao::create([
            'tieu_de'           =>   'Xoá Chức Vụ',
            'noi_dung'          =>   'đã xoá Chức Vụ ' . $request->ten_chuc_vu . ' thành công',
            'icon_thong_bao'    =>   'bx bx-trash',
            'color_thong_bao'   =>   'text-danger',
            'id_nhan_vien'      =>     $user_login->id

        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã xoá thành công'
        ]);
    }

    public function xuatExcelChucVu()
    {
        $id_chuc_nang = 17;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = ChucVu::get();

        foreach ($data as $key => $value) {
            $value->stt = $key + 1;
        }

        ThongBao::create([
            'tieu_de'           =>   'Xuất Excel Chức Vụ',
            'noi_dung'          =>   'đã xuất excel Chức Vụ thành công',
            'icon_thong_bao'    =>   'fa-regular fa-file-excel',
            'color_thong_bao'   =>   'text-success',
            'id_nhan_vien'      =>     $user_login->id

        ]);

        return Excel::download(new ExcelChucVuExport($data), 'chuc_vu.xlsx');
    }
}
