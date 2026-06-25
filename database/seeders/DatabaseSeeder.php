<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private array $columnCache = [];

    public function run(): void
    {
        $this->truncateTables();

        $projects = $this->seedProjects();
        $vendors = $this->seedVendors();
        $users = $this->seedUsers($vendors);
        $equipments = $this->seedHeavyEquipments($vendors, $projects);
        $operators = $this->seedOperators($vendors);
        $purchaseOrders = $this->seedPurchaseOrders($vendors);

        $this->seedP2HChecks($equipments, $users);
        $this->seedStorings($equipments, $users);

        $approvedTimesheetA = $this->seedTimesheet([
            'timesheet_no' => 'KPI/TS/2026/IV/0001',
            'qr_token' => 'TSAPR2026A0001X',
            'foreman_id' => $users['foreman_agus'],
            'vendor_id' => $vendors['bms'],
            'purchase_order_id' => $purchaseOrders['po_bms_001'],
            'project_id' => $projects['pabrik_1'] ?? null,
            'doc_date' => '2026-04-18',
            'shift' => 'Shift 1',
            'status' => 'approved',
            'remarks' => 'Pengupasan material overburden area utara.',
            'reject_reason' => null,
            'latitude' => '-6.016000',
            'longitude' => '106.053500',
            'spv_id' => $users['spv_candra'],
            'manager_id' => $users['manager_irwan'],
            'spv_approved_at' => '2026-04-18 17:15:00',
            'manager_approved_at' => '2026-04-18 18:05:00',
            'location' => 'Pit Arahan',
            'created_at' => '2026-04-18 16:45:00',
            'updated_at' => '2026-04-18 18:05:00',
        ], [
            [
                'heavy_equipment_id' => $equipments['ex_01'],
                'unit_code' => 'EX-01',
                'category' => 'Excavator',
                'operator_id' => $operators['sutrisno'],
                'operator_name' => 'Sutrisno',
                'start_time' => '08:00:00',
                'end_time' => '16:00:00',
                'total_hours' => 7,
                'deduction_hours' => 1,
                'work_type' => 'working',
                'remarks' => 'Loading material ke dump truck.',
                'price_per_hour' => 350000,
                'total_harga' => 2450000,
                'created_at' => '2026-04-18 16:45:00',
                'updated_at' => '2026-04-18 16:45:00',
            ],
            [
                'heavy_equipment_id' => $equipments['dt_01'],
                'unit_code' => 'DT-01',
                'category' => 'Dump Truck',
                'operator_id' => $operators['darmawan'],
                'operator_name' => 'Darmawan',
                'start_time' => '08:00:00',
                'end_time' => '16:00:00',
                'total_hours' => 7,
                'deduction_hours' => 1,
                'work_type' => 'working',
                'remarks' => 'Hauling material ke disposal barat.',
                'price_per_hour' => 280000,
                'total_harga' => 1960000,
                'created_at' => '2026-04-18 16:45:00',
                'updated_at' => '2026-04-18 16:45:00',
            ],
        ], [
            [
                'user_id' => $users['foreman_agus'],
                'action' => 'created',
                'notes' => 'Foreman membuat laporan timesheet baru.',
                'created_at' => '2026-04-18 16:45:00',
                'updated_at' => '2026-04-18 16:45:00',
            ],
            [
                'user_id' => $users['spv_candra'],
                'action' => 'approved_spv',
                'notes' => 'Dokumen diverifikasi dan disetujui oleh SPV.',
                'created_at' => '2026-04-18 17:15:00',
                'updated_at' => '2026-04-18 17:15:00',
            ],
            [
                'user_id' => $users['manager_irwan'],
                'action' => 'approved_manager',
                'notes' => 'Dokumen mendapatkan Final Approval dari Manager. PO: PO-BMS-0426-001 (PO Baru Dibuat)',
                'created_at' => '2026-04-18 18:05:00',
                'updated_at' => '2026-04-18 18:05:00',
            ],
        ]);

        $approvedTimesheetB = $this->seedTimesheet([
            'timesheet_no' => 'KPI/TS/2026/IV/0002',
            'qr_token' => 'TSAPR2026A0002Y',
            'foreman_id' => $users['foreman_budi'],
            'vendor_id' => $vendors['stp'],
            'purchase_order_id' => $purchaseOrders['po_stp_001'],
            'project_id' => $projects['pabrik_1'] ?? null,
            'doc_date' => '2026-04-19',
            'shift' => 'Shift 2',
            'status' => 'approved',
            'remarks' => 'Perataan akses jalan hauling.',
            'latitude' => '-6.017120',
            'longitude' => '106.051880',
            'spv_id' => $users['spv_rendi'],
            'manager_id' => $users['manager_irwan'],
            'spv_approved_at' => '2026-04-19 22:00:00',
            'manager_approved_at' => '2026-04-19 22:35:00',
            'location' => 'Jalan Hauling KM 5',
            'created_at' => '2026-04-19 20:10:00',
            'updated_at' => '2026-04-19 22:35:00',
        ], [
            [
                'heavy_equipment_id' => $equipments['bl_01'],
                'unit_code' => 'BL-01',
                'category' => 'Bulldozer',
                'operator_id' => $operators['gunawan'],
                'operator_name' => 'Gunawan',
                'start_time' => '19:00:00',
                'end_time' => '03:00:00',
                'total_hours' => 7,
                'deduction_hours' => 1,
                'work_type' => 'working',
                'remarks' => 'Dozing dan leveling area hauling.',
                'price_per_hour' => 480000,
                'total_harga' => 3360000,
                'created_at' => '2026-04-19 20:10:00',
                'updated_at' => '2026-04-19 20:10:00',
            ],
            [
                'heavy_equipment_id' => $equipments['cr_01'],
                'unit_code' => 'CR-01',
                'category' => 'Crane',
                'operator_id' => $operators['indra'],
                'operator_name' => 'Indra Kusuma',
                'start_time' => '19:00:00',
                'end_time' => '23:00:00',
                'total_hours' => 4,
                'deduction_hours' => 0,
                'work_type' => 'standby',
                'remarks' => 'Standby erection support line 3.',
                'price_per_hour' => 650000,
                'total_harga' => 2600000,
                'created_at' => '2026-04-19 20:10:00',
                'updated_at' => '2026-04-19 20:10:00',
            ],
        ], [
            [
                'user_id' => $users['foreman_budi'],
                'action' => 'created',
                'notes' => 'Foreman membuat laporan timesheet baru.',
                'created_at' => '2026-04-19 20:10:00',
                'updated_at' => '2026-04-19 20:10:00',
            ],
            [
                'user_id' => $users['spv_rendi'],
                'action' => 'approved_spv',
                'notes' => 'Dokumen diverifikasi dan disetujui oleh SPV.',
                'created_at' => '2026-04-19 22:00:00',
                'updated_at' => '2026-04-19 22:00:00',
            ],
            [
                'user_id' => $users['manager_irwan'],
                'action' => 'approved_manager',
                'notes' => 'Dokumen mendapatkan Final Approval dari Manager. PO: PO-STP-0426-001 (PO Baru Dibuat)',
                'created_at' => '2026-04-19 22:35:00',
                'updated_at' => '2026-04-19 22:35:00',
            ],
        ]);

        $this->seedTimesheet([
            'timesheet_no' => 'KPI/TS/2026/IV/0003',
            'qr_token' => 'TSAPR2026A0003Z',
            'foreman_id' => $users['foreman_cahyo'],
            'vendor_id' => $vendors['abn'],
            'project_id' => $projects['stockyard'] ?? null,
            'doc_date' => '2026-04-20',
            'shift' => 'Non Shift',
            'status' => 'pending_spv',
            'remarks' => 'Pemindahan pipa ke area stockyard.',
            'latitude' => '-6.014330',
            'longitude' => '106.050420',
            'location' => 'Workshop',
            'created_at' => '2026-04-20 09:00:00',
            'updated_at' => '2026-04-20 09:00:00',
        ], [
            [
                'heavy_equipment_id' => $equipments['fl_01'],
                'unit_code' => 'FL-01',
                'category' => 'Forklift',
                'operator_id' => $operators['joko'],
                'operator_name' => 'Joko Purnomo',
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'total_hours' => 4,
                'deduction_hours' => 0,
                'work_type' => 'working',
                'remarks' => 'Material handling stockyard.',
                'price_per_hour' => 180000,
                'total_harga' => 720000,
                'created_at' => '2026-04-20 09:00:00',
                'updated_at' => '2026-04-20 09:00:00',
            ],
            [
                'heavy_equipment_id' => $equipments['wl_01'],
                'unit_code' => 'WL-01',
                'category' => 'Wheel Loader',
                'operator_id' => $operators['kurniawan'],
                'operator_name' => 'Kurniawan',
                'start_time' => '13:00:00',
                'end_time' => '17:00:00',
                'total_hours' => 4,
                'deduction_hours' => 0,
                'work_type' => 'working',
                'remarks' => 'Loading pasir silika.',
                'price_per_hour' => 380000,
                'total_harga' => 1520000,
                'created_at' => '2026-04-20 09:00:00',
                'updated_at' => '2026-04-20 09:00:00',
            ],
        ], [
            [
                'user_id' => $users['foreman_cahyo'],
                'action' => 'created',
                'notes' => 'Foreman membuat laporan timesheet baru.',
                'created_at' => '2026-04-20 09:00:00',
                'updated_at' => '2026-04-20 09:00:00',
            ],
        ]);

        $this->seedTimesheet([
            'timesheet_no' => 'KPI/TS/2026/IV/0004',
            'qr_token' => 'TSAPR2026A0004Q',
            'foreman_id' => $users['foreman_agus'],
            'vendor_id' => $vendors['bms'],
            'project_id' => $projects['pabrik_2'] ?? null,
            'doc_date' => '2026-04-21',
            'shift' => 'Shift 1',
            'status' => 'pending_manager',
            'remarks' => 'Pembersihan area pondasi line 2.',
            'latitude' => '-6.015480',
            'longitude' => '106.052910',
            'spv_id' => $users['spv_candra'],
            'spv_approved_at' => '2026-04-21 16:20:00',
            'location' => 'Front Loading A',
            'created_at' => '2026-04-21 15:10:00',
            'updated_at' => '2026-04-21 16:20:00',
        ], [
            [
                'heavy_equipment_id' => $equipments['ex_02'],
                'unit_code' => 'EX-02',
                'category' => 'Excavator',
                'operator_id' => $operators['eko'],
                'operator_name' => 'Eko Wahyudi',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'total_hours' => 8,
                'deduction_hours' => 1,
                'work_type' => 'working',
                'remarks' => 'Excavation pondasi utilitas.',
                'price_per_hour' => 420000,
                'total_harga' => 3360000,
                'created_at' => '2026-04-21 15:10:00',
                'updated_at' => '2026-04-21 15:10:00',
            ],
        ], [
            [
                'user_id' => $users['foreman_agus'],
                'action' => 'created',
                'notes' => 'Foreman membuat laporan timesheet baru.',
                'created_at' => '2026-04-21 15:10:00',
                'updated_at' => '2026-04-21 15:10:00',
            ],
            [
                'user_id' => $users['spv_candra'],
                'action' => 'approved_spv',
                'notes' => 'Dokumen diverifikasi dan disetujui oleh SPV.',
                'created_at' => '2026-04-21 16:20:00',
                'updated_at' => '2026-04-21 16:20:00',
            ],
        ]);

        $this->seedTimesheet([
            'timesheet_no' => 'KPI/TS/2026/IV/0005',
            'qr_token' => 'TSAPR2026A0005P',
            'foreman_id' => $users['foreman_budi'],
            'vendor_id' => $vendors['stp'],
            'project_id' => $projects['pabrik_2'] ?? null,
            'doc_date' => '2026-04-22',
            'shift' => 'Non Shift',
            'status' => 'rejected',
            'remarks' => 'Mobilisasi crane support erection.',
            'reject_reason' => 'Jam kerja crane belum sesuai bukti lapangan.',
            'latitude' => '-6.018310',
            'longitude' => '106.054120',
            'spv_id' => $users['spv_rendi'],
            'manager_id' => $users['manager_irwan'],
            'spv_approved_at' => '2026-04-22 13:20:00',
            'location' => 'Workshop',
            'created_at' => '2026-04-22 11:00:00',
            'updated_at' => '2026-04-22 14:15:00',
        ], [
            [
                'heavy_equipment_id' => $equipments['cr_01'],
                'unit_code' => 'CR-01',
                'category' => 'Crane',
                'operator_id' => $operators['hadi'],
                'operator_name' => 'Hadi Santoso',
                'start_time' => '09:00:00',
                'end_time' => '15:00:00',
                'total_hours' => 5,
                'deduction_hours' => 1,
                'work_type' => 'working',
                'remarks' => 'Setup crane untuk area erection.',
                'price_per_hour' => 650000,
                'total_harga' => 3250000,
                'created_at' => '2026-04-22 11:00:00',
                'updated_at' => '2026-04-22 11:00:00',
            ],
        ], [
            [
                'user_id' => $users['foreman_budi'],
                'action' => 'created',
                'notes' => 'Foreman membuat laporan timesheet baru.',
                'created_at' => '2026-04-22 11:00:00',
                'updated_at' => '2026-04-22 11:00:00',
            ],
            [
                'user_id' => $users['spv_rendi'],
                'action' => 'approved_spv',
                'notes' => 'Dokumen diverifikasi dan disetujui oleh SPV.',
                'created_at' => '2026-04-22 13:20:00',
                'updated_at' => '2026-04-22 13:20:00',
            ],
            [
                'user_id' => $users['manager_irwan'],
                'action' => 'rejected',
                'notes' => 'Dokumen ditolak oleh MANAGER. Alasan: Jam kerja crane belum sesuai bukti lapangan.',
                'created_at' => '2026-04-22 14:15:00',
                'updated_at' => '2026-04-22 14:15:00',
            ],
        ]);

        $this->seedTimesheet([
            'timesheet_no' => 'KPI/TS/2026/IV/0006',
            'qr_token' => 'TSAPR2026A0006N',
            'foreman_id' => $users['foreman_budi'],
            'vendor_id' => $vendors['stp'],
            'purchase_order_id' => $purchaseOrders['po_stp_002'],
            'project_id' => $projects['pabrik_2'] ?? null,
            'doc_date' => '2026-04-23',
            'shift' => 'Shift 1',
            'status' => 'approved',
            'remarks' => 'Revisi timesheet crane setelah verifikasi ulang.',
            'latitude' => '-6.018120',
            'longitude' => '106.053980',
            'spv_id' => $users['spv_rendi'],
            'manager_id' => $users['manager_irwan'],
            'spv_approved_at' => '2026-04-23 11:10:00',
            'manager_approved_at' => '2026-04-23 11:45:00',
            'location' => 'Workshop',
            'created_at' => '2026-04-23 08:35:00',
            'updated_at' => '2026-04-23 11:45:00',
        ], [
            [
                'heavy_equipment_id' => $equipments['cr_01'],
                'unit_code' => 'CR-01',
                'category' => 'Crane',
                'operator_id' => $operators['indra'],
                'operator_name' => 'Indra Kusuma',
                'start_time' => '08:00:00',
                'end_time' => '16:00:00',
                'total_hours' => 7,
                'deduction_hours' => 1,
                'work_type' => 'working',
                'remarks' => 'Lifting pipa line workshop.',
                'price_per_hour' => 650000,
                'total_harga' => 4550000,
                'created_at' => '2026-04-23 08:35:00',
                'updated_at' => '2026-04-23 08:35:00',
            ],
        ], [
            [
                'user_id' => $users['foreman_budi'],
                'action' => 'created',
                'notes' => 'Foreman membuat laporan timesheet baru.',
                'created_at' => '2026-04-23 08:35:00',
                'updated_at' => '2026-04-23 08:35:00',
            ],
            [
                'user_id' => $users['manager_irwan'],
                'action' => 'rejected',
                'notes' => 'Dokumen ditolak oleh MANAGER. Alasan: Jam kerja crane belum sesuai bukti lapangan.',
                'created_at' => '2026-04-22 14:15:00',
                'updated_at' => '2026-04-22 14:15:00',
            ],
            [
                'user_id' => $users['foreman_budi'],
                'action' => 'revised',
                'notes' => 'Foreman melakukan revisi dokumen.',
                'created_at' => '2026-04-23 08:35:00',
                'updated_at' => '2026-04-23 08:35:00',
            ],
            [
                'user_id' => $users['spv_rendi'],
                'action' => 'approved_spv',
                'notes' => 'Dokumen diverifikasi dan disetujui oleh SPV.',
                'created_at' => '2026-04-23 11:10:00',
                'updated_at' => '2026-04-23 11:10:00',
            ],
            [
                'user_id' => $users['manager_irwan'],
                'action' => 'approved_manager',
                'notes' => 'Dokumen mendapatkan Final Approval dari Manager. PO: PO-STP-0426-002 (PO Baru Dibuat)',
                'created_at' => '2026-04-23 11:45:00',
                'updated_at' => '2026-04-23 11:45:00',
            ],
        ]);

        $this->seedTimesheet([
            'timesheet_no' => 'KPI/TS/2026/IV/0007',
            'qr_token' => 'TSAPR2026A0007M',
            'foreman_id' => $users['foreman_cahyo'],
            'vendor_id' => $vendors['abn'],
            'project_id' => $projects['stockyard'] ?? null,
            'doc_date' => '2026-04-24',
            'shift' => 'Shift 2',
            'status' => 'approved',
            'purchase_order_id' => $purchaseOrders['po_abn_001'],
            'remarks' => 'Operasi forklift dan grader area stockyard.',
            'latitude' => '-6.013920',
            'longitude' => '106.049870',
            'spv_id' => $users['spv_candra'],
            'manager_id' => $users['manager_irwan'],
            'spv_approved_at' => '2026-04-24 20:00:00',
            'manager_approved_at' => '2026-04-24 20:40:00',
            'location' => 'Stockyard Timur',
            'created_at' => '2026-04-24 18:20:00',
            'updated_at' => '2026-04-24 20:40:00',
        ], [
            [
                'heavy_equipment_id' => $equipments['fl_02'],
                'unit_code' => 'FL-02',
                'category' => 'Forklift',
                'operator_id' => $operators['lukman'],
                'operator_name' => 'Lukman Hakim',
                'start_time' => '18:00:00',
                'end_time' => '23:00:00',
                'total_hours' => 5,
                'deduction_hours' => 0,
                'work_type' => 'working',
                'remarks' => 'Loading finished goods.',
                'price_per_hour' => 200000,
                'total_harga' => 1000000,
                'created_at' => '2026-04-24 18:20:00',
                'updated_at' => '2026-04-24 18:20:00',
            ],
            [
                'heavy_equipment_id' => $equipments['gd_01'],
                'unit_code' => 'GD-01',
                'category' => 'Grader',
                'operator_id' => $operators['joko'],
                'operator_name' => 'Joko Purnomo',
                'start_time' => '18:00:00',
                'end_time' => '22:00:00',
                'total_hours' => 4,
                'deduction_hours' => 0,
                'work_type' => 'working',
                'remarks' => 'Perapihan jalur logistik.',
                'price_per_hour' => 410000,
                'total_harga' => 1640000,
                'created_at' => '2026-04-24 18:20:00',
                'updated_at' => '2026-04-24 18:20:00',
            ],
        ], [
            [
                'user_id' => $users['foreman_cahyo'],
                'action' => 'created',
                'notes' => 'Foreman membuat laporan timesheet baru.',
                'created_at' => '2026-04-24 18:20:00',
                'updated_at' => '2026-04-24 18:20:00',
            ],
            [
                'user_id' => $users['spv_candra'],
                'action' => 'approved_spv',
                'notes' => 'Dokumen diverifikasi dan disetujui oleh SPV.',
                'created_at' => '2026-04-24 20:00:00',
                'updated_at' => '2026-04-24 20:00:00',
            ],
            [
                'user_id' => $users['manager_irwan'],
                'action' => 'approved_manager',
                'notes' => 'Dokumen mendapatkan Final Approval dari Manager. PO: PO-ABN-0426-001 (PO Baru Dibuat)',
                'created_at' => '2026-04-24 20:40:00',
                'updated_at' => '2026-04-24 20:40:00',
            ],
        ]);

        $this->seedRecapDocuments([
            [
                'document_no' => 'RECAP-PO-202604-001',
                'qr_token' => (string) Str::uuid(),
                'purchase_order_id' => $purchaseOrders['po_bms_001'],
                'vendor_id' => $vendors['bms'],
                'total_timesheets' => 1,
                'total_hours' => 14,
                'total_amount' => 4410000,
                'generated_by' => $users['admin_dev'],
                'created_at' => '2026-04-25 10:00:00',
                'updated_at' => '2026-04-25 10:00:00',
            ],
            [
                'document_no' => 'RECAP-PO-202604-002',
                'qr_token' => (string) Str::uuid(),
                'purchase_order_id' => $purchaseOrders['po_stp_002'],
                'vendor_id' => $vendors['stp'],
                'total_timesheets' => 2,
                'total_hours' => 18,
                'total_amount' => 10510000,
                'generated_by' => $users['admin_dev'],
                'created_at' => '2026-04-25 11:30:00',
                'updated_at' => '2026-04-25 11:30:00',
            ],
            [
                'document_no' => 'RECAP-PO-202604-003',
                'qr_token' => (string) Str::uuid(),
                'purchase_order_id' => $purchaseOrders['po_abn_001'],
                'vendor_id' => $vendors['abn'],
                'total_timesheets' => 1,
                'total_hours' => 9,
                'total_amount' => 2640000,
                'generated_by' => $users['admin_dev'],
                'created_at' => '2026-04-25 13:00:00',
                'updated_at' => '2026-04-25 13:00:00',
            ],
        ]);

        $this->command?->info('Seeder lengkap berhasil dibuat: master, transaksi, approval log, storing, P2H, PO, dan recap document.');
        $this->command?->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@kpi.co.id', 'password'],
                ['Manager', 'manager@kpi.co.id', 'password'],
                ['SPV', 'spv.candra@kpi.co.id', 'password'],
                ['SPV', 'spv.rendi@kpi.co.id', 'password'],
                ['Foreman', 'agus@kpi.co.id', 'password'],
                ['Foreman', 'budi@kpi.co.id', 'password'],
                ['Foreman', 'cahyo@kpi.co.id', 'password'],
                ['Vendor BMS', 'vendor.bms@kpi.co.id', 'password'],
                ['Vendor STP', 'vendor.stp@kpi.co.id', 'password'],
                ['Vendor ABN', 'vendor.abn@kpi.co.id', 'password'],
                ['Vendor KPI', 'vendor.internal@kpi.co.id', 'password'],
            ]
        );
    }

    private function truncateTables(): void
    {
        $tables = [
            'timesheet_logs',
            'timesheet_details',
            'p2h_checks',
            'storings',
            'recap_documents',
            'notifications',
            'timesheets',
            'purchase_orders',
            'operators',
            'heavy_equipments',
            'users',
            'vendors',
            'projects',
        ];

        Schema::disableForeignKeyConstraints();
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }
        Schema::enableForeignKeyConstraints();
    }

    private function seedProjects(): array
    {
        if (!Schema::hasTable('projects')) {
            return [];
        }

        $rows = [
            'pabrik_1' => [
                'code' => 'PRJ-001',
                'name' => 'Peningkatan Area Produksi Line 1',
                'location' => 'Cilegon Plant Area 1',
                'budget_limit' => 2500000000,
                'start_date' => '2026-01-10',
                'end_date' => '2026-06-30',
                'status' => 'active',
                'created_at' => '2026-01-10 08:00:00',
                'updated_at' => '2026-01-10 08:00:00',
            ],
            'pabrik_2' => [
                'code' => 'PRJ-002',
                'name' => 'Pekerjaan Infrastruktur Workshop',
                'location' => 'Workshop KPI',
                'budget_limit' => 1750000000,
                'start_date' => '2026-02-01',
                'end_date' => '2026-07-31',
                'status' => 'active',
                'created_at' => '2026-02-01 08:00:00',
                'updated_at' => '2026-02-01 08:00:00',
            ],
            'stockyard' => [
                'code' => 'PRJ-003',
                'name' => 'Optimalisasi Stockyard Timur',
                'location' => 'Stockyard Timur',
                'budget_limit' => 980000000,
                'start_date' => '2026-03-01',
                'end_date' => '2026-08-15',
                'status' => 'active',
                'created_at' => '2026-03-01 08:00:00',
                'updated_at' => '2026-03-01 08:00:00',
            ],
        ];

        $ids = [];
        foreach ($rows as $key => $row) {
            $ids[$key] = $this->insertAndGetId('projects', $row);
        }

        return $ids;
    }

    private function seedVendors(): array
    {
        $rows = [
            'kpi_internal' => [
                'name' => 'PT KPI (Internal)',
                'address' => 'Jl. Australia I Kawasan Industri Krakatau, Cilegon',
                'phone' => '0254-392476',
                'pic_name' => 'Satria Nugraha',
                'bank_name' => 'Bank Mandiri',
                'bank_account' => '1200012345678',
                'status' => 'active',
                'created_at' => '2026-01-06 08:00:00',
                'updated_at' => '2026-01-06 08:00:00',
            ],
            'bms' => [
                'name' => 'PT Bumi Maju Sejahtera',
                'address' => 'Jl. Raya Anyer No. 88, Cilegon',
                'phone' => '081234567890',
                'pic_name' => 'Ahmad Fauzi',
                'bank_name' => 'Bank BRI',
                'bank_account' => '2100004567812',
                'status' => 'active',
                'created_at' => '2026-01-06 08:15:00',
                'updated_at' => '2026-01-06 08:15:00',
            ],
            'stp' => [
                'name' => 'CV Sinar Teknik Perkasa',
                'address' => 'Jl. Kota Baja No. 12, Serang',
                'phone' => '081298765432',
                'pic_name' => 'Dewi Rahayu',
                'bank_name' => 'Bank BNI',
                'bank_account' => '3100005678123',
                'status' => 'active',
                'created_at' => '2026-01-06 08:30:00',
                'updated_at' => '2026-01-06 08:30:00',
            ],
            'abn' => [
                'name' => 'PT Alat Berat Nusantara',
                'address' => 'Jl. Industri Raya No. 5, Tangerang',
                'phone' => '081122334455',
                'pic_name' => 'Hendra Kurniawan',
                'bank_name' => 'Bank Mandiri',
                'bank_account' => '4100006781234',
                'status' => 'active',
                'created_at' => '2026-01-06 08:45:00',
                'updated_at' => '2026-01-06 08:45:00',
            ],
        ];

        $ids = [];
        foreach ($rows as $key => $row) {
            $ids[$key] = $this->insertAndGetId('vendors', $row);
        }

        return $ids;
    }

    private function seedUsers(array $vendors): array
    {
        $password = Hash::make('password');

        $rows = [
            'admin_dev' => [
                'name' => 'Super Admin KPI',
                'email' => 'admin@kpi.co.id',
                'password' => $password,
                'role' => 'admin',
                'vendor_id' => null,
                'created_at' => '2026-01-07 07:30:00',
                'updated_at' => '2026-01-07 07:30:00',
            ],
            'manager_irwan' => [
                'name' => 'Irwan Setiawan',
                'email' => 'manager@kpi.co.id',
                'password' => $password,
                'role' => 'manager',
                'vendor_id' => null,
                'created_at' => '2026-01-07 07:35:00',
                'updated_at' => '2026-01-07 07:35:00',
            ],
            'spv_candra' => [
                'name' => 'Candra Pratama',
                'email' => 'spv.candra@kpi.co.id',
                'password' => $password,
                'role' => 'spv',
                'vendor_id' => null,
                'created_at' => '2026-01-07 07:40:00',
                'updated_at' => '2026-01-07 07:40:00',
            ],
            'spv_rendi' => [
                'name' => 'Rendi Saputra',
                'email' => 'spv.rendi@kpi.co.id',
                'password' => $password,
                'role' => 'spv',
                'vendor_id' => null,
                'created_at' => '2026-01-07 07:45:00',
                'updated_at' => '2026-01-07 07:45:00',
            ],
            'foreman_agus' => [
                'name' => 'Agus Setiawan',
                'email' => 'agus@kpi.co.id',
                'password' => $password,
                'role' => 'foreman',
                'vendor_id' => null,
                'created_at' => '2026-01-07 07:50:00',
                'updated_at' => '2026-01-07 07:50:00',
            ],
            'foreman_budi' => [
                'name' => 'Budi Prasetyo',
                'email' => 'budi@kpi.co.id',
                'password' => $password,
                'role' => 'foreman',
                'vendor_id' => null,
                'created_at' => '2026-01-07 07:55:00',
                'updated_at' => '2026-01-07 07:55:00',
            ],
            'foreman_cahyo' => [
                'name' => 'Cahyo Wibowo',
                'email' => 'cahyo@kpi.co.id',
                'password' => $password,
                'role' => 'foreman',
                'vendor_id' => null,
                'created_at' => '2026-01-07 08:00:00',
                'updated_at' => '2026-01-07 08:00:00',
            ],
            'vendor_bms' => [
                'name' => 'Ahmad Fauzi',
                'email' => 'vendor.bms@kpi.co.id',
                'password' => $password,
                'role' => 'vendor',
                'vendor_id' => $vendors['bms'],
                'created_at' => '2026-01-07 08:05:00',
                'updated_at' => '2026-01-07 08:05:00',
            ],
            'vendor_stp' => [
                'name' => 'Dewi Rahayu',
                'email' => 'vendor.stp@kpi.co.id',
                'password' => $password,
                'role' => 'vendor',
                'vendor_id' => $vendors['stp'],
                'created_at' => '2026-01-07 08:10:00',
                'updated_at' => '2026-01-07 08:10:00',
            ],
            'vendor_abn' => [
                'name' => 'Hendra Kurniawan',
                'email' => 'vendor.abn@kpi.co.id',
                'password' => $password,
                'role' => 'vendor',
                'vendor_id' => $vendors['abn'],
                'created_at' => '2026-01-07 08:15:00',
                'updated_at' => '2026-01-07 08:15:00',
            ],
            'vendor_kpi' => [
                'name' => 'Satria Nugraha',
                'email' => 'vendor.internal@kpi.co.id',
                'password' => $password,
                'role' => 'vendor',
                'vendor_id' => $vendors['kpi_internal'],
                'created_at' => '2026-01-07 08:20:00',
                'updated_at' => '2026-01-07 08:20:00',
            ],
        ];

        $ids = [];
        foreach ($rows as $key => $row) {
            $ids[$key] = $this->insertAndGetId('users', $row);
        }

        return $ids;
    }

    private function seedHeavyEquipments(array $vendors, array $projects): array
    {
        $rows = [
            'ex_01' => [
                'vendor_id' => $vendors['bms'],
                'project_id' => $projects['pabrik_1'] ?? null,
                'unit_code' => 'EX-01',
                'brand' => 'Komatsu',
                'model' => 'PC200-8',
                'price' => 1250000000,
                'category' => 'Excavator',
                'status' => 'active',
                'price_per_hour' => 350000,
                'created_at' => '2026-01-08 08:00:00',
                'updated_at' => '2026-01-08 08:00:00',
            ],
            'ex_02' => [
                'vendor_id' => $vendors['bms'],
                'project_id' => $projects['pabrik_2'] ?? null,
                'unit_code' => 'EX-02',
                'brand' => 'Komatsu',
                'model' => 'PC300-8',
                'price' => 1475000000,
                'category' => 'Excavator',
                'status' => 'active',
                'price_per_hour' => 420000,
                'created_at' => '2026-01-08 08:10:00',
                'updated_at' => '2026-01-08 08:10:00',
            ],
            'dt_01' => [
                'vendor_id' => $vendors['bms'],
                'project_id' => $projects['pabrik_1'] ?? null,
                'unit_code' => 'DT-01',
                'brand' => 'Hino',
                'model' => '500 FM260',
                'price' => 775000000,
                'category' => 'Dump Truck',
                'status' => 'active',
                'price_per_hour' => 280000,
                'created_at' => '2026-01-08 08:20:00',
                'updated_at' => '2026-01-08 08:20:00',
            ],
            'dt_02' => [
                'vendor_id' => $vendors['bms'],
                'project_id' => $projects['pabrik_2'] ?? null,
                'unit_code' => 'DT-02',
                'brand' => 'Hino',
                'model' => '500 FM260',
                'price' => 775000000,
                'category' => 'Dump Truck',
                'status' => 'maintenance',
                'price_per_hour' => 280000,
                'created_at' => '2026-01-08 08:25:00',
                'updated_at' => '2026-04-21 09:00:00',
            ],
            'bl_01' => [
                'vendor_id' => $vendors['stp'],
                'project_id' => $projects['pabrik_1'] ?? null,
                'unit_code' => 'BL-01',
                'brand' => 'Komatsu',
                'model' => 'D85ESS-2',
                'price' => 1650000000,
                'category' => 'Bulldozer',
                'status' => 'active',
                'price_per_hour' => 480000,
                'created_at' => '2026-01-08 08:30:00',
                'updated_at' => '2026-01-08 08:30:00',
            ],
            'bl_02' => [
                'vendor_id' => $vendors['stp'],
                'project_id' => $projects['pabrik_2'] ?? null,
                'unit_code' => 'BL-02',
                'brand' => 'CAT',
                'model' => 'D6T',
                'price' => 1725000000,
                'category' => 'Bulldozer',
                'status' => 'breakdown',
                'price_per_hour' => 500000,
                'created_at' => '2026-01-08 08:40:00',
                'updated_at' => '2026-04-16 10:15:00',
            ],
            'cr_01' => [
                'vendor_id' => $vendors['stp'],
                'project_id' => $projects['pabrik_2'] ?? null,
                'unit_code' => 'CR-01',
                'brand' => 'Liebherr',
                'model' => 'LTM1050',
                'price' => 2450000000,
                'category' => 'Crane',
                'status' => 'active',
                'price_per_hour' => 650000,
                'created_at' => '2026-01-08 08:50:00',
                'updated_at' => '2026-01-08 08:50:00',
            ],
            'fl_01' => [
                'vendor_id' => $vendors['abn'],
                'project_id' => $projects['stockyard'] ?? null,
                'unit_code' => 'FL-01',
                'brand' => 'Toyota',
                'model' => '8FG25',
                'price' => 425000000,
                'category' => 'Forklift',
                'status' => 'active',
                'price_per_hour' => 180000,
                'created_at' => '2026-01-08 09:00:00',
                'updated_at' => '2026-01-08 09:00:00',
            ],
            'fl_02' => [
                'vendor_id' => $vendors['abn'],
                'project_id' => $projects['stockyard'] ?? null,
                'unit_code' => 'FL-02',
                'brand' => 'Toyota',
                'model' => '8FG30',
                'price' => 475000000,
                'category' => 'Forklift',
                'status' => 'active',
                'price_per_hour' => 200000,
                'created_at' => '2026-01-08 09:05:00',
                'updated_at' => '2026-01-08 09:05:00',
            ],
            'wl_01' => [
                'vendor_id' => $vendors['abn'],
                'project_id' => $projects['stockyard'] ?? null,
                'unit_code' => 'WL-01',
                'brand' => 'Komatsu',
                'model' => 'WA380-6',
                'price' => 1325000000,
                'category' => 'Wheel Loader',
                'status' => 'active',
                'price_per_hour' => 380000,
                'created_at' => '2026-01-08 09:10:00',
                'updated_at' => '2026-01-08 09:10:00',
            ],
            'gd_01' => [
                'vendor_id' => $vendors['abn'],
                'project_id' => $projects['stockyard'] ?? null,
                'unit_code' => 'GD-01',
                'brand' => 'CAT',
                'model' => '120K2',
                'price' => 1380000000,
                'category' => 'Grader',
                'status' => 'active',
                'price_per_hour' => 410000,
                'created_at' => '2026-01-08 09:15:00',
                'updated_at' => '2026-01-08 09:15:00',
            ],
            'kpi_dt_01' => [
                'vendor_id' => $vendors['kpi_internal'],
                'project_id' => null,
                'unit_code' => 'KPI-DT-01',
                'brand' => 'Mitsubishi',
                'model' => 'Canter FE74',
                'price' => 0,
                'category' => 'Dump Truck',
                'status' => 'active',
                'price_per_hour' => 0,
                'created_at' => '2026-01-08 09:20:00',
                'updated_at' => '2026-01-08 09:20:00',
            ],
        ];

        $ids = [];
        foreach ($rows as $key => $row) {
            $ids[$key] = $this->insertAndGetId('heavy_equipments', $row);
        }

        return $ids;
    }

    private function seedOperators(array $vendors): array
    {
        $rows = [
            'sutrisno' => [
                'vendor_id' => $vendors['bms'],
                'name' => 'Sutrisno',
                'sio_number' => 'SIO-BMS-001',
                'sim_number' => 'SIM-B2-001',
                'sio_expiry_date' => '2027-12-31',
                'phone' => '08111111001',
                'sim_expiry_date' => '2027-11-30',
                'is_active' => true,
                'created_at' => '2026-01-09 08:00:00',
                'updated_at' => '2026-01-09 08:00:00',
            ],
            'darmawan' => [
                'vendor_id' => $vendors['bms'],
                'name' => 'Darmawan',
                'sio_number' => 'SIO-BMS-002',
                'sim_number' => 'SIM-B2-002',
                'sio_expiry_date' => '2026-10-31',
                'phone' => '08111111002',
                'sim_expiry_date' => '2026-09-30',
                'is_active' => true,
                'created_at' => '2026-01-09 08:05:00',
                'updated_at' => '2026-01-09 08:05:00',
            ],
            'eko' => [
                'vendor_id' => $vendors['bms'],
                'name' => 'Eko Wahyudi',
                'sio_number' => 'SIO-BMS-003',
                'sim_number' => 'SIM-B2-003',
                'sio_expiry_date' => '2027-06-30',
                'phone' => '08111111003',
                'sim_expiry_date' => '2027-06-30',
                'is_active' => true,
                'created_at' => '2026-01-09 08:10:00',
                'updated_at' => '2026-01-09 08:10:00',
            ],
            'gunawan' => [
                'vendor_id' => $vendors['stp'],
                'name' => 'Gunawan',
                'sio_number' => 'SIO-STP-001',
                'sim_number' => 'SIM-B2-011',
                'sio_expiry_date' => '2027-01-31',
                'phone' => '08122222001',
                'sim_expiry_date' => '2026-12-31',
                'is_active' => true,
                'created_at' => '2026-01-09 08:15:00',
                'updated_at' => '2026-01-09 08:15:00',
            ],
            'hadi' => [
                'vendor_id' => $vendors['stp'],
                'name' => 'Hadi Santoso',
                'sio_number' => 'SIO-STP-002',
                'sim_number' => 'SIM-B2-012',
                'sio_expiry_date' => '2026-08-31',
                'phone' => '08122222002',
                'sim_expiry_date' => '2026-08-31',
                'is_active' => true,
                'created_at' => '2026-01-09 08:20:00',
                'updated_at' => '2026-01-09 08:20:00',
            ],
            'indra' => [
                'vendor_id' => $vendors['stp'],
                'name' => 'Indra Kusuma',
                'sio_number' => 'SIO-STP-003',
                'sim_number' => 'SIM-B2-013',
                'sio_expiry_date' => '2027-04-30',
                'phone' => '08122222003',
                'sim_expiry_date' => '2027-04-30',
                'is_active' => true,
                'created_at' => '2026-01-09 08:25:00',
                'updated_at' => '2026-01-09 08:25:00',
            ],
            'joko' => [
                'vendor_id' => $vendors['abn'],
                'name' => 'Joko Purnomo',
                'sio_number' => 'SIO-ABN-001',
                'sim_number' => 'SIM-B2-021',
                'sio_expiry_date' => '2027-02-28',
                'phone' => '08133333001',
                'sim_expiry_date' => '2027-02-28',
                'is_active' => true,
                'created_at' => '2026-01-09 08:30:00',
                'updated_at' => '2026-01-09 08:30:00',
            ],
            'kurniawan' => [
                'vendor_id' => $vendors['abn'],
                'name' => 'Kurniawan',
                'sio_number' => 'SIO-ABN-002',
                'sim_number' => 'SIM-B2-022',
                'sio_expiry_date' => '2026-12-31',
                'phone' => '08133333002',
                'sim_expiry_date' => '2026-12-31',
                'is_active' => true,
                'created_at' => '2026-01-09 08:35:00',
                'updated_at' => '2026-01-09 08:35:00',
            ],
            'lukman' => [
                'vendor_id' => $vendors['abn'],
                'name' => 'Lukman Hakim',
                'sio_number' => 'SIO-ABN-003',
                'sim_number' => 'SIM-B2-023',
                'sio_expiry_date' => '2027-05-31',
                'phone' => '08133333003',
                'sim_expiry_date' => '2027-05-31',
                'is_active' => true,
                'created_at' => '2026-01-09 08:40:00',
                'updated_at' => '2026-01-09 08:40:00',
            ],
            'rizal' => [
                'vendor_id' => $vendors['kpi_internal'],
                'name' => 'Muhamad Rizal',
                'sio_number' => 'SIO-KPI-001',
                'sim_number' => 'SIM-B2-031',
                'sio_expiry_date' => '2027-06-30',
                'phone' => '08144444001',
                'sim_expiry_date' => '2027-06-30',
                'is_active' => true,
                'created_at' => '2026-01-09 08:45:00',
                'updated_at' => '2026-01-09 08:45:00',
            ],
        ];

        $ids = [];
        foreach ($rows as $key => $row) {
            $ids[$key] = $this->insertAndGetId('operators', $row);
        }

        return $ids;
    }

    private function seedPurchaseOrders(array $vendors): array
    {
        if (!Schema::hasTable('purchase_orders')) {
            return [];
        }

        $rows = [
            'po_bms_001' => [
                'nomor_po' => 'PO-BMS-0426-001',
                'vendor_id' => $vendors['bms'],
                'created_at' => '2026-04-18 18:05:00',
                'updated_at' => '2026-04-18 18:05:00',
            ],
            'po_stp_001' => [
                'nomor_po' => 'PO-STP-0426-001',
                'vendor_id' => $vendors['stp'],
                'created_at' => '2026-04-19 22:35:00',
                'updated_at' => '2026-04-19 22:35:00',
            ],
            'po_stp_002' => [
                'nomor_po' => 'PO-STP-0426-002',
                'vendor_id' => $vendors['stp'],
                'created_at' => '2026-04-23 11:45:00',
                'updated_at' => '2026-04-23 11:45:00',
            ],
            'po_abn_001' => [
                'nomor_po' => 'PO-ABN-0426-001',
                'vendor_id' => $vendors['abn'],
                'created_at' => '2026-04-24 20:40:00',
                'updated_at' => '2026-04-24 20:40:00',
            ],
        ];

        $ids = [];
        foreach ($rows as $key => $row) {
            $ids[$key] = $this->insertAndGetId('purchase_orders', $row);
        }

        return $ids;
    }

    private function seedP2HChecks(array $equipments, array $users): void
    {
        if (!Schema::hasTable('p2h_checks')) {
            return;
        }

        $rows = [
            [
                'heavy_equipment_id' => $equipments['ex_01'],
                'checked_by' => $users['foreman_agus'],
                'check_date' => '2026-04-18',
                'condition_engine' => 'good',
                'condition_brake' => 'good',
                'condition_tire' => 'good',
                'notes' => 'Unit siap operasi.',
                'latitude' => '-6.016000',
                'longitude' => '106.053500',
                'status' => 'approved',
                'created_at' => '2026-04-18 07:00:00',
                'updated_at' => '2026-04-18 07:00:00',
            ],
            [
                'heavy_equipment_id' => $equipments['dt_01'],
                'checked_by' => $users['foreman_agus'],
                'check_date' => '2026-04-18',
                'condition_engine' => 'good',
                'condition_brake' => 'good',
                'condition_tire' => 'good',
                'notes' => 'Ban belakang sedikit aus namun masih layak.',
                'latitude' => '-6.016100',
                'longitude' => '106.053520',
                'status' => 'approved',
                'created_at' => '2026-04-18 07:05:00',
                'updated_at' => '2026-04-18 07:05:00',
            ],
            [
                'heavy_equipment_id' => $equipments['bl_02'],
                'checked_by' => $users['foreman_budi'],
                'check_date' => '2026-04-22',
                'condition_engine' => 'bad',
                'condition_brake' => 'good',
                'condition_tire' => 'good',
                'notes' => 'Mesin sulit starter, masuk antrian perbaikan.',
                'latitude' => '-6.018300',
                'longitude' => '106.054100',
                'status' => 'rejected',
                'created_at' => '2026-04-22 06:40:00',
                'updated_at' => '2026-04-22 06:40:00',
            ],
            [
                'heavy_equipment_id' => $equipments['fl_02'],
                'checked_by' => $users['foreman_cahyo'],
                'check_date' => '2026-04-24',
                'condition_engine' => 'good',
                'condition_brake' => 'good',
                'condition_tire' => 'good',
                'notes' => 'Forklift layak operasi shift malam.',
                'latitude' => '-6.013900',
                'longitude' => '106.049860',
                'status' => 'approved',
                'created_at' => '2026-04-24 17:10:00',
                'updated_at' => '2026-04-24 17:10:00',
            ],
        ];

        foreach ($rows as $row) {
            $this->insert('p2h_checks', $row);
        }
    }

    private function seedStorings(array $equipments, array $users): void
    {
        if (!Schema::hasTable('storings')) {
            return;
        }

        $rows = [
            [
                'storing_no' => 'BRK-240416-A1',
                'heavy_equipment_id' => $equipments['bl_02'],
                'reporter_id' => $users['foreman_budi'],
                'breakdown_time' => '2026-04-16 10:15:00',
                'end_time' => '2026-04-16 13:45:00',
                'duration' => 3.5,
                'problem_description' => 'Bulldozer mati mendadak saat pemadatan area.',
                'photo_proof' => null,
                'category' => 'breakdown',
                'completion_time' => null,
                'mechanic_action' => 'Menunggu penggantian fuel pump.',
                'sparepart_used' => null,
                'status' => 'open',
                'created_at' => '2026-04-16 10:20:00',
                'updated_at' => '2026-04-16 10:20:00',
            ],
            [
                'storing_no' => 'BRK-240418-B1',
                'heavy_equipment_id' => $equipments['dt_02'],
                'reporter_id' => $users['foreman_agus'],
                'breakdown_time' => '2026-04-18 11:00:00',
                'end_time' => '2026-04-18 12:30:00',
                'duration' => 1.5,
                'problem_description' => 'Dump truck stop operasi karena ban bocor.',
                'photo_proof' => null,
                'category' => 'light',
                'completion_time' => '2026-04-18 13:00:00',
                'mechanic_action' => 'Penggantian ban belakang kanan.',
                'sparepart_used' => 'Ban 10.00 R20',
                'status' => 'completed',
                'created_at' => '2026-04-18 11:05:00',
                'updated_at' => '2026-04-18 13:00:00',
            ],
            [
                'storing_no' => 'BRK-240424-C1',
                'heavy_equipment_id' => $equipments['fl_01'],
                'reporter_id' => $users['foreman_cahyo'],
                'breakdown_time' => '2026-04-24 14:00:00',
                'end_time' => '2026-04-24 15:00:00',
                'duration' => 1,
                'problem_description' => 'Forklift standby karena hujan deras di stockyard.',
                'photo_proof' => null,
                'category' => 'hujan',
                'completion_time' => '2026-04-24 15:05:00',
                'mechanic_action' => 'Tidak ada tindakan mekanik, operasi dilanjutkan setelah cuaca aman.',
                'sparepart_used' => null,
                'status' => 'completed',
                'created_at' => '2026-04-24 14:05:00',
                'updated_at' => '2026-04-24 15:05:00',
            ],
        ];

        foreach ($rows as $row) {
            $this->insert('storings', $row);
        }
    }

    private function seedTimesheet(array $header, array $details, array $logs): int
    {
        $totalHours = collect($details)->sum(fn ($detail) => (float) ($detail['total_hours'] ?? 0));
        $estimatedCost = collect($details)->sum(fn ($detail) => (float) ($detail['total_harga'] ?? 0));

        $header['total_hours'] = round($totalHours, 2);
        $header['estimated_cost'] = (int) round($estimatedCost);

        $timesheetId = $this->insertAndGetId('timesheets', $header);

        foreach ($details as $detail) {
            $detail['timesheet_id'] = $timesheetId;
            $this->insert('timesheet_details', $detail);
        }

        foreach ($logs as $log) {
            $log['timesheet_id'] = $timesheetId;
            $this->insert('timesheet_logs', $log);
        }

        return $timesheetId;
    }

    private function seedRecapDocuments(array $rows): void
    {
        if (!Schema::hasTable('recap_documents')) {
            return;
        }

        foreach ($rows as $row) {
            $this->insert('recap_documents', $row);
        }
    }

    private function insertAndGetId(string $table, array $data): int
    {
        return (int) DB::table($table)->insertGetId($this->filterColumns($table, $data));
    }

    private function insert(string $table, array $data): void
    {
        DB::table($table)->insert($this->filterColumns($table, $data));
    }

    private function filterColumns(string $table, array $data): array
    {
        if (!isset($this->columnCache[$table])) {
            $this->columnCache[$table] = Schema::getColumnListing($table);
        }

        return array_intersect_key($data, array_flip($this->columnCache[$table]));
    }
}
