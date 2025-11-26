<?php

use App\Http\Controllers\ChamCongController;
use App\Http\Controllers\ChiTietHopDongController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\KpiNhanVienController;
use App\Http\Controllers\LoaiHopDongController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\PhanQuyenController;
use App\Http\Controllers\PhongBanController;
use App\Http\Controllers\QuyDinhChoDiemController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\ThuongVaPhatController;
use App\Http\Controllers\TieuChiKPIController;
use App\Http\Controllers\TinNhanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/admin/dang-xuat', [NhanVienController::class, 'dangXuat'])->middleware("NhanVienMiddle");
Route::get('/admin/dang-xuat-all', [NhanVienController::class, 'dangXuatAll'])->middleware("NhanVienMiddle");
Route::post('/admin/thong-bao/data', [ThongBaoController::class, 'getdataThongBao'])->middleware("NhanVienMiddle");


Route::post('/admin/dang-nhap', [NhanVienController::class, 'login']);
Route::get('/admin/nhan-vien/data', [NhanVienController::class, 'getData'])->middleware("NhanVienMiddle");
Route::get('/nhan-vien/profile/data', [NhanVienController::class, 'getDataProfile'])->middleware("NhanVienMiddle");
Route::post('/nhan-vien/profile/update', [NhanVienController::class, 'updateProfile'])->middleware("NhanVienMiddle");


Route::get('/admin/nhan-vien/data-open', [NhanVienController::class, 'getDataOpen'])->middleware("NhanVienMiddle");
Route::get('/admin/nhan-vien/data-open-not-me', [NhanVienController::class, 'getDataOpenNotMe'])->middleware("NhanVienMiddle");
Route::post('/admin/nhan-vien/tim-kiem', [NhanVienController::class, 'timKiemNhanVien'])->middleware("NhanVienMiddle");
Route::post('/admin/nhan-vien/create', [NhanVienController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/nhan-vien/change-status', [NhanVienController::class, 'changeStatus'])->middleware("NhanVienMiddle");
Route::post('/admin/nhan-vien/update', [NhanVienController::class, 'updateNhanVien'])->middleware("NhanVienMiddle");
Route::post('/admin/nhan-vien/delete', [NhanVienController::class, 'deleteNhanVien'])->middleware("NhanVienMiddle");
Route::get('/admin/nhan-vien/xuat-excel', [NhanVienController::class, 'xuatExcelNhanVien'])->middleware("NhanVienMiddle");
Route::post('/admin/tinh-luong', [NhanVienController::class, 'tinhLuong'])->middleware("NhanVienMiddle");
Route::post('/admin/tinh-luong-4', [NhanVienController::class, 'tinhLuong4'])->middleware("NhanVienMiddle");
Route::post('/admin/luong/xuat-excel', [NhanVienController::class, 'xuatExcelLuong'])->middleware("NhanVienMiddle");
Route::post('/admin/luong-theo-thang/xuat-excel', [NhanVienController::class, 'xuatExcelLuongTheoThang'])->middleware("NhanVienMiddle");

Route::get('/admin/chuc-vu/data', [ChucVuController::class, 'getData'])->middleware("NhanVienMiddle");
Route::get('/admin/chuc-vu/data-open', [ChucVuController::class, 'getDataOpen'])->middleware("NhanVienMiddle");
Route::post('/admin/chuc-vu/create', [ChucVuController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/chuc-vu/change-status', [ChucVuController::class, 'changeStatus'])->middleware("NhanVienMiddle");
Route::post('/admin/chuc-vu/update', [ChucVuController::class, 'updateChucVu'])->middleware("NhanVienMiddle");
Route::post('/admin/chuc-vu/delete', [ChucVuController::class, 'deleteChucVu'])->middleware("NhanVienMiddle");
Route::get('/admin/chuc-vu/xuat-excel', [ChucVuController::class, 'xuatExcelChucVu'])->middleware("NhanVienMiddle");

Route::get('/admin/phong-ban/data', [PhongBanController::class, 'getData'])->middleware("NhanVienMiddle");
Route::get('/admin/phong-ban/data-open', [PhongBanController::class, 'getDataOpen'])->middleware("NhanVienMiddle");
Route::post('/admin/phong-ban/create', [PhongBanController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/phong-ban/change-status', [PhongBanController::class, 'changeStatus'])->middleware("NhanVienMiddle");
Route::post('/admin/phong-ban/update', [PhongBanController::class, 'updatePhongBan'])->middleware("NhanVienMiddle");
Route::post('/admin/phong-ban/delete', [PhongBanController::class, 'deletePhongBan'])->middleware("NhanVienMiddle");
Route::get('/admin/phong-ban/xuat-excel', [PhongBanController::class, 'xuatExcelPhongBan'])->middleware("NhanVienMiddle");

Route::get('/admin/tieu-chi-kpi/data', [TieuChiKPIController::class, 'getData'])->middleware("NhanVienMiddle");
Route::get('/admin/tieu-chi-kpi/data-open', [TieuChiKPIController::class, 'getDataOpen'])->middleware("NhanVienMiddle");
Route::post('/admin/tieu-chi-kpi/create', [TieuChiKPIController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/tieu-chi-kpi/change-status', [TieuChiKPIController::class, 'changeStatus'])->middleware("NhanVienMiddle");
Route::post('/admin/tieu-chi-kpi/update', [TieuChiKPIController::class, 'updateTieuChiKPI'])->middleware("NhanVienMiddle");
Route::post('/admin/tieu-chi-kpi/delete', [TieuChiKPIController::class, 'deleteTieuChiKPI'])->middleware("NhanVienMiddle");
Route::get('/admin/tieu-chi-kpi/xuat-excel', [TieuChiKPIController::class, 'xuatExcelTieuChiPKI'])->middleware("NhanVienMiddle");

Route::get('/admin/quy-dinh-cho-diem/data', [QuyDinhChoDiemController::class, 'getData'])->middleware("NhanVienMiddle");
Route::get('/admin/quy-dinh-cho-diem/data-open', [QuyDinhChoDiemController::class, 'getDataOpen'])->middleware("NhanVienMiddle");
Route::post('/admin/quy-dinh-cho-diem/create', [QuyDinhChoDiemController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/quy-dinh-cho-diem/change-status', [QuyDinhChoDiemController::class, 'changeStatus'])->middleware("NhanVienMiddle");
Route::post('/admin/quy-dinh-cho-diem/update', [QuyDinhChoDiemController::class, 'updateQuyDinhChoDiem'])->middleware("NhanVienMiddle");
Route::post('/admin/quy-dinh-cho-diem/delete', [QuyDinhChoDiemController::class, 'deleteQuyDinhChoDiem'])->middleware("NhanVienMiddle");
Route::get('/admin/quy-dinh-cho-diem/xuat-excel', [QuyDinhChoDiemController::class, 'xuatExcelQuyDinhChoDiem'])->middleware("NhanVienMiddle");

Route::get('/admin/loai-hop-dong/data', [LoaiHopDongController::class, 'getData'])->middleware("NhanVienMiddle");
Route::get('/admin/loai-hop-dong/data-open', [LoaiHopDongController::class, 'getDataOpen'])->middleware("NhanVienMiddle");
Route::post('/admin/loai-hop-dong/create', [LoaiHopDongController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/loai-hop-dong/change-status', [LoaiHopDongController::class, 'changeStatus'])->middleware("NhanVienMiddle");
Route::post('/admin/loai-hop-dong/update', [LoaiHopDongController::class, 'updateLoaiHopDong'])->middleware("NhanVienMiddle");
Route::post('/admin/loai-hop-dong/delete', [LoaiHopDongController::class, 'deleteLoaiHopDong'])->middleware("NhanVienMiddle");
Route::get('/admin/loai-hop-dong/xuat-excel', [LoaiHopDongController::class, 'xuatExcelLoaiHopDong'])->middleware("NhanVienMiddle");


Route::get('/admin/chi-tiet-hop-dong/data', [ChiTietHopDongController::class, 'getData'])->middleware("NhanVienMiddle");
Route::post('/admin/chi-tiet-hop-dong/create', [ChiTietHopDongController::class, 'store'])->middleware("NhanVienMiddle");
Route::get('/admin/chi-tiet-hop-dong/xuat-excel', [ChiTietHopDongController::class, 'xuatExcelChiTietHopDong'])->middleware("NhanVienMiddle");

Route::get('/admin/kpi-nhan-vien/data', [KpiNhanVienController::class, 'getData'])->middleware("NhanVienMiddle");
// Route::post('/admin/kpi-nhan-vien/create', [KpiNhanVienController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/kpi-nhan-vien/cham-diem', [KpiNhanVienController::class, 'chamDiem'])->middleware("NhanVienMiddle");
Route::post('/admin/kpi-nhan-vien/update', [KpiNhanVienController::class, 'updateKpiNhanVien'])->middleware("NhanVienMiddle");
Route::post('/admin/kpi-nhan-vien/delete', [KpiNhanVienController::class, 'deleteKpiNhanVien'])->middleware("NhanVienMiddle");
Route::post('/admin/kpi-nhan-vien/tim-kiem', [KpiNhanVienController::class, 'timKiemKpiNhanVien'])->middleware("NhanVienMiddle");
Route::get('/admin/kpi-nhan-vien/xuat-excel', [KpiNhanVienController::class, 'xuatExcelKPINhanVien'])->middleware("NhanVienMiddle");

Route::get('/admin/cham-cong/data', [ChamCongController::class, 'getData'])->middleware("NhanVienMiddle");
Route::post('/admin/cham-cong/create', [ChamCongController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/cham-cong/update', [ChamCongController::class, 'updateChamCong'])->middleware("NhanVienMiddle");
Route::post('/admin/cham-cong/delete', [ChamCongController::class, 'deleteChamCong'])->middleware("NhanVienMiddle");
Route::get('/admin/cham-cong/xuat-excel', [ChamCongController::class, 'xuatExcelChamCong'])->middleware("NhanVienMiddle");

Route::get('/admin/thuong-va-phat/data', [ThuongVaPhatController::class, 'getData'])->middleware("NhanVienMiddle");
// Route::post('/admin/thuong-va-phat/create', [ThuongVaPhatController::class, 'store'])->middleware("NhanVienMiddle");
Route::post('/admin/thuong-va-phat/update', [ThuongVaPhatController::class, 'updateThuongPhat'])->middleware("NhanVienMiddle");
Route::post('/admin/thuong-va-phat/delete', [ThuongVaPhatController::class, 'deleteThuongPhat'])->middleware("NhanVienMiddle");
Route::post('/admin/thuong-va-phat/tim-kiem', [ThuongVaPhatController::class, 'timKiemThuongPhat'])->middleware("NhanVienMiddle");
Route::get('/admin/thuong-va-phat/xuat-excel', [ThuongVaPhatController::class, 'xuatExcelThuongVaPhat'])->middleware("NhanVienMiddle");

Route::post('/admin/cham-cong/thong-ke', [ThongKeController::class, 'thongKeChamCong'])->middleware("NhanVienMiddle");
Route::post('/admin/kpi-nhan-vien/thong-ke', [ThongKeController::class, 'thongKeKPINhanVien'])->middleware("NhanVienMiddle");
Route::post('/admin/diem-phat/thong-ke', [ThongKeController::class, 'thongKeDiemPhat'])->middleware("NhanVienMiddle");
Route::post('/admin/diem-thuong/thong-ke', [ThongKeController::class, 'thongKeDiemThuong'])->middleware("NhanVienMiddle");

Route::post('/admin/chuc-nang/data', [PhanQuyenController::class, 'getListChucNang'])->middleware("NhanVienMiddle");
Route::post('/admin/phan-quyen/create', [PhanQuyenController::class, 'setQuyen'])->middleware("NhanVienMiddle");
Route::post('/admin/phan-quyen/delete', [PhanQuyenController::class, 'delQuyen'])->middleware("NhanVienMiddle");

Route::get('/admin/check-login', [NhanVienController::class, 'checkLogin']);

Route::post('/admin/chat/data', [TinNhanController::class, 'chatData'])->middleware("NhanVienMiddle");
Route::post('/admin/chat/create', [TinNhanController::class, 'store'])->middleware("NhanVienMiddle");

