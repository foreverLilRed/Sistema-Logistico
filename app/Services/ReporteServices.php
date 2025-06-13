<?php

namespace App\Services;

use App\Exceptions\ReporteVacioException;
use Carbon\Carbon;
use DB;
use Exception;
use Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Facades\Response;

class ReporteServices
{
    private MovimientoService $movimientoService;
    public function __construct(MovimientoService $movimientoService)
    {
        $this->movimientoService = $movimientoService;
    }
    public function reporteSalidas($inicio, $fin)
    {
        try {
            $inicio = Carbon::parse($inicio)->startOfDay();
            $fin = Carbon::parse($fin)->endOfDay();

            $reportes = $this->movimientoService
                ->getConsumosQuery()
                ->whereBetween('fecha', [$inicio, $fin])
                ->orderBy('fecha', 'desc')
                ->get();

            if ($reportes->isEmpty()) {
                throw new ReporteVacioException("No hay datos para exportar.");
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'Fecha de Inicio:');
            $sheet->setCellValue('B1', $inicio->format('d-m-Y'));
            $sheet->setCellValue('A2', 'Fecha de Fin:');
            $sheet->setCellValue('B2', $fin->format('d-m-Y'));

            $headers = ['Fecha', 'Área Solicitante', 'Encargado', 'Cantidad', 'Cod. Stock', 'Producto','Medida','Almacén'];
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '4', $header);
                $col++;
            }

            $headerStyle = [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFD9D9D9']
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN]
                ]
            ];
            $sheet->getStyle('A4:H4')->applyFromArray($headerStyle);

            $row = 5;
            foreach ($reportes as $movimiento) {
                $sheet->setCellValue("A{$row}", $movimiento->fecha ? Carbon::parse($movimiento->fecha)->format('Y-m-d') : 'N/A');
                $sheet->setCellValue("B{$row}", $movimiento->solicitante->area ?? 'N/A');
                $sheet->setCellValue("C{$row}", $movimiento->solicitante->encargado ?? 'N/A');
                $sheet->setCellValue("D{$row}", $movimiento->monto);
                $sheet->setCellValue("E{$row}", $movimiento->stock->id);
                $sheet->setCellValue("F{$row}", $movimiento->stock->item->nombre ?? 'N/A');
                $sheet->setCellValue("G{$row}", $movimiento->stock->unidad->nombre ?? 'N/A');
                $sheet->setCellValue("H{$row}", $movimiento->stock->almacen->nombre ?? 'N/A');
                $row++;
            }

            foreach (range('A', 'F') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Guardar en memoria
            $fileName = 'reporte_salidas_' . $inicio->format('Ymd') . '_' . $fin->format('Ymd') . '.xlsx';
            $tempFile = tempnam(sys_get_temp_dir(), $fileName);
            $writer = new Xlsx($spreadsheet);
            $writer->save($tempFile);

            return response()->download($tempFile, $fileName)->deleteFileAfterSend();
        } catch (Exception $e) {
            Log::error('Error en reporte de salidas', [
                'mensaje' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;

        }
    }


}