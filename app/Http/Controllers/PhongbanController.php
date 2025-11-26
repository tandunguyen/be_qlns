<?php

namespace App\Http\Controllers;

use App\Exports\ExcelPhongBanExport;
use App\Http\Requests\CreatePhongBanRequest;
use App\Http\Requests\PhongBanChangeStatusRequest;
use App\Http\Requests\PhongBanDeleteRequest;
use App\Http\Requests\PhongBanUpdateRequest;
use App\Models\PhanQuyen;
use App\Models\PhongBan;
use App\Models\ThongBao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class PhongBanController extends Controller
{
    public function getData()
    {
        $id_chuc_nang = 18;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = PhongBan::get();

        return response()->json([
            'data' => $data
        ]);
    }

    public function getDataOpen()
    {
        $id_chuc_nang = 19;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = PhongBan::where('tinh_trang', 1)->get();

        return response()->json([
            'data' => $data
        ]);
    }

    public function store(CreatePhongBanRequest $request)
    {
        $id_chuc_nang = 20;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        PhongBan::create([
            'ten_phong_ban'     => $request->ten_phong_ban,
            'id_phong_ban_cha'  => $request->id_phong_ban_cha,
            'id_truong_phong'   => $request->id_truong_phong,
            'tinh_trang'        => $request->tinh_trang,
        ]);
        ThongBao::create([
            'tieu_de'           =>   'Tạo mới phòng ban ' . $request->ten_phong_ban,
            'noi_dung'          =>   'đã Tạo mới phòng ban',
            'icon_thong_bao'    =>   'bx bx-plus',
            'color_thong_bao'   =>   'text-success',
            'id_nhan_vien'      =>     $user_login->id

        ]);
        return response()->json([
            'status' => true,
            'message' => 'Đã tạo mới phòng ban ' . $request->ten_phong_ban . ' thành công.',
        ]);
    }
    public function changeStatus(PhongBanChangeStatusRequest $request)
    {
        $id_chuc_nang = 21;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $phong_ban = PhongBan::find($request->id);
        if ($phong_ban) {
            $phong_ban->tinh_trang = !$phong_ban->tinh_trang;
        }
        $phong_ban->save();

        ThongBao::create([
            'tieu_de'           =>   'Thay đổi trạng thái ' . $request->ten_phong_ban,
            'noi_dung'          =>   'đã Thay đổi trạng thái phòng ban',
            'icon_thong_bao'    =>   'bx bx-user-check',
            'color_thong_bao'   =>   'text-info',
            'id_nhan_vien'      =>     $user_login->id

        ]);
        return response()->json([
            'status' => true,
            'message' => 'Đã đổi tình trạng ' . $phong_ban->ten_phong_ban . ' thành công ',
        ]);
    }
    public function updatePhongBan(PhongBanUpdateRequest $request)
    {
        $id_chuc_nang = 22;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        PhongBan::where('id', $request->id)->update([
            'ten_phong_ban'     => $request->ten_phong_ban,
            'id_phong_ban_cha'  => $request->id_phong_ban_cha,
            'id_truong_phong'   => $request->id_truong_phong,
            'tinh_trang'        => $request->tinh_trang,
        ]);

        ThongBao::create([
            'tieu_de'           =>   'Cập nhật Phòng Ban',
            'noi_dung'          =>   'đã cập nhật thông tin phòng ban ' . $request->ten_phong_ban,
            'icon_thong_bao'    =>   'bx bx-edit',
            'color_thong_bao'   =>   'text-warning',
            'id_nhan_vien'      =>     $user_login->id
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Đã cập nhật thành công'
        ]);
    }
    public function deletePhongBan(PhongBanDeleteRequest $request)
    {
        $id_chuc_nang = 23;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        PhongBan::where('id', $request->id)->delete();

        ThongBao::create([
            'tieu_de'           =>   'Xoá ' . $request->ten_phong_ban,
            'noi_dung'          =>   'đã Xoá ' . $request->ten_phong_ban,
            'icon_thong_bao'    =>   'bx bx-trash',
            'color_thong_bao'   =>   'text-danger',
            'id_nhan_vien'      =>     $user_login->id

        ]);
        return response()->json([
            'status' => true,
            'message' => 'Đã xoá thành công'
        ]);
    }

    public function xuatExcelPhongBan()
    {
        $id_chuc_nang = 24;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = PhongBan::get();

        foreach ($data as $key => $value) {
            $value->stt = $key + 1;
        }
        ThongBao::create([
            'tieu_de'           =>   'Xuất Excel',
            'noi_dung'          =>   'đã Xuất Excel',
            'icon_thong_bao'    =>   'fa-regular fa-file-excel',
            'color_thong_bao'   =>   'text-success',
            'id_nhan_vien'      =>     $user_login->id

        ]);
        return Excel::download(new ExcelPhongBanExport($data), 'phong_ban.xlsx');
    }

}

