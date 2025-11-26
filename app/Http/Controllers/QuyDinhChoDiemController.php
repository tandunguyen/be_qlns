<?php

namespace App\Http\Controllers;

use App\Exports\ExcelQuyDinhChoDiemExport;
use App\Http\Requests\QDCDChangeStatusRequest;
use App\Http\Requests\QDCDCreateRequest;
use App\Http\Requests\QDCDDeleteRequest;
use App\Http\Requests\QDCDUpdateRequest;
use App\Models\PhanQuyen;
use App\Models\QuyDinhChoDiem;
use App\Models\ThongBao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class QuyDinhChoDiemController extends Controller
{
    public function getData()
    {
        $id_chuc_nang = 32;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = QuyDinhChoDiem::get();

        return response()->json([
            'data' => $data
        ]);
    }
    public function getDataOpen()
    {
        $id_chuc_nang = 33;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = QuyDinhChoDiem::where('tinh_trang', 1)->get();

        ThongBao::create([
            'tieu_de'           =>   'Xem quy định cho điểm',
            'noi_dung'          =>   'đã xem quy định cho điểm',
            'icon_thong_bao'    =>   'bx bx-time',
            'color_thong_bao'   =>   'text-primary',
            'id_nhan_vien'      =>     $user_login->id
        ]);

        return response()->json([
            'data' => $data
        ]);
    }

    public function store(QDCDCreateRequest $request)
    {
        $id_chuc_nang = 34;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        QuyDinhChoDiem::create([
            'ma_so'         => $request->ma_so,
            'noi_dung'      => $request->noi_dung,
            'so_diem'       => $request->so_diem,
            'loai_diem'     => $request->loai_diem,
            'tinh_trang'    => $request->tinh_trang,
            'ghi_chu'       => $request->ghi_chu,
        ]);

        ThongBao::create([
            'tieu_de'           =>   'Tạo mới quy định cho điểm',
            'noi_dung'          =>   'đã tạo mới quy định cho điểm ' . $request->ma_so,
            'icon_thong_bao'    =>   'bx bx-plus',
            'color_thong_bao'   =>   'text-success',
            'id_nhan_vien'      =>     $user_login->id
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã tạo mới quy định cho điểm ' . $request->ma_so . ' thành công.',
        ]);
    }
    public function updateQuyDinhChoDiem(QDCDUpdateRequest $request)
    {
        $id_chuc_nang = 36;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        QuyDinhChoDiem::where('id', $request->id)->update([
            'ma_so'         => $request->ma_so,
            'noi_dung'      => $request->noi_dung,
            'so_diem'       => $request->so_diem,
            'loai_diem'     => $request->loai_diem,
            'tinh_trang'    => $request->tinh_trang,
            'ghi_chu'       => $request->ghi_chu,
        ]);

        ThongBao::create([
            'tieu_de'           =>   'Cập nhật quy định cho điểm',
            'noi_dung'          =>   'đã cập nhật quy định cho điểm ' . $request->ma_so,
            'icon_thong_bao'    =>   'bx bx-pencil',
            'color_thong_bao'   =>   'text-info',
            'id_nhan_vien'      =>     $user_login->id
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã cập nhật thành công'
        ]);
    }
    public function deleteQuyDinhChoDiem(QDCDDeleteRequest $request)
    {
        $id_chuc_nang = 37;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        QuyDinhChoDiem::where('id', $request->id)->delete();

        ThongBao::create([
            'tieu_de'           =>   'Xoá quy định cho điểm',
            'noi_dung'          =>   'đã xoá quy định cho điểm ' . $request->ma_so,
            'icon_thong_bao'    =>   'bx bx-trash',
            'color_thong_bao'   =>   'text-danger',
            'id_nhan_vien'      =>     $user_login->id
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã xoá thành công'
        ]);
    }
    public function changeStatus(QDCDChangeStatusRequest $request)
    {
        $id_chuc_nang = 35;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $quy_dinh_cho_diem = QuyDinhChoDiem::find($request->id);
        if ($quy_dinh_cho_diem) {
            $quy_dinh_cho_diem->tinh_trang = !$quy_dinh_cho_diem->tinh_trang;
        }
        $quy_dinh_cho_diem->save();

        ThongBao::create([
            'tieu_de'           =>   'Cập nhật quy định cho điểm',
            'noi_dung'          =>   'đã cập nhật quy định cho điểm ' . $request->ma_so,
            'icon_thong_bao'    =>   'bx bx-user-check',
            'color_thong_bao'   =>   'text-info',
            'id_nhan_vien'      =>     $user_login->id
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã đổi tình trạng ' . $quy_dinh_cho_diem->ten_tieu_chi . ' thành công ',
        ]);
    }

    public function xuatExcelQuyDinhChoDiem()
    {
        $id_chuc_nang = 38;
        $user_login = Auth::guard('sanctum')->user();
        $check = PhanQuyen::where('id_nhan_vien', $user_login->id)->where('id_chuc_nang', $id_chuc_nang)->first();

        if (!$check) {
            return response()->json([
                'status'    =>  false,
                'message'   =>  'Bạn không có quyền sử dụng chức năng này!'
            ]);
        }
        $data = QuyDinhChoDiem::get();

        foreach ($data as $key => $value) {
            $value->stt = $key + 1;
        }

        ThongBao::create([
            'tieu_de'           =>   'Xuất excel quy định cho điểm',
            'noi_dung'          =>   'đã Xuất excel quy định cho điểm',
            'icon_thong_bao'    =>   'fa-regular fa-file-excel',
            'color_thong_bao'   =>   'text-success',
            'id_nhan_vien'      =>     $user_login->id
        ]);

        return Excel::download(new ExcelQuyDinhChoDiemExport($data), 'quy_dinh_cho_diem.xlsx');
    }
}
