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
     
      <b-col lg="6" class="my-1" v-if="modalidad.categoria == 1">
        <b-form-group
              label="Estado Civil"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filter2.estado_civil"
                :options="estado_civil"
                size="sm"
              ></b-form-select>
            </b-form-group>
      </b-col>
      <b-col lg="6" class="my-1" v-if="modalidad.categoria == 1">
        <b-form-group
              label="Grupo Sanguineo"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filter2.grupo_sanguineo"
                :options="grupo_sanguineo"
                size="sm"
              ></b-form-select>
            </b-form-group>
      </b-col>
  
      <b-col sm="5" md="6" class="my-1" v-if="modalidad.categoria == 1">
            <b-form-group   v-model="sortDirection"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm" 
              class="mb-0"
              label="Sexo"
              v-slot="{ ariaDescribedby }">
              <b-form-radio-group
                v-model="filter2.sexo"
                :options="sexo"
                :aria-describedby="ariaDescribedby"
                name="plain-inline"
                plain
              ></b-form-radio-group>
            </b-form-group>
      
        </b-col>
        <b-col sm="5" md="6" class="my-1" v-if="modalidad.categoria == 1 || modalidad.categoria == 7">
          <b-row>
           <b-col sm="5" md="6" class="my-1">
             <b-form-group
              label="signo"
              label-for="initial-sort-select"
              label-cols-sm="6"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filter2.signo"
                :options="signo"
                size="sm"
                label-cols-sm="2"
                @change="onChangeSigno($event)"
              ></b-form-select>
            </b-form-group>
            </b-col>
            <b-col sm="5" md="6" class="my-1">
                 <b-form-group   label="Edad"
                  label-for="initial-sort-select"
                  label-cols-sm="2"
                  label-align-sm="right"
                  label-size="sm"
                  class="mb-0">
                  <b-form-input :disabled="txtbool" v-model="filter2.valor" id="input-sm" size="sm"></b-form-input>
                </b-form-group>
            </b-col>
          </b-row>
        </b-col>
  
        <b-col lg="6" class="my-1" v-if="modalidad.categoria == 2">

              <b-form-group  
              label="Grado"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterGrados.grado"
                    :options="grados"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por Grado"
                    trim
                  />
                </b-form-group>
         
      </b-col>
        <b-col lg="6" class="my-1" v-if="modalidad.categoria == 2">

            <b-form-group  
              label="Institución"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterGrados.institucion"
                    :options="institucion"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por escuela"

                    trim
                  />
              </b-form-group>
      </b-col>
      <b-col lg="6" class="my-1" v-if="modalidad.categoria == 2">

          <b-form-group  
              label="Tipo Institución"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterGrados.tipo_instituciones"
                    :options="tipo_instituciones"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por tipo de institución"
      
                    trim
                  />
              </b-form-group>
      </b-col>
         <b-col lg="6" class="my-1" v-if="modalidad.categoria == 3">

          <b-form-group  
              label="Idioma"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterIdioma.idioma"
                    :options="idiomas"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por tipo de institución"
      
                    trim
                  />
              </b-form-group>
      </b-col>
        <b-col lg="6" class="my-1" v-if="modalidad.categoria == 3">

          <b-form-group
              label="Nivel de Conversación"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filterIdioma.nivel_conversacion"
                :options="nivelEscritura"
                size="sm"
              ></b-form-select>
            </b-form-group>
         </b-col>
        <b-col lg="6" class="my-1" v-if="modalidad.categoria == 3">

          <b-form-group
              label="Nivel de Escritura"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filterIdioma.nivel_escritura"
                :options="nivelEscritura"
                size="sm"
              ></b-form-select>
            </b-form-group>
         </b-col>
         <b-col sm="5" md="6" class="my-1" v-if="modalidad.categoria == 3">
            <b-form-group   v-model="sortDirection"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm" 
              class="mb-0"
              label="¿Buscar idioma principal?"
              v-slot="{ ariaDescribedby }">
              <b-form-radio-group
                v-model="filter2.es_principal"
                :options="es_principal"
                :aria-describedby="ariaDescribedby"
                name="plain-inline"
                plain
              ></b-form-radio-group>
          </b-form-group>
        </b-col>
        <b-col lg="6" class="my-1" v-if="modalidad.categoria == 4">

          <b-form-group
              label="Número de dosis"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filterVacuna.numero_dosis"
                :options="list_numerodosis"
                size="sm"
              ></b-form-select>
            </b-form-group>
         </b-col>
           <b-col lg="6" class="my-1" v-if="modalidad.categoria == 4">

          <b-form-group
              label="Tipo de Vacuna"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filterVacuna.tipo_vacuna"
                :options="list_tipo_vacuna"
                size="sm"
              ></b-form-select>
            </b-form-group>
         </b-col>
        <b-col lg="6" class="my-1" v-if="modalidad.categoria == 4">

          <b-form-group
              label="Fabricante"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"
            >
              <b-form-select
                id="initial-sort-select"
                v-model="filterVacuna.fabricante_vacuna"
                :options="list_fabricante_vacuna"
                size="sm"
              ></b-form-select>
            </b-form-group>
         </b-col>

           <b-col lg="6" class="my-1" v-if="modalidad.categoria == 5">
              <template>
                <div>
                  <label for="datepicker-buttons">Fecha de Examen</label>
                  <b-form-datepicker
                    id="datepicker-buttons0"
                    today-button
                    reset-button
                    close-button
                    v-model="filterHistorialMedico.fecha_examen"
                    locale="es"
                  ></b-form-datepicker>
                </div>
              </template>
          </b-col>
             <b-col lg="6" class="my-1" v-if="modalidad.categoria == 5">
              <template>
                <div>
                  <label for="datepicker-buttons">Fecha Inicio Descanso </label>
                  <b-form-datepicker
                    id="datepicker-buttons1"
                    today-button
                    reset-button
                    close-button
                    v-model="filterHistorialMedico.fecha_inicio_descanso"
                    locale="es"
                  ></b-form-datepicker>
                </div>
              </template>
          </b-col>
             <b-col lg="6" class="my-1" v-if="modalidad.categoria == 5">
              <template>
                <div>
                  <label for="datepicker-buttons2">Fecha Fin Descanso</label>
                  <b-form-datepicker
                    id="datepicker-buttons"
                    today-button
                    reset-button
                    close-button
                    v-model="filterHistorialMedico.fecha_fin_descanso"
                    locale="es"
                  ></b-form-datepicker>
                </div>
              </template>
          </b-col>
          <b-col lg="6" class="my-1" v-if="modalidad.categoria == 6">
            <b-col sm="5" md="6" class="my-1">
                 <b-form-group   label="Edad máxima"
                  label-for="initial-sort-select"
                  label-cols-sm="2"
                  label-align-sm="right"
                  label-size="sm"
                  class="mb-0">
                  <b-form-input  v-model="filterContadorPersona.valor_maximo" id="input-sm" size="sm"></b-form-input>
                </b-form-group>
            </b-col>
          </b-col>
            <b-col lg="6" class="my-1" v-if="modalidad.categoria == 6">
            <b-col sm="5" md="6" class="my-1">
                 <b-form-group   label="Edad Mínima"
                  label-for="initial-sort-select"
                  label-cols-sm="2"
                  label-align-sm="right"
                  label-size="sm"
                  class="mb-0">
                  <b-form-input v-model="filterContadorPersona.valor_minimo" id="input-sm" size="sm"></b-form-input>
                </b-form-group>
            </b-col>
          </b-col>
            <b-col lg="6" class="my-1" v-if="modalidad.categoria == 6">
            <b-col sm="5" md="6" class="my-1">
                 <b-form-group   label="Amplitud"
                  label-for="initial-sort-select"
                  label-cols-sm="2"
                  label-align-sm="right"
                  label-size="sm"
                  class="mb-0">
                  <b-form-input  v-model="filterContadorPersona.valor_amplitud" id="input-sm" size="sm"></b-form-input>
                </b-form-group>
            </b-col>
          </b-col>
            <b-col lg="6" class="my-1" v-if="modalidad.categoria == 7">
             <b-form-group  
              label="Dependencias"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterContadorPersonaDependencia.dependencia"
                    :options="dependencias"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por tipo de institución"
      
                    trim
                  />
              </b-form-group>
            </b-col>
            <b-col lg="6" class="my-1" v-if="modalidad.categoria == 7">
             <b-form-group  
              label="Ubicación"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterContadorPersonaDependencia.ubicacion"
                    :options="ubicacion_dependencia"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por tipo de institución"
      
                    trim
                  />
              </b-form-group>
            </b-col>
            <b-col lg="6" class="my-1" v-if="modalidad.categoria == 7">
             <b-form-group  
              label="Tipo Trabajador"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterContadorPersonaDependencia.tipo_trabajador"
                    :options="tipo_trabajadores"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por tipo de institución"
      
                    trim
                  />
              </b-form-group>
            </b-col>
            <b-col lg="6" class="my-1" v-if="modalidad.categoria == 7">
             <b-form-group  
              label="Condicion del Trabajador"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterContadorPersonaDependencia.condicion_trabajador"
                    :options="condicion_trabajadores"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por tipo de institución"
      
                    trim
                  />
              </b-form-group>
            </b-col>
                   <b-col lg="6" class="my-1" v-if="modalidad.categoria == 7">
             <b-form-group  
              label="Categoria del Trabajador"
              label-for="initial-sort-select"
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              class="mb-0"     
                >
                  <v-select
                    size="lg"
                    v-model="filterContadorPersonaDependencia.categoria_trabajador"
                    :options="categoria_trabajador"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    placeholder="Búsqueda por tipo de institución"
      
                    trim
                  />
              </b-form-group>
            </b-col>
    </b-row>
    <b-row>
      <b-col lg="6" class="my-1">
        <b-form-group
          label="Filtrar"
          label-for="filter-input"
          label-cols-sm="3"
          label-align-sm="right"
          label-size="sm"
          class="mb-0"
        >
          <b-input-group size="sm">
            <b-form-input
              id="filter-input"
              v-model="filter"
              type="search"
              placeholder="Tipo de Busqueda"
            ></b-form-input>

            <b-input-group-append>
              <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
            </b-input-group-append>
          </b-input-group>
        </b-form-group>
      </b-col>
    
    <b-col sm="5" md="6" class="my-1">
        <b-form-group
          label="Per page"
          label-for="per-page-select"
          label-cols-sm="6"
          label-cols-md="4"
          label-cols-lg="3"
          label-align-sm="right"
          label-size="sm"
          class="mb-0"
        >
          <b-form-select
            id="per-page-select"
            v-model="perPage"
            :options="pageOptions"
            size="sm"
          ></b-form-select>
        </b-form-group>
      </b-col>

      <b-col lg="6" class="my-1">
        <b-form-group
          label="Clasificación inicial"
          label-for="initial-sort-select"
          label-cols-sm="3"
          label-align-sm="right"
          label-size="sm"
          class="mb-0"
        >
          <b-form-select
            id="initial-sort-select"
            v-model="sortDirection"
            :options="['asc', 'desc', 'last']"
            size="sm"
          ></b-form-select>
        </b-form-group>
      </b-col>

  
    </b-row>
  

    <!-- Main table element -->
        <b-card-group deck>
    

     <b-card border-variant="light" header="Reportes Rápidos" class="text-center">
        <b-row>
          <b-col lg="3" class="my-1">
          <b-tr v-if="modalidad.categoria == 1">
            <b-td class="text-left" >Reporte Varones</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteVarones"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          </b-col>
           <b-col lg="3" class="my-1">
            <b-tr v-if="modalidad.categoria == 1">
            <b-td class="text-left">Reporte  Mujeres </b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteMujeres"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          </b-col>
           <b-col lg="3" class="my-1">
           <b-tr v-if="modalidad.categoria == 1">
            <b-td class="text-left">Reporte  Solteras</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteSolteros"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          </b-col>
          <b-col lg="3" class="my-1">
            <b-tr v-if="modalidad.categoria == 1">
            <b-td class="text-left">Reporte  Casadas</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteCasados"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          </b-col>
        </b-row>
      </b-card>

     
    </b-card-group>
    <b-row>
      <b-col  lg="6" class="my-1">
          <b-button class="btn-warning" v-if="modalidad.categoria == 1 || modalidad.categoria == 2|| modalidad.categoria == 6" @click="exportReporte">Descargar Excel</b-button>
      </b-col>   
      <b-col  lg="6" class="my-1">
           <b-button  v-if="modalidad.categoria == 0|| modalidad.categoria == 1 || modalidad.categoria == 2 || 
           modalidad.categoria == 3 || modalidad.categoria == 4 || modalidad.categoria == 5 || modalidad.categoria == 6 || modalidad.categoria == 7 || modalidad.categoria == 8" class="btn-success" @click="filterTable()">Buscar</b-button>
      </b-col>
    </b-row>
    <b-container fluid>
      <b-row>
     <b-col  v-bind:class="[modalidad.categoria == 7 || modalidad.categoria == 0? 'cols=5' : '', errorClass]">
           <b-card header-classes="bg-transparent">
      <p>Cantidad de registros : {{this.totalRows}} </p>
      <b-table
        :items="items"
        :fields="fieldsTotal[modalidad.categoria]"
        :current-page="currentPage"
        :per-page="perPage"
        :filter="filter"
        :filter-included-fields="filterOn"
        :sort-by.sync="sortBy"
        :sort-desc.sync="sortDesc"
        :sort-direction="sortDirection"
        stacked="md"
        show-empty
        filter-debounce:1000
        small
        filter-debounce="espere"
        empty-filtered-text="no se encontro nada"
        empty-text="No hay registros para mostrar"
        @filtered="onFiltered"
        
      >
      <template #table-busy>
        <div class="text-center text-danger my-2">
          <b-spinner class="align-middle"></b-spinner>
          <strong>Loading...</strong>
        </div>
      </template>
        <!-- <template #cell(name)="row">
          {{ row.value.first }} {{ row.value.last}} {{ row.value.nombres}}
        </template> -->

        <!-- <template #cell(index)="data">
          {{ data.index + 1 }}
        </template> -->
        <!-- <template #cell(actions2)="row">
            <div class="text-center text-danger my-2">
              {{ row.detailsShowing ? 'Hide' : 'Show' }} Details
            <b-spinner class="align-middle"></b-spinner>
            <strong>Loading...</strong>
          </div>
        </template> -->
        <template #cell(actions)="row">
          <!-- <b-button size="sm" v-if="modalidad.categoria != 7" @click="info(row.item, row.index, $event.target)" class="mr-1">
            Info modal
          </b-button> -->
          <b-button v-if="modalidad.categoria == 7" size="sm" @click="info2(row.item, row.index, $event.target)" class="mr-1">
            Info modal
          </b-button>
          <b-button size="sm" v-if="modalidad.categoria != 7" @click="row.toggleDetails">
            {{ row.detailsShowing ? 'Hide' : 'Show' }} Details
          </b-button>
           <!-- <div class="text-center text-danger my-2">
            <b-spinner class="align-middle"></b-spinner>
            <strong>Loading...</strong>
          </div> -->
        </template>

        <!-- <template  #cell(actions)="row">
          <div class="text-center text-danger my-2">
            <b-spinner class="align-middle"></b-spinner>
            <strong>Loading...</strong>
          </div>
          
        </template> -->

        <template #row-details="row">
          <b-card>
            <ul >
              <li v-for="(value, key) in row.item" :key="key">{{ key }}: {{ value }}</li>
            </ul>
           
          </b-card>
        </template>
      </b-table>
    <b-col sm="7" md="6" class="my-1">
          <b-pagination
            v-model="currentPage"
            :total-rows="totalRows"
            :per-page="perPage"
            align="fill"
            size="sm"
            class="my-0"
          ></b-pagination>
        </b-col>
      <!-- Info modal -->
      <b-modal :id="infoModal.id" :title="infoModal.title" ok-only @hide="resetInfoModal">
        <!-- <pre>{{ infoModal.content}}</pre> -->
        <div v-if="modalidad.categoria == 7"> 

          <table class="default">
            <tr>
              <th>N°</th>
              <th>Nombre y Apellidos</th>
              <th> Edad</th>
            </tr>
             <tr v-for="(value, key) in infoModal.content" :key="key">
               <td>{{key +1}}.-</td>
              <td>{{value.nombre}}</td>
              <td>{{value.edad}}</td>
            </tr>
          </table>
          <!-- <li v-for="(value, key) in infoModal.content" :key="key">
            
            {{ key+1 }}: {{ value }}</li> -->
        </div>
         <li v-if="modalidad.categoria != 7">{{infoModal.content}}</li>
      </b-modal>
           </b-card>
       <!-- <div v-if="modalidad.categoria == 7">
    
      </div> -->


      </b-col>
        <b-col  v-if="modalidad.categoria == 6" >
        
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Personas {{txt_cantidad_personas}} : 
                    <b-button squared variant="success" @click="btnpersona('masculino')">Masculino</b-button>
                    <b-button squared variant="info" @click="btnpersona('femenino')">Femenino</b-button>
                </h6>
              </b-col>
            </b-row>

            <BarChart :height="350"  ref="barChart" :chart-data="redBarChart.chartData">
            </BarChart>
          </b-card>
       
     
        </b-col>
        <b-col cols="7" v-if="modalidad.categoria == 7 || modalidad.categoria == 0" >
       <div v-if="modalidad.categoria == 7" >
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Personas por Sexo
                </h6>
              </b-col>
            </b-row>
            <HorizontalBar
              :height="800"
              ref="barChart"
              :chart-data="redBarChart.chartData"
            >
            </HorizontalBar>
          </b-card>
       </div>
        <div v-if="modalidad.categoria == 0">
            <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Personas con campos pendientes
                </h6>
              </b-col>
            </b-row>
            <BarChart 
              :height="350"
              ref="barChart"
              :chart-data="redBarChartIndef.chartData"
            >
            </BarChart >
          </b-card>
        </div>
        
       
     
        </b-col>
        </b-row>
     </b-container>
  </b-container>

    
       
  

      <!-- <b-table-simple
        hover
        small
        caption-top
        responsive
        bordered
        class="p-4 w-50"
      >
        <caption>
          Universidad Nacional de San Agustin
        </caption>
        <b-thead head-variant="dark">
          <b-tr >
            <b-th colspan="2" class="text-center"
              >Reportes generales de Recursos Humanos</b-th
            >
          </b-tr>
          <b-tr>
            <b-th class="text-left">Reporte</b-th>
            <b-th class="text-center">Descarga</b-th>
          </b-tr>
        </b-thead>
        <b-tbody style="border: 2px solid #555555">

          <b-tr v-if="modalidad.categoria == 1" >
            <b-td class="text-left">Reportes Generales de Rrhh</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteCCRelacionados"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

           <b-tr v-if="modalidad.categoria == 1">
            <b-td class="text-left">Reporte Rrhh y Coordinadores</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteCCoordinador"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

           <b-tr v-if="modalidad.categoria == 2">
            <b-td class="text-left">Reporte Personas Varones</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteVarones"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          <b-tr v-if="modalidad.categoria == 2">
            <b-td class="text-left">Reporte Personas Mujeres</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteMujeres"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          <b-tr v-if="modalidad.categoria == 2">
            <b-td class="text-left">Reporte Personas Solteras</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteSolteros"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
           <b-tr v-if="modalidad.categoria == 2">
            <b-td class="text-left">Reporte Personas Casadas</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteCasados"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          <b-tr v-if="modalidad.categoria == 2">
          <b-td class="text-left">Reporte Personas Grupo Sanguineo B</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteGrupoSanguineoB"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

          <b-tr v-if="modalidad.categoria == 1">
            <b-td class="text-left">Reporte Rrhh Cargo Laboral</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteCargoLaboral"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

          <b-tr v-if="modalidad.categoria == 3">
            <b-td class="text-left">Reporte Rrhh Grado Bachiller</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteGradoBachiller"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

             <b-tr v-if="modalidad.categoria == 4">
            <b-td class="text-left">Reporte Rrhh Dependencia General</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteDependenciaGeneral"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

          <b-tr v-if="modalidad.categoria == 5">
            <b-td class="text-left">reporte de cantidad personas grupos sanguineos</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteGerencialGrupoSanguineo"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

        </b-tbody>
        <b-tfoot>
          <download-excel
            :data="reportData"
            :fields="(fields = getFields())"
            ref="generator"
            :name="(name = getName())"
            style="display: none"
          ></download-excel>
        </b-tfoot>
      </b-table-simple> -->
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
  name: "operador.reportes.generales",
  props: ["grados", "institucion","tipo_instituciones","idiomas","dependencias","ubicacion_dependencia","ubicacion_dependencia",
  "tipo_trabajadores","condicion_trabajadores","categoria_trabajador"],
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
        { text: "N.A",value: 'NA'  },
        { text: "Masculino",value: 'Masculino'  },
        { text: "Femenino",value: 'Femenino'  },
      ],
      es_principal: [
        { text: "N.A",value: 'NA'  },
        { text: "Si",value: true  },
        { text: "No",value: false  },
      ],
      estado_civil:[
        { value: 'NA', text: "N.A" },
        { value: 'S', text: "Soltero" },
        { value: 'C', text: "Casado" },
      ],
      grupo_sanguineo:[
        { value: 'NA', text: "N.A" },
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
        { value: 'NA', text: "NA" },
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
        // { value: 4, text: "Reporte Gerencial" }
      ],
      escuelas:[
           { value: 'N.A', text: "N.A" },
           { value: 'IG', text: "ING.SISTEMAS" },
           { value: 'F', text: "FISICA" },
           { value: 'M', text: "MATEMATICAS" },
      ],
     signo:[
        { value: 'NA', text: "NA" },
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
        grado:{value:'NA',text:'NA'},
        institucion:{value:'NA',text:'NA'},
        tipo_instituciones:{value:'NA',text:'NA'},
        fecha_obtencion:"NA"
      },
       filterIdioma: {
        idioma:{value:'NA',text:'NA'},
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
        fecha_examen:'NA',
        fecha_inicio_descanso:'NA',
        fecha_fin_descanso:'NA'
      },
      filterContadorPersona:{
        valor_maximo:100,
        valor_minimo:5,
        valor_amplitud:10
      },
      filterContadorPersonaDependencia:{
        dependencia:{value:'NA',text:'NA'},
        ubicacion:{value:'NA',text:'NA'},
        tipo_trabajador:{value:'NA',text:'NA'},
        condicion_trabajador:{value:'NA',text:'NA'},
        categoria_trabajador:{value:'NA',text:'NA'},

      },

      personaContent:{

      },
      list_numerodosis: [
        { value: 'NA', text: "NA" },
        { value: '1', text: "1" },
        { value: '2', text: "2" },
        { value: '3', text: "3" },
      ],
      list_tipo_vacuna: [
        { value: 'NA', text: "NA" },
        { value: 'COVID-19', text: "COVID-19" },
      ],
       list_fabricante_vacuna: [
        { value: 'NA', text: "NA" },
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
        // Create an options list from our fields
        return this.fieldsTotal[this.modalidad.categoria]
          .filter(f => f.sortable)
          .map(f => {
            return { text: f.label, value: f.key }
          })
      }
  },
  mounted() {
      // Set the initial number of items
      //  this.initredBarChart();
      this.totalRows = this.items.length
       console.log("categoria :", this.modalidad.proceso_id);
  },
  created() {
    this.fieldsTotal = [this.fields0,this.fields,this.fieldsGrados,this.fieldsIdiomas,this.fieldsVacunas,this.fieldsHistorialVacuna,this.fieldsContadorPersona,this.fieldsContadorDependenciaPersona ,this.fieldsContadorNoResgitradosPersona],
    this.items = [];
    this.grados.unshift({value:'NA',text:'NA'});
    this.institucion.unshift({value:'NA',text:'NA'});
    this.tipo_instituciones.unshift({value:'NA',text:'NA'});
    this.idiomas.unshift({value:'NA',text:'NA'});
    this.dependencias.unshift({value:'NA',text:'NA'});
    this.ubicacion_dependencia.unshift({value:'NA',text:'NA'});
    this.tipo_trabajadores.unshift({value:'NA',text:'NA'});
    this.condicion_trabajadores.unshift({value:'NA',text:'NA'});
    this.categoria_trabajador.unshift({value:'NA',text:'NA'});
    this.filterVacuna.fecha_vacuna = 'NA';
  

    // this.filterContadorPersonaDependencia.dependencia.value = 'NA';
    // this.filterContadorPersonaDependencia.ubicacion.value='NA';
    // this.tipo_instituciones.unshift({value:'NA',text:'NA'})
    // if(this.filterGrados.institucion.value='undefined')this.filterGrados.institucion.value='NA'
    // this.filterGrados.tipo_institucion.value ='NA'
    //this.grados.reverse();



   
    // this.fieldsTotal.push(this.fields);
    // this.fieldsTotal.push(this.fields2);
    // console.log("aaaa ",this.fieldsTotal);
    // var today = new Date();
    // today.setHours(today.getHours() - 5);
    // var dateString = today.toISOString().split("T")[0];
    // this.filename = "Reporte_general_contabilidad" + dateString + ".xls";
    // this.filter.fechaInicio = dateString;
    // this.filter.sexo = dateString;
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
            // labels: this.personas_contador_labels,
          },
          {
            label: "Femeninos",
            data: personas_contador2,
            backgroundColor: '#0ae338',
            // labels: this.personas_contador_labels,
          },
        ],
        labels: this.personas_contador_labels,
      };
      this.redBarChart.chartData = chartData;
    },
    initredBarChartIndef(data1,data2,data3,label_data) {
      let chartData = {
        datasets: [
          {
            label: "N/D",
            data: data1,
            backgroundColor: '#123bd1',
            // labels: this.personas_contador_labels,
          },
          {
            label: "Femeninos",
            data: data2,
            backgroundColor: '#0ae338',
            // labels: this.personas_contador_labels,
          },
          {
            label: "Masculinos",
            data: data3,
            backgroundColor: '#bb2ab2',
            // labels: this.personas_contador_labels,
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
            const response = await axios.get(
            `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-nodefinidos-personas${params}`
           )

            this.items = response.data;
            this.totalRows = this.items.length
            this.contador_no_definidos_data1=[]
            this.contador_no_definidos_data2=[]
            this.contador_no_definidos_data3=[]
            // this.contador_no_definidos_data4=[]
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
            //  this.items = response.data
           };

          case 1 :  {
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
            const response = await axios.get(
            `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-general-persona${params}`
           )
             this.items = response.data;
             this.totalRows = this.items.length
             break;
            //  this.items = response.data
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
            const response = await axios.get(
            `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-grado-persona${params}`
           )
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
              const response = await axios.get(
              `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-idioma-persona${params}`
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
              const response = await axios.get(
              `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-vacuna-persona${params}`
            )
           
              this.items = response.data;
              this.totalRows = this.items.length
              break;
          }
             case 5 : {
              //  debugger;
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
              const response = await axios.get(
              `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-historial-medico-persona${params}`
            )
           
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
              const response = await axios.get(
              `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-contador-persona${params}`
            )
           
              this.items = response.data;
              console.log(this.items);
              this.personas_contador_labels=[];
              this.personas_contador_dataset=[];
              this.items.forEach(element => {
                // console.log(element[0]);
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
              //  debugger;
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
              const response = await axios.get(
              `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-contador-dependencia-persona${params}`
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
              // console.log("Masculino" ,this.contador_dependencia_masculino_dataset);
              // console.log("Femenino" ,this.contador_dependencia_femenino_dataset);
              // console.log("Labels" ,this.contador_dependencia_labels);
              this.totalRows = this.items.length
              break;
          }
           case 8 : {
              //  debugger;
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
              const response = await axios.get(
              `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-noregistrados-personas${params}`
            )
            
              this.items = response.data;
            //   this.personas_contador_dataset=[];
            //   this.personas_contador_dataset2=[];
            //   this.personas_contador_labels=[];
            //   this.items.forEach(element => {
                   
            //         if(element.sexo =='Masculino'){
            //           this.$m=element.nombre;
            //           this.personas_contador_dataset.push(element.numero);
            //         }else if(element.sexo =='Femenino'){
            //           this.$f1=element.nombre;
            //           this.personas_contador_dataset2.push(element.numero);
            //         } 
            //         if(this.$m ==this.$f1){
            //           this.personas_contador_labels.push(element.nombre);
            //         }
            //   });
            //  this.initredBarChart(this.personas_contador_dataset ,this.personas_contador_dataset2);
            //   console.log(this.items);
              // console.log("Masculino" ,this.contador_dependencia_masculino_dataset);
              // console.log("Femenino" ,this.contador_dependencia_femenino_dataset);
              // console.log("Labels" ,this.contador_dependencia_labels);
              this.totalRows = this.items.length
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
              const response = await axios.get(
              `https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/listar-dependencia-personas${params}`
            )
            this.items2 = response.data;
            this.lista_personas=[];
            this.items2.forEach(element => {
            this.persona={"nombre":element.nombres + " " +element.apellido_paterno + " " + element.apellido_materno,
                          "edad" :element.edad
            }
             
             this.lista_personas.push(this.persona);
            })

        // console.log(this.items);
        this.infoModal.title = `Row index: ${index}`
        this.infoModal.content = this.lista_personas
        this.$root.$emit('bv::show::modal', this.infoModal.id, button)
      },
      resetInfoModal() {
        this.infoModal.title = ''
        this.infoModal.content = ''
      },
      onFiltered(filteredItems) {
        // Trigger pagination to update the number of buttons/pages due to filtering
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
          window.open(`https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/generalPersona/export${params}`, "_blank");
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
            window.open(`https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/generalGrados/export${params}`, "_blank");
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
            window.open(`https://desarrollo.unsa.edu.pe/rrhh/robert/rrhh/public/escalafon/reportes-general/general-contador-personas/export${params}`, "_blank");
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
        // console.log(this.redBarChart.chartData);
        // console.log("ii",event);
     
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
