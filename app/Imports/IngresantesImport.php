<?php

namespace App\Imports;

use App\Models\Ingresante;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithStartRow;

class IngresantesImport implements ToModel, WithBatchInserts/*, WithUpserts*/, WithValidation, WithStartRow
{
    public $proceso_fase_id = null;
    private $rows = 0;

    public function __construct($proceso_fase_id)
    {
        //parent::__construct();
        $this->proceso_fase_id = $proceso_fase_id;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $ndoc = $row[0];
        if(strlen($row[0]) == 9){
            $ndoc = substr($row[0], 1, 8);
        }

        ++$this->rows;
        return new Ingresante([
            'ndoc' => $ndoc,
            'nro_expediente' => $row[1],
            'nombres' => $row[2],
            'correo' => $row[3],
            'puntaje' => $row[4],
            'cui' => $row[5],
        ]);
    }
    
    public function batchSize(): int
    {
        return 1000;
    }

    /*public function uniqueBy()
    {
        return 'ndoc';
    }*/
    public function rules(): array
    {
        return [
            '0' => 'required|min:8',
            '1' => 'required|size:6',
            '2' => 'required|min:5|max:250',
            '3' => 'nullable|email:rfc,dns',
            '4' => 'nullable|numeric',
            '5' => 'nullable|size:8'
        ];
    }

    public function startRow(): int
    {
        return 2;
    }

    public function getRowCount(): int
    {
        return $this->rows;
    }
}
