<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class StudentExport implements FromArray, WithEvents, ShouldAutoSize
{
    protected $sections;
    protected $sectionRows = [];
    protected $recordRows = [];

    public function __construct(array $sections)
    {
        $this->sections = $sections; //$sections = []: crea un arreglo vacío.
    }

    public function array(): array
    {
        $rows = [];

        $rows[] = ['INTEGRA - PERFIL ESTUDIANTIL'];
        $rows[] = ['Reporte completo de información del estudiante'];
        $rows[] = [];

        foreach ($this->sections as $sectionName => $sectionData) {

            if (empty($sectionData)) {
                continue;
            }

            // Determinar si la sección contiene varios registros
            $firstValue = reset($sectionData);
            $multiple = is_array($firstValue);

            $rows[] = [$sectionName];
            $this->sectionRows[] = count($rows);

            if ($multiple) {

                foreach ($sectionData as $recordName => $recordData) {

                    if (empty($recordData)) {
                        continue;
                    }

                    $rows[] = [$recordName];
                    $this->recordRows[] = count($rows);

                    foreach ($recordData as $field => $value) {

                        if (is_array($value)) {
                            $value = json_encode(
                                $value,
                                JSON_UNESCAPED_UNICODE
                            );
                        }

                        if ($value !== null && $value !== '') {
                            $rows[] = [$field, $value];
                        }
                    }

                    $rows[] = [];
                }

            } else {

                foreach ($sectionData as $field => $value) {

                    if (is_array($value)) {
                        $value = json_encode(
                            $value,
                            JSON_UNESCAPED_UNICODE
                        );
                    }

                    if ($value !== null && $value !== '') {
                        $rows[] = [$field, $value];
                    }
                }
            }

            $rows[] = [];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();
                $lastColumn = $sheet->getHighestColumn();

                // Título principal
                $sheet->mergeCells('A1:' . $lastColumn . '1');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '781D2B'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(38);

                // Subtítulo
                $sheet->mergeCells('A2:' . $lastColumn . '2');

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 11,
                        'color' => ['rgb' => '666666'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                // Encabezados de cada sección
                foreach ($this->sectionRows as $row) {

                    $sheet->mergeCells('A' . $row . ':' . $lastColumn . $row);

                    $sheet->getStyle('A' . $row)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'size' => 13,
                            'color' => ['rgb' => 'FFFFFF'],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '781D2B'],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);

                    $sheet->getRowDimension($row)->setRowHeight(25);
                }

                // Encabezados de registros
                foreach ($this->recordRows as $row) {

                    $sheet->mergeCells('A' . $row . ':' . $lastColumn . $row);

                    $sheet->getStyle('A' . $row)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => '50121C'],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F2E3E6'],
                        ],
                    ]);
                }

                // Estilo general
                $sheet->getStyle('A1:' . $lastColumn . $lastRow)->applyFromArray([
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'bottom' => [
                            'borderStyle' => Border::BORDER_HAIR,
                            'color' => ['rgb' => 'DDDDDD'],
                        ],
                    ],
                ]);

                // Etiquetas de los campos en negrita
                for ($row = 4; $row <= $lastRow; $row++) {

                    if (
                        !in_array($row, $this->sectionRows) &&
                        !in_array($row, $this->recordRows) &&
                        $sheet->getCell('A' . $row)->getValue() !== null
                    ) {
                        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                    }
                }

                // Ancho de columnas
                $sheet->getColumnDimension('A')->setWidth(35);
                $sheet->getColumnDimension('B')->setWidth(65);

                // Ajustar impresión
                $sheet->getPageSetup()->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setFitToPage(true);

                // Congelar encabezado
                $sheet->freezePane('A4');
            },
        ];
    }
}
