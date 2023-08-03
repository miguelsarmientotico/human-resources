<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

use Inertia\Inertia;
use Carbon\Carbon;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RrhhRelacionadosExport;
use App\Exports\RrhhPersonasVarones;
use App\Exports\RrhhPersonasMujeres;
use App\Exports\RrhhCargoLaboralExport;
use App\Exports\RrhhPersonaSoltero;
use App\Exports\RrhhPersonaFamiliarContador;
use App\Exports\RrhhPersonaCasados;
use App\Exports\RrhhGrupoSanguineoB;
use App\Exports\RrrhhGradosBachiller;
use App\Exports\RrhhDependenciaGeneral;
use App\Exports\RrhhGerencialGrupoSanguineo;
use App\Exports\RrhhGeneralPersona;
use App\Exports\RrhhGeneralGrados;
use App\Exports\RrhhPersonaContador;
use App\Models\Grado;
use App\Models\Institucion;
use App\Models\TipoInstitucion;
use App\Models\Idioma;
use App\Models\Dependencia;
use App\Models\Ubicacion;
use App\Models\TipoTrabajador;
use App\Models\CondicionTrabajador;
use App\Models\CategoriaTrabajador;
use App\Models\TemporalPersona;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;
use App\Models\DataInfo;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\PatrimonioConceptoInformacionRol;
use App\Models\TempDocumento;
use App\Models\InformacionRol;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ReporteControllerGeneralv extends Controller
{
  

    public function index()
    {
        return Inertia::render('Escalafon/Reportes/ListaReportesv');
       
    }

}
