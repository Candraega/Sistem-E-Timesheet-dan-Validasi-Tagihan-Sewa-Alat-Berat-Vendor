<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Models\RecapDocument;
use Illuminate\Http\Request;

class VerifyController extends Controller
{
    public function show($qr_token)
    {
        // 1. Cari timesheet pakai token acak (bukan ID atau Nomor Dokumen)
        $timesheet = Timesheet::where('qr_token', $qr_token)->firstOrFail();

        // 2. Cek siapa yang di-scan (foreman, spv, atau manager)
        $signRole = request('sign');

        $signerName = 'N/A';
        $signerRole = 'N/A';
        $signStatus = 'PENDING';
        $docStatus = 'ON PROGRESS';

        // 3. Logika Penentuan Status
        switch ($signRole) {
            case 'foreman':
                $signerName = $timesheet->foreman->name ?? 'Foreman N/A';
                $signerRole = 'Foreman / Creator';
                $signStatus = 'VALID';
                $docStatus = ($timesheet->status == 'approved') ? 'FINAL (APPROVED)' : 'ON PROGRESS';
                break;

            case 'spv':
                $signerName = $timesheet->spv->name ?? 'SPV N/A';
                $signerRole = 'Supervisor / Verifier';
                if (in_array($timesheet->status, ['pending_manager', 'approved'])) {
                    $signStatus = 'VALID';
                }
                $docStatus = ($timesheet->status == 'approved') ? 'FINAL (APPROVED)' : 'ON PROGRESS';
                break;

            case 'manager':
                $signerName = $timesheet->manager->name ?? 'Manager N/A';
                $signerRole = 'Manager / Approver';
                if ($timesheet->status == 'approved') {
                    $signStatus = 'VALID';
                }
                $docStatus = ($timesheet->status == 'approved') ? 'FINAL (APPROVED)' : 'ON PROGRESS';
                break;

            default:
                abort(404, 'Penandatangan tidak valid.');
        }

        return view('verify.signer_document', compact('signerName', 'signerRole', 'signStatus', 'docStatus', 'timesheet'));
    }

    public function validateRecap(string $token)
    {
        $recapDocument = RecapDocument::with(['purchaseOrder', 'vendor', 'generator'])
            ->where('qr_token', $token)
            ->first();

        $isValid = !is_null($recapDocument);

        return view('verify.recap_validation', compact('recapDocument', 'isValid'));
    }
}
