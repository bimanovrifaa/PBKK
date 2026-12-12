<?php

namespace App\Controllers;

use App\Services\ReportService;

class ReportController extends BaseController
{
    public function index()
    {
        $type        = (string) ($this->request->getGet('type') ?: 'sales');
        $dateFrom    = $this->request->getGet('from') ?: null;
        $dateTo      = $this->request->getGet('to') ?: null;
        $organizerId = session()->get('user_role') === 'organizer' ? (int) session()->get('user_id') : null;

        $report = (new ReportService())->getReportData($type, $organizerId, $dateFrom, $dateTo);

        return view('admin/reports', [
            'title'    => 'Laporan & Ekspor – TIKETIN',
            'type'     => $type,
            'dateFrom' => $dateFrom,
            'dateTo'   => $dateTo,
            'report'   => $report,
        ]);
    }

    public function exportPdf()
    {
        $type        = (string) ($this->request->getGet('type') ?: 'sales');
        $dateFrom    = $this->request->getGet('from') ?: null;
        $dateTo      = $this->request->getGet('to') ?: null;
        $organizerId = session()->get('user_role') === 'organizer' ? (int) session()->get('user_id') : null;

        $service = new ReportService();
        $report  = $service->getReportData($type, $organizerId, $dateFrom, $dateTo);
        $binary  = $service->exportPdf($report);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="TIKETIN-Report-' . $type . '-' . date('Ymd') . '.pdf"')
            ->setBody($binary);
    }

    public function exportExcel()
    {
        $type        = (string) ($this->request->getGet('type') ?: 'sales');
        $dateFrom    = $this->request->getGet('from') ?: null;
        $dateTo      = $this->request->getGet('to') ?: null;
        $organizerId = session()->get('user_role') === 'organizer' ? (int) session()->get('user_id') : null;

        $service = new ReportService();
        $report  = $service->getReportData($type, $organizerId, $dateFrom, $dateTo);
        $binary  = $service->exportExcel($report);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="TIKETIN-Report-' . $type . '-' . date('Ymd') . '.xlsx"')
            ->setBody($binary);
    }
}
