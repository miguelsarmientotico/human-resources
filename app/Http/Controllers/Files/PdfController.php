<?php

namespace App\Http\Controllers\Files;

use App\Charts\ValidacionesChart;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\Log;

class PdfController extends Controller
{
    public function generatePdf()
    {
        $atendidos = 30;
        $noAtendidos = 15;
        $observados = 10;

        $chart = (new LarapexChart)->pieChart()
            ->setTitle('Estadísticas de Atención')
            ->setLabels(['Atendidos', 'No Atendidos', 'Observados'])
            ->setDataSet([$atendidos, $noAtendidos, $observados]);


        //$pdf = PDF::loadView('pdf.example', $data);
        //$pdf = app('dompdf.wrapper')->loadView('pdf.validaciones-informe', compact('chart'));
        $pdf = app('dompdf.wrapper')->loadView('pdf.validaciones-informe', compact('chart'));
return $pdf->download('ejemplo.pdf'); } }