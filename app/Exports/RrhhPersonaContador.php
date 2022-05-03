<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RrhhPersonaContador implements WithStyles ,FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    use Exportable;
    protected $valor_maximo ;
    protected $valor_minimo ;
    protected $valor_amplitud ;

    public function __construct($valor_maximo ,$valor_minimo,$valor_amplitud)
    {
        $this->valor_maximo= $valor_maximo;
        $this->valor_minimo = $valor_minimo;
        $this->valor_amplitud = $valor_amplitud;
    }

    public function collection()
    {

        $query2 =collect();
        $inicio=0;
        $fin=0;
        $a=collect();
        $b=collect();
        $c=collect();
        for ($i = $this->valor_minimo; $i < $this->valor_maximo; $i=$i+$this->valor_amplitud){
           
            // \Log::info($i);
            $query=\DB::table('personas')
            ->select("sexo",\DB::raw("count((date(now())-fecha_nacimiento)/365) as numero"))
            ->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), ">=" ,$i)
            ->where(\DB::raw("(date(now())-fecha_nacimiento)/365"), "<=" ,$i+$this->valor_amplitud)
            ->groupBy('sexo')
            ->get();
           

            $inicio =$i;
            $fin =$i+$this->valor_amplitud;
            
            if($query->count()==0){
                 \Log::info('vacio');
                $query2->push(["Femenino"=>0,"0"=>0,"1"=>"[".$inicio.' , '.$fin."]"]);
            }

             if($query->count() == 2){
           
             }
             
            $s= 0;
            $a=collect([]);
            $b=collect([]);
            $c=collect([]);
            foreach ($query as $key => $detalle) {
               
                if($detalle->sexo =='Femenino'){
                    $a=collect(['Femenino'=> $detalle->numero]);
                    
                }
                else if($detalle->sexo =='Masculino' ){
                    $b=collect(['Masculino'=> $detalle->numero]);
                    $c=collect(['Masculino'=> "[".$inicio.' , '.$fin."]"]);
                    $b = $a->concat($b);
                    $c = $b->concat($c);

                    $query2->push($c); 
                }
      
            }

        }
            if ($query2){
                return $query2;
            }
            else{
                return [];
            }

    }

    public function headings(): array
    {
        return [
            ["REPORTE GENERAL "],
            [
                "Femenino",
                "Masculino",
                "Intervalos",
            ]
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
            2    => ['font' => ['bold' => true]],
        ];
    }
}
