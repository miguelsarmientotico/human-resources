<template>
    <admin-layout>
      Reportes generales
      <div class="card">
        <b-form-select
          v-model="modalidad.categoria"
          :options="categoria"
          @change="onChange($event)"
        >
          <!-- This slot appears above the options from 'options' prop -->
          <template #first>
            <b-form-select-option :value="null" disabled
              >-- Selecciona una Categoria --</b-form-select-option
            >
          </template>
        </b-form-select>
        <!-- <b-button squared variant="success" @click="btnpersona('masculino')">Generar correos</b-button> -->
  <br>
      <b-container fluid>
      <!-- User Interface controls -->
      <b-row>
       
      
     
      
    
    
     
    
  
     
        
       sdfsfds
        
        
       
         
  
       
          
          
          
            
           
           
         
       
       
          
      </b-row>

     
    </b-container>
      </div>
    </admin-layout>
  </template>
  
  <script>
  import * as chartConfigs from "@/Components/Graficos/config";
  import AdminLayout from "@/Layouts/AdminLayout";
  import JsonExcel from "vue-json-excel";
  import BarChart from "@/Components/Graficos/BarChart.js";
  import HorizontalBar from "@/Components/Graficos/HorizontalBar.js";
  export default {
    name: "operador.reportesv.generales",
    props: ["grados", "institucion","tipo_instituciones","idiomas","dependencias","ubicacion_dependencia","ubicacion_dependencia",
    "tipo_trabajadores","condicion_trabajadores","categoria_trabajador","persona_titular"],
    components: {
      AdminLayout,
      downloadExcel: JsonExcel,
      BarChart,
      HorizontalBar
    },
    data() {
      return {
        txtbool:true,
        errorClass:false,
        txt_cantidad_personas:'MASCULINAS',
  
        options: [
            { text: 'First radio', value: 'first' },
            { text: 'Second radio', value: 'second' },
            { text: 'Third radio', value: 'third' }
          ],
        listPersonas: [],
        lista_personas:[],
        persona:"",
        items: [],
            fields0: [
  
          ],
        items2: [],
            fields0: [
  
          ],
        redBarChart: {
          chartData: {
            labels: [],
            datasets: [
              {
                label: "Cantidad",
                data: [],
              },
              
            ],
          },
          options:  {
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: 'rgb(255, 99, 132)'
                    }
                }
            }
          },
          extraOptions: chartConfigs.lineChartOptionsBlue,
        },
        redBarChartIndef: {
          chartData: {
            labels: [],
            datasets: [
              {
                label: "Cantidad",
                data: [],
              },
              
            ],
          },
          options:  {
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: 'rgb(255, 99, 132)'
                    }
                }
            }
          },
          extraOptions: chartConfigs.lineChartOptionsBlue,
        },
        redBarChartfamiliar: {
          chartData: {
            labels: [],
            datasets: [
              {
                label: "Cantidad",
                data: [],
              },
              
            ],
          },
          options:  {
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: 'rgb(255, 99, 132)'
                    }
                }
            }
          },
          extraOptions: chartConfigs.lineChartOptionsBlue,
        },
          fields: [
            { key: 'idgenerado', label: 'N°'},
            { key: 'nombres', label: 'Nombre', sortable: true, sortDirection: 'desc' },
            { key: 'apellido_paterno', label: 'Apellido Paterno', sortable: true, sortDirection: 'desc' },
            { key: 'apellido_materno', label: 'Apellido Materno', sortable: true, sortDirection: 'desc' },
            { key: 'nacionalidad', label: 'Nacionalidad', sortable: true, sortDirection: 'desc' },
            { key: 'sexo', label: 'Sexo', sortable: true, sortDirection: 'desc' },
            { key: 'fecha_nacimiento', label: 'Fecha Nacimiento', sortable: true, sortDirection: 'desc' },
            { key: 'edad', label: 'Edad', sortable: true, sortDirection: 'desc' },
            { key: 'correo_institucional', label: 'Correo Institucional', sortable: true, sortDirection: 'desc' },
            { key: 'estado_civil', label: 'Estado Civil', sortable: true, sortDirection: 'desc' },
            { key: 'grupo_sanguineo', label: 'Grupo Sanguineo', sortable: true, sortDirection: 'desc' },
            { key: 'actions', label: 'Actions' },
          ],
          fieldsGrados: [
            { key: 'idgenerado', label: 'N°'},
            { key: 'nombres_apellido', label: 'Nombres', sortable: true, sortDirection: 'desc' },
            { key: 'grado', label: 'grado', sortable: true, sortDirection: 'desc' },
            { key: 'institucion', label: 'institución', sortable: true, sortDirection: 'desc' },
            { key: 'tipo_institucion', label: 'tipo institución', sortable: true, sortDirection: 'desc' },
            { key: 'actions', label: 'Actions' }
          ],
            fieldsIdiomas: [
            { key: 'idgenerado', label: 'N°'},
            { key: 'nombres_apellido', label: 'nombres', sortable: true, sortDirection: 'desc' },         
            { key: 'idioma', label: 'grado', sortable: true, sortDirection: 'desc' },
            { key: 'nivel_conversacion', label: 'nivel conversacion', sortable: true, sortDirection: 'desc' },
            { key: 'nivel_escritura', label: 'nivel escritura', sortable: true, sortDirection: 'desc' },
            { key: 'idioma_principal', label: 'idioma principal', sortable: true, sortDirection: 'desc' },
            { key: 'actions', label: 'Actions' }
          ],
            fieldsVacunas: [
            { key: 'idgenerado', label: 'N°'},
            { key: 'nombres_apellido', label: 'nombres', sortable: true, sortDirection: 'desc' },         
            { key: 'fecha_vacuna', label: 'Fecha de Vacunación', sortable: true, sortDirection: 'desc' },
            { key: 'numero_dosis', label: 'Número de dosis', sortable: true, sortDirection: 'desc' },
            { key: 'lugar_direccion', label: 'Lugar', sortable: true, sortDirection: 'desc' },
            { key: 'descripcion', label: 'Tipo de Vacuna', sortable: true, sortDirection: 'desc' },
            { key: 'fabricante_lote', label: 'Fabricante', sortable: true, sortDirection: 'desc' },
            { key: 'actions', label: 'Actions' }
          ],
  
            fieldsHistorialVacuna: [
            { key: 'idgenerado', label: 'N°'},
            { key: 'nombres_apellido', label: 'nombres', sortable: true, sortDirection: 'desc' },         
            { key: 'descripcion_examen', label: 'decripción', sortable: true, sortDirection: 'desc' },
            { key: 'fecha_examen', label: 'fecha de exámen', sortable: true, sortDirection: 'desc' },
            { key: 'fecha_inicio_descanso', label: 'fecha inicio descanso', sortable: true, sortDirection: 'desc' },
            { key: 'fecha_fin_descanso', label: 'fecha fin descanso', sortable: true, sortDirection: 'desc' },
            { key: 'horas_descanso', label: 'horas descanso', sortable: true, sortDirection: 'desc' },
            { key: 'actions', label: 'Actions' }
          ],
  
           fieldsContadorPersona: [
            { key: '1', label: 'N\/D'},
            { key: 'Femenino', label: 'Femenino'},
            { key: '0', label: 'Masculino'},
          ],
            fieldsContadorDependenciaPersona: [
            { key: 'nombre', label: 'Nombre'},
            { key: 'acronimo', label: 'Acronimo'},
            { key: 'descripcion', label: 'Ubicación'},
            { key: 'sexo', label: 'Sexo'},
            { key: 'numero', label: 'Número'},
            { key: 'actions', label: 'Actions' }
          ],
            fieldsContadorNoResgitradosPersona: [
            { key: 'id', label: 'id'},
            { key: 'correo', label: 'correo'},
            { key: 'dni', label: 'dni'},
          ],
          fieldsCargaFamiliar: [
            { key: 'familiar', label: 'Nombre'},
            { key: 'apellido_paterno', label: 'Apellidos Paterno'},
            { key: 'apellido_materno', label: 'Apellido Materno'},
            { key: 'sexo', label: 'Sexo'},
            { key: 'estado_civil', label: 'Estado Civil'},
          ],
  
  
          fieldsTotal :[],
          totalRows: 1,
          currentPage: 1,
          perPage: 5,
          pageOptions: [5, 10, 15, { value: 100, text: "Show a lot" }],
          sortBy: '',
          sortDesc: false,
          sortDirection: 'asc',
          filter: null,
          filterOn: [],
          infoModal: {
            id: 'info-modal',
            title: '',
            content: ''
          },
        personas_contador_labels:[],
        personas_contador_labels2:[],
        personas_contador_dataset:[],
        personas_contador_dataset2:[],
  
        contador_no_definidos_data1:[],
        contador_no_definidos_data2:[],
        contador_no_definidos_data3:[],
        contador_no_definidos_data4:[],
        labels_no_definido_data:[],
  
        contador_dependencia_labels:[],
        contador_dependencia_masculino_dataset:[],
        contador_dependencia_femenino_dataset:[],
        selected: 'NA',
        sexo: [
          { text: "ND",value: 'NA'  },
          { text: "Masculino",value: 'Masculino'  },
          { text: "Femenino",value: 'Femenino'  },
        ],
        es_principal: [
          { text: "ND",value: 'NA'  },
          { text: "Si",value: true  },
          { text: "No",value: false  },
        ],
        estado_civil:[
          { value: 'NA', text: "ND" },
          { value: 'S', text: "Soltero" },
          { value: 'C', text: "Casado" },
        ],
        grupo_sanguineo:[
          { value: 'NA', text: "ND" },
          { value: 'B', text: "B" },
          { value: 'B%2B', text: "B+" },
          { value: 'O', text: "O" },
          { value: "O%2B", text: "O+" },
          { value: 'AB', text: "AB" },
          { value: 'AB%2B', text: "AB+" },
          { value: 'AB-', text: "AB-" },
          { value: 'A', text: "A" },
  
        ],
        nivelEscritura: [
          { value: 'NA', text: "ND" },
          { value: 'BÁSICO', text: "BÁSICO" },
          { value: 'INTERMEDIO', text: "INTERMEDIO" },
          { value: 'AVANZADO', text: "AVANZADO" },
        ],
    
        categoria: [
          { value: 0, text: "Reporte de Cantidad de Usuarios con campos Pendientes" },
          { value: 1, text: "Reporte Persona" },
          { value: 2, text: "Reporte Grado" },
          { value: 3, text: "Reporte Idiomas" },
          { value: 4, text: "Reporte Vacunas" },
          { value: 5, text: "Reporte Historial Medico" },
          { value: 6, text: "Reporte Contador Persona Edad" },
          { value: 7, text: "Reporte Contador Dependencia Edad" },
          { value: 8, text: "Reporte correos activos no asignados"},
          { value: 9, text: "Reporte Carga Familiar"},
        ],
        escuelas:[
             { value: 'N.A', text: "N.A" },
             { value: 'IG', text: "ING.SISTEMAS" },
             { value: 'F', text: "FISICA" },
             { value: 'M', text: "MATEMATICAS" },
        ],
       signo:[
          { value: 'NA', text: "ND" },
          { value: '=', text: "=" },
          { value: '<', text: "<" },
          { value: '<=', text: "<=" },
          { value: '>', text: ">" },
          { value: '>=', text: ">=" },
       ],
     
        filter2: {
          sexo: "NA",
          estado_civil:"NA",
          grupo_sanguineo:"NA",
          signo:"NA",
          valor:" "
        },
        filterGrados: {
          grado:{value:'NA',text:'ND'},
          institucion:{value:'NA',text:'ND'},
          tipo_instituciones:{value:'NA',text:'ND'},
          fecha_obtencion:"ND"
        },
        filterCargaFamiliar:{
          persona:{value:'NA',text:'ND'},
        },
         selecFamiliar : null,
         filterIdioma: {
          idioma:{value:'NA',text:'ND'},
          nivel_escritura:'NA',
          nivel_conversacion:'NA',
          esprincipal:'NA'
        },
  
        filterVacuna: {
          fecha_vacuna:'NA',
          numero_dosis:'NA',
          tipo_vacuna:'NA',
          fabricante_vacuna:'NA'
        },
        filterHistorialMedico:{
          fecha_examen:'ND',
          fecha_inicio_descanso:'ND',
          fecha_fin_descanso:'NA'
        },
        filterContadorPersona:{
          valor_maximo:100,
          valor_minimo:5,
          valor_amplitud:10
        },
        filterContadorPersonaDependencia:{
          dependencia:{value:'NA',text:'ND'},
          ubicacion:{value:'NA',text:'ND'},
          tipo_trabajador:{value:'NA',text:'ND'},
          condicion_trabajador:{value:'NA',text:'ND'},
          categoria_trabajador:{value:'NA',text:'ND'},
  
        },
  
        personaContent:{
  
        },
        list_numerodosis: [
          { value: 'NA',text:"ND" },
          { value: '1', text: "1" },
          { value: '2', text: "2" },
          { value: '3', text: "3" },
        ],
        list_tipo_vacuna: [
          { value: 'NA', text: "ND" },
          { value: 'COVID-19', text: "COVID-19" },
        ],
         list_fabricante_vacuna: [
          { value: 'NA', text: "ND" },
          { value: 'ASTRAZENECA', text: "ASTRAZENECA" },
          { value: 'PFIZER', text: "PFIZER" },
          { value: 'SINOPHARM', text: "SINOPHARM" },
        ],
        modalidad: {
          categoria: null,
          proceso_id: null,
          id: null,
  
        },
        modalidades: [],
        reportDocname: "",
        columnasSeleccionadas: null,
        reportData: [],
        m: "",
        f1: "",
        cont:0,
      };
  
    },
    computed: {
      nombre_modalidad() {
        return this.modalidades.length > 0
          ? this.modalidades.find((x) => x.value == this.modalidad.id).text
          : "";
      },
      sortOptions() {
          return this.fieldsTotal[this.modalidad.categoria]
            .filter(f => f.sortable)
            .map(f => {
              return { text: f.label, value: f.key }
            })
        }
    },
    mounted() {
  
        this.totalRows = this.items.length
         console.log("categoria :", this.modalidad.proceso_id);
    },
    created() {
      this.fieldsTotal = [this.fields0,this.fields,this.fieldsGrados,this.fieldsIdiomas,this.fieldsVacunas,this.fieldsHistorialVacuna,this.fieldsContadorPersona,this.fieldsContadorDependenciaPersona ,this.fieldsContadorNoResgitradosPersona,this.fieldsCargaFamiliar],
      this.items = [];
      this.grados.unshift({value:'NA',text:'ND'});
      this.institucion.unshift({value:'NA',text:'ND'});
      this.tipo_instituciones.unshift({value:'NA',text:'ND'});
      this.idiomas.unshift({value:'NA',text:'ND'});
      this.dependencias.unshift({value:'NA',text:'ND'});
      this.ubicacion_dependencia.unshift({value:'NA',text:'ND'});
      this.tipo_trabajadores.unshift({value:'NA',text:'ND'});
      this.condicion_trabajadores.unshift({value:'NA',text:'ND'});
      this.categoria_trabajador.unshift({value:'NA',text:'ND'});
      this.grados.unshift({value:'NA',text:'ND'});
      this.persona_titular.unshift({value:'NA',text:'ND'});
      this.filterVacuna.fecha_vacuna = 'NA';
    },
  
    methods: {
       refreshTable() {
        this.$refs.tbl_listPersonas.refresh();
      },
      initredBarChart(personas_contador,personas_contador2) {
        let chartData = {
          datasets: [
            {
              label: "Masculinos",
              data: personas_contador,
              backgroundColor: '#123bd1',
            },
            {
              label: "Femeninos",
              data: personas_contador2,
              backgroundColor: '#0ae338',
            },
          ],
          labels: this.personas_contador_labels,
        };
        this.redBarChart.chartData = chartData;
      },
      
      initredBarChartFamiliar(data1,data2,label_data) {
        let chartData = {
          datasets: [
            {
              label: "Femeninos",
              data: data1,
              backgroundColor: '#0ae338',
            },
            {
              label: "Masculinos",
              data: data2,
              backgroundColor: '#bb2ab2',
             },
          ],
          labels: label_data,
        };
        this.redBarChartfamiliar.chartData = chartData;
      },
      initredBarChartIndef(data1,data2,data3,label_data) {
        let chartData = {
          datasets: [
            {
              label: "ND",
              data: data1,
              backgroundColor: '#123bd1',
            },
            {
              label: "Femeninos",
              data: data2,
              backgroundColor: '#0ae338',
            },
            {
              label: "Masculinos",
              data: data3,
              backgroundColor: '#bb2ab2',
             },
          ],
          labels: label_data,
        };
        this.redBarChartIndef.chartData = chartData;
      },
      btnpersona(sexo2){
        console.log("aaaaa",sexo2);
        if(sexo2=='masculino'){
          this.txt_cantidad_personas = 'MASCULINOS'
          this.initredBarChart(this.personas_contador_dataset); 
        }
        else{
          this.txt_cantidad_personas = 'FEMENINOS'
          this.initredBarChart(this.personas_contador_dataset2);  
        }
      },
      async filterTable() {
      //  this.items=[];
        try {
         
       
  
          switch(this.modalidad.categoria){
             case 0 :  {
              let params =
              "?tipo_sexo=" +
              this.filter2.sexo +
              "&tipo_estado_civil="+
              this.filter2.estado_civil+
              "&tipo_grupo_sanguineo="+
              this.filter2.grupo_sanguineo+
              "&signo="+
              this.filter2.signo+
              "&valor="+
              this.filter2.valor
              const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-nodefinidos-personas${params}`
             )
  
              this.items = response.data;
              this.totalRows = this.items.length
              this.contador_no_definidos_data1=[]
              this.contador_no_definidos_data2=[]
              this.contador_no_definidos_data3=[]
              this.labels_no_definido_data=[]
              this.labels_no_definido_data.push('Dependencia');
              this.labels_no_definido_data.push('Ubicación'); 
              this.labels_no_definido_data.push('Categoria_trabajador');
              this.labels_no_definido_data.push('Información legajos');  
              this.labels_no_definido_data.push('Familiares');
                this.labels_no_definido_data.push('Total de Personas');  
               this.items.forEach(element => {
                  if(element.sexo=='N\/D'){
                    this.contador_no_definidos_data1.push(element.numero);
                  }
                  if(element.sexo=='Femenino'){
                    this.contador_no_definidos_data2.push(element.numero);
                  }
                  if(element.sexo=='Masculino'){
                    this.contador_no_definidos_data3.push(element.numero);
                  }
               })
               this.initredBarChartIndef(this.contador_no_definidos_data1,this.contador_no_definidos_data2,
                             this.contador_no_definidos_data3,this.labels_no_definido_data);
              console.log(this.contador_no_definidos_data1);
              console.log(this.contador_no_definidos_data2);
              console.log(this.contador_no_definidos_data3);
            
              console.log(this.labels_no_definido_data);
               break;
             };
  
            case 1 :  {
              console.log("link "+process.env.MIX_APP_URL+`escalafon/reportes-general/listar-general-persona`);
              let params =
              "?tipo_sexo=" +
              this.filter2.sexo +
              "&tipo_estado_civil="+
              this.filter2.estado_civil+
              "&tipo_grupo_sanguineo="+
              this.filter2.grupo_sanguineo+
              "&signo="+
              this.filter2.signo+
              "&valor="+
              this.filter2.valor
              const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-general-persona${params}`)
               this.items = response.data;
               this.totalRows = this.items.length
               break;
             };
            case 2 : {
              console.log("entre 2");
              let params =
              "?grado=" +
              this.filterGrados.grado.value +
              "&institucion="+
              this.filterGrados.institucion.value+
              "&tipo_institucion="+
              this.filterGrados.tipo_instituciones.value+
              "&fecha_obtencion="+
              this.filterGrados.fecha_obtencion
              const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-grado-persona${params}`)
               this.items = response.data;
               this.totalRows = this.items.length
               break;
            }
              case 3 : {
                let params =
                "?nivel_conversacion=" +
                this.filterIdioma.nivel_conversacion +
                "&nivel_escritura="+
                this.filterIdioma.nivel_escritura+
                "&idioma="+
                this.filterIdioma.idioma.value+
                "&es_principal="+
                this.filterIdioma.es_principal
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-idioma-persona${params}`
              )
                this.items = response.data;
                this.totalRows = this.items.length
                break;
            }
               case 4 : {
                
                let params =
                "?fecha_vacuna=" +
                this.filterVacuna.fecha_vacuna +
                "&numero_dosis="+
                this.filterVacuna.numero_dosis+
                "&tipo_vacuna="+
                this.filterVacuna.tipo_vacuna+
                "&fabricante_vacuna="+
                this.filterVacuna.fabricante_vacuna
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-vacuna-persona${params}`
              )
             
                this.items = response.data;
                this.totalRows = this.items.length
                break;
            }
               case 5 : {
                if(this.filterHistorialMedico.fecha_examen.length == 0) this.filterHistorialMedico.fecha_examen ='NA'
                if(this.filterHistorialMedico.fecha_inicio_descanso == 0) this.filterHistorialMedico.fecha_inicio_descanso= 'NA'
                if(this.filterHistorialMedico.fecha_fin_descanso == 0) this.filterHistorialMedico.fecha_fin_descanso= 'NA'
                 console.log("aaaa" ,this.filterHistorialMedico.fecha_examen);
                let params =
                "?fecha_examen=" +
                this.filterHistorialMedico.fecha_examen +
                "&fecha_inicio_descanso="+
                this.filterHistorialMedico.fecha_inicio_descanso+
                "&fecha_fin_descanso="+
                this.filterHistorialMedico.fecha_fin_descanso
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-historial-medico-persona${params}`)
             
                this.items = response.data;
                this.totalRows = this.items.length
                break;
            }
  
                case 6 : {
                //  debugger;
                let params =
                "?valor_maximo=" +
                this.filterContadorPersona.valor_maximo+
                "&valor_minimo="+
                this.filterContadorPersona.valor_minimo+
                "&valor_amplitud="+
                this.filterContadorPersona.valor_amplitud
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-contador-persona${params}`)
             
                this.items = response.data;
                console.log(this.items);
                this.personas_contador_labels=[];
                this.personas_contador_dataset=[];
                this.items.forEach(element => {
                  this.personas_contador_labels.push(element[1]);
                  this.personas_contador_dataset.push(element[0]);
                  this.personas_contador_dataset2.push(element['Femenino']);
                });
                this.initredBarChart(this.personas_contador_dataset);
                 console.log(this.personas_contador_dataset2);
        
                this.totalRows = this.items.length
                break;
            }
  
              case 7 : {
                let params =
                "?signo="+
                this.filter2.signo+
                "&valor="+
                this.filter2.valor+
                "&tipo_dependencia="+
                this.filterContadorPersonaDependencia.dependencia.value+
                "&tipo_dependencia_ubicacion="+
                this.filterContadorPersonaDependencia.ubicacion.value+
                "&tipo_trabajador="+
                this.filterContadorPersonaDependencia.tipo_trabajador.value+
                "&condicion_trabajador="+
                this.filterContadorPersonaDependencia.condicion_trabajador.value+
                "&categoria_trabajador="+
                this.filterContadorPersonaDependencia.categoria_trabajador.value
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-contador-dependencia-persona${params}`
              )
              
                this.items = response.data;
                this.personas_contador_dataset=[];
                this.personas_contador_dataset2=[];
                this.personas_contador_labels=[];
                this.items.forEach(element => {
                     
                      if(element.sexo =='Masculino'){
                        this.$m=element.nombre;
                        this.personas_contador_dataset.push(element.numero);
                      }else if(element.sexo =='Femenino'){
                        this.$f1=element.nombre;
                        this.personas_contador_dataset2.push(element.numero);
                      } 
                      if(this.$m ==this.$f1){
                        this.personas_contador_labels.push(element.nombre);
                      }
                });
               this.initredBarChart(this.personas_contador_dataset ,this.personas_contador_dataset2);
                console.log(this.items);
                this.totalRows = this.items.length
                break;
            }
             case 8 : {
                let params =
                "?signo="+
                this.filter2.signo+
                "&valor="+
                this.filter2.valor+
                "&tipo_dependencia="+
                this.filterContadorPersonaDependencia.dependencia.value+
                "&tipo_dependencia_ubicacion="+
                this.filterContadorPersonaDependencia.ubicacion.value+
                "&tipo_trabajador="+
                this.filterContadorPersonaDependencia.tipo_trabajador.value+
                "&condicion_trabajador="+
                this.filterContadorPersonaDependencia.condicion_trabajador.value+
                "&categoria_trabajador="+
                this.filterContadorPersonaDependencia.categoria_trabajador.value
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-noregistrados-personas${params}`
              )
              
                this.items = response.data;  
                this.totalRows = this.items.length
                break;
            }
            case 9 : {
                console.log("Soy 9");
                let params =
                "?tipo_sexo=" +
                this.filter2.sexo +
                "&tipo_estado_civil="+
                this.filter2.estado_civil+
                "&persona_titular="+
                this.filterCargaFamiliar.persona.value
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-carga-familiar${params}`)
                this.items = response.data;  
                this.totalRows = this.items.length;
                var nro_varon = 0;
                var nro_mujer = 0;
                this.contador_no_definidos_data1=[]
                this.contador_no_definidos_data2=[]
                this.labels_no_definido_data=[]
                this.labels_no_definido_data.push('Femenino');
                this.labels_no_definido_data.push('Masculino'); 
                this.items.forEach(element => {
                  if(element.sexo == "Femenino"){
                    nro_mujer++;
                  }
                  if(element.sexo == "Masculino"){
                     nro_varon++;
                  }
                });
                  this.contador_no_definidos_data1.push(nro_mujer);
                  this.contador_no_definidos_data1.push(nro_varon);
                  //this.contador_no_definidos_data2.push(nro_varon);
                  console.log(this.contador_no_definidos_data1);
                  console.log(this.contador_no_definidos_data2);
                 
               
                this.initredBarChartFamiliar(this.contador_no_definidos_data1,this.contador_no_definidos_data2,this.labels_no_definido_data);
                break;
            }
             default:
  
          }
         
        
        } catch (error) {
          console.log(error);
        }
      },
       info(item, index, button) {
          
          this.infoModal.title = `Row index: ${index}`
          this.infoModal.content = JSON.stringify(item, null, 2)
          this.$root.$emit('bv::show::modal', this.infoModal.id, button)
        },
       async info2(item, index, button) {
            console.log(item);
            this.items2.length=0;
            let params =
                "?signo="+
                this.filter2.signo+
                "&valor="+
                this.filter2.valor+
                "&tipo_dependencia="+
                item.nombre+
                "&tipo_dependencia_ubicacion="+
                item.descripcion+
                "&sexo="+
                item.sexo
                const response = await axios.get(process.env.MIX_APP_URL+`escalafon/reportes-general/listar-dependencia-personas${params}`
              )
              this.items2 = response.data;
              this.lista_personas=[];
              this.items2.forEach(element => {
              this.persona={"nombre":element.nombres + " " +element.apellido_paterno + " " + element.apellido_materno,
                            "edad" :element.edad
              }
               
               this.lista_personas.push(this.persona);
              })
  
          this.infoModal.title = `Row index: ${index}`
          this.infoModal.content = this.lista_personas
          this.$root.$emit('bv::show::modal', this.infoModal.id, button)
        },
        resetInfoModal() {
          this.infoModal.title = ''
          this.infoModal.content = ''
        },
        onFiltered(filteredItems) {
          this.totalRows = filteredItems.length
          this.currentPage = 1
        },
      selectCategoria(){
        console.log("categoria :", modalidad.proceso_id);
      },
      getFields() {
        var myfields = {};
        if (this.columnasSeleccionadas) {
          this.columns.forEach((col, i) => {
            if (this.columnasSeleccionadas.includes(i)) {
              myfields[String(col.header)] = String(col.key);
            }
          });
        }
  
        return myfields;
      },
      getName() {
        return (
          this.reportDocname /*+ "_" + format(new Date(), "yyyy/mm/dd_HH:mm")*/ + ".xls"
        );
      },
      getReporteCCRelacionados(){
        window.open(route("escalafon.ccrelacionados"), "_blank");
      },
      getReporteCCoordinador(){
        window.open(route("escalafon.ccoordinadores"), "_blank");
      },
      getReporteVarones(){
        window.open(route("escalafon.ccreporteVarones"), "_blank");
      },
       getReporteCargoLaboral(){
        window.open(route("escalafon.ccreporteCargoLaboral"), "_blank");
      },
      getReporteMujeres(){
        window.open(route("escalafon.ccreporteMujeres"), "_blank");
      },
      getReporteSolteros(){
        window.open(route("escalafon.ccreporteSolteros"), "_blank");
      },
       getReporteCasados(){
        window.open(route("escalafon.ccreporteCasados"), "_blank");
      },
       getReporteGrupoSanguineoB(){
        window.open(route("escalafon.ccreporteGrupoSanguineoB"), "_blank");
      },
       getReporteGradoBachiller(){
        window.open(route("escalafon.ccreporteGradosBachiller"), "_blank");
      },
  
      getReporteDependenciaGeneral(){
        window.open(route("escalafon.ccreporteDependenciaGeneral"), "_blank");
      },
  
      getReporteGerencialGrupoSanguineo(){
        window.open(route("escalafon.ccreporteGerencialGrupoSanguineo"), "_blank");
      },
      exportReporte(){
  
        switch(this.modalidad.categoria){
          case 1 :{
          let params =
            "?tipo_sexo=" +
            this.filter2.sexo +
            "&tipo_estado_civil="+
            this.filter2.estado_civil+
            "&tipo_grupo_sanguineo="+
            this.filter2.grupo_sanguineo
            window.open(process.env.MIX_APP_URL+`escalafon/reportes-general/generalPersona/export${params}`, "_blank");
            break;
          }
          case 2 :{
              let params =
              "?grado=" +
              this.filterGrados.grado.value +
              "&institucion="+
              this.filterGrados.institucion.value+
              "&tipo_institucion="+
              this.filterGrados.tipo_instituciones.value
              window.open(process.env.MIX_APP_URL+`escalafon/reportes-general/generalGrados/export${params}`, "_blank");
              break;
          }
          case 6 :{
               let params =
                "?valor_maximo=" +
                this.filterContadorPersona.valor_maximo+
                "&valor_minimo="+
                this.filterContadorPersona.valor_minimo+
                "&valor_amplitud="+
                this.filterContadorPersona.valor_amplitud
              window.open(process.env.MIX_APP_URL+`escalafon/reportes-general/general-contador-personas/export${params}`, "_blank");
              break;
          }
          case 9 :{
            let params =
                "?tipo_sexo=" +
                this.filter2.sexo +
                "&tipo_estado_civil="+
                this.filter2.estado_civil+
                "&persona_titular="+
                this.filterCargaFamiliar.persona.value
              window.open(process.env.MIX_APP_URL+`escalafon/reportes-general/general-familiar-personas/export${params}`, "_blank");
              break;
          }
           default:
        
        }
      },
      exportExcel() {
        if (this.reportData.length > 0) {
          this.$refs.generator.generate();
        } else {
          alert("No existen filas para generar el excel");
        }
      },
      matricularExtraordinarioCeprunsa(){
        axios
          .post("operador/reportes/matricula-extraordinario")
          .then(() => {
            this.show_mensaje_good("Matricula ejecutada!");
          })
          .catch((error) => {
            console.log(error);
          });
      },
      onChange:function(event){
          this.totalRows = 0;
          this.items = [];
          this.personas_contador_dataset.length=0;
          this.personas_contador_dataset2.length=0;
          this.personas_contador_labels.legend=0;
      },
    
      onChangeSigno:function(event){
          if(event=='NA'){
              this.filter2.valor=" ";
              this.txtbool = true;
          }else{
              this.txtbool = false;
          }
        
       
      },
      show_mensaje_good(mensaje) {
        const h = this.$createElement;
        const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
        const vNodesTitle = h(
          "div",
          { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
          [h("strong", { class: "mr-2" }, "Mensaje!")]
        );
        this.$bvToast.toast([vNodesMsg], {
          title: [vNodesTitle],
          solid: true,
          variant: "success",
        });
      },
    },
  };
  </script> 
  