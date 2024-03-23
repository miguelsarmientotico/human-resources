<template>
  <div>
      <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
        <b-spinner
          variant="danger"
          size="lg"
        ></b-spinner>
      </div>
      <b-card no-body>
        <b-alert show>  
          Actividades de investigación formativa, básica y aplicada
        </b-alert>
       
        <b-tabs v-model="currentTab" content-class="mt-3" @input="onTabChange" pills card> 
          <div v-for="(input, i) in eventoSocialForm" :key="i">
            <b-tab :title="`Actividad #${i+1}`" active>
              <b-card-text>
            <b-col>
                <b-row>
                      <b-col
                        class="text-right">
                        <b-button v-if="input.remove" variant="danger"  @click="remove(i)">Cerrar</b-button>
                      </b-col>
                      <b-button v-if="input.id" variant="danger" size="sm" title="Eliminar"
                        @click="eliminar(input.id, i)">
                        <b-icon icon="trash"></b-icon>
                    </b-button>
                    
                </b-row>
                <!--INICIOOOOOOOOOO-->
                <b-row>

                  <b-col cols="12">
                    <b-form-group 
                    label="Tipo de Actividad"
                    :class="{ 'required': !input.tipo_actividad }"
                    :invalid-feedback="input.tipo_actividad ? null : 'Campo Actividad obligatorio'"
                    :state="(!input.tipo_actividad && save) ? false : true"
                    >                     
                      <!-- <b-form-input
                        v-model="input.tipo_actividad"
                        :readonly="accion == 'Mostrar'"
                        class="input"
                        placeholder="Tipo Actividad"
                        autocomplete="off"
                        trim
                      ></b-form-input> -->
                      <v-select
                        size="sm"
                        v-model="input.tipo_actividad"
                        :options="listaTipoActividad"
                        class="input"
                        style="border-radius:8px;"
                        label="text"
                        value="text"
                        :reduce="(tipo_actividad) => tipo_actividad.value"
                        placeholder="Seleccione Tipo de Actividad"  
                        :disabled="accion == 'Mostrar'"
                        trim
                        @input="handleTipoActividadChange(input.tipo_actividad,input)"
                      />
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                  <!-- Actividades de investigación formativa, básica y aplicada--->

                  <!--linea_investigacion: string-->
                  <!--docente_investigador : SI , NO-->
                  <!--docente_renacyt:SI , NO-->
                  <!--codigo_registro:string-->
                  <!--nivel:string-->
                
                  <b-col cols="6" v-if="input.tipo_actividad=='1'">
                    <b-form-group 
                    label="Linea de Investigación :"
                    :class="{ 'required': !input.linea_investigacion }"
                    :invalid-feedback="input.linea_investigacion ? null : 'Linea Investigación obligatorio'"
                    :state="(!input.linea_investigacion && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.linea_investigacion"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Linea de Investigación"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                  <b-col cols="6" v-if="input.tipo_actividad=='1'">
                    <b-form-group
                        label="Docente Renacyt "
                        :class="{ 'required': !input.docente_renacyt }"
                        :state="(!input.docente_renacyt && save) ? false : true"
                        class="mb-3" 
                      >
                        <b-form-checkbox
                          id="docenteRenacyt"
                          v-model="input.docente_renacyt"
                          :readonly="accion == 'Mostrar'"
                          class="mt-1" 
                          :aria-describedby="'tipoParticipacionHelpText'"
                        >
                          ¿Docente Renacyt?
                        </b-form-checkbox>
                        <!-- <span class="required" style="position: absolute; top: 0; right: 0; color: red;">*</span> -->
                    </b-form-group>
                  </b-col>
                  <b-col cols="6" v-if="input.tipo_actividad=='1'">
                    <b-form-group
                        label="Docente Investigador"
                        :class="{ 'required': !input.docente_investigador }"
                        :state="(!input.docente_investigador && save) ? false : true"
                        class="mb-3" 
                      >
                        <b-form-checkbox
                          id="docenteInvestigador"
                          v-model="input.docente_investigador"
                          :readonly="accion == 'Mostrar'"
                          class="mt-1" 
                          :aria-describedby="'tipoParticipacionHelpText'"
                        >
                          ¿Docente Investigador?
                        </b-form-checkbox>
                        <!-- <span class="required" style="position: absolute; top: 0; right: 0; color: red;">*</span> -->
                    </b-form-group>
                  </b-col>
                  <b-col cols="6" v-if="input.tipo_actividad=='1'">
                    <b-form-group 
                    label="Codigo Registro"
                    :class="{ 'required': !input.codigo_registro }"
                    :invalid-feedback="input.codigo_registro ? null : 'Campo Participación obligatorio'"
                    :state="(!input.codigo_registro && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.codigo_registro"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Codigo Registro"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                  <b-col cols="6" v-if="input.tipo_actividad=='1'">
                    <b-form-group 
                    label="Nivel"
                    :class="{ 'required': !input.nivel }"
                    :invalid-feedback="input.nivel ? null : 'Nivel obligatorio'"
                    :state="(!input.nivel && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.nivel"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Codigo Registro"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                     <!-- __________________________________FIN_________________________________ -->
                 

                  <!--asesor_tesis--->

                  <!--universidad: string-->
                  <!--titulo : string-->
                  <!--tesista: string-->
                  <!--linea_academica_profesional:string-->
                  <!--tipo_programa:string-->
                  <!--fecha_aceptacion:date-->
                  <b-col cols="6" v-if="input.tipo_actividad=='2'">
                    <b-form-group 
                    label="Universidad"
                    :class="{ 'required': !input.universidad }"
                    :invalid-feedback="input.universidad ? null : 'Campo Universidad Obligatorio'"
                    :state="(!input.universidad && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.universidad"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Universidad"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='2' || input.tipo_actividad=='4'">
                    <b-form-group 
                    label="Titulo"
                    :class="{ 'required': !input.titulo }"
                    :invalid-feedback="input.titulo ? null : 'Campo Titulo Obligatorio'"
                    :state="(!input.titulo && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.titulo"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Titulo"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                  <b-col cols="6" v-if="input.tipo_actividad=='2'">
                    <b-form-group 
                    label="Tesista"
                    :class="{ 'required': !input.tesista }"
                    :invalid-feedback="input.tesista ? null : 'Campo Tesista Obligatorio'"
                    :state="(!input.tesista && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.tesista"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Tesista"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

           
               
                  <b-col cols="6" v-if="input.tipo_actividad=='2'">
                    <b-form-group 
                    label="Linea Academica Profesional"
                    :class="{ 'required': !input.linea_academica_profesional }"
                    :invalid-feedback="input.linea_academica_profesional ? null : 'Campo Linea Academica Profesional Obligatorio'"
                    :state="(!input.linea_academica_profesional && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.linea_academica_profesional"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Linea Academica Profesional"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                   
                  <b-col cols="6" v-if="input.tipo_actividad=='2'">
                    <b-form-group 
                    label="Tipo de Programa"
                    :class="{ 'required': !input.tipo_programa }"
                    :invalid-feedback="input.tipo_programa ? null : 'Tipo de Programa Obligatorio'"
                    :state="(!input.tipo_programa && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.tipo_programa"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Tipo de Programa"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='2'">
                    <b-form-group id="input-group-21" label="Fecha hasta:" label-for="input-2"
                      
                      :class="{ 'required': !input.fecha_aceptacion }"
                      :invalid-feedback="input.fecha_aceptacion ? null : 'Campo Fecha Aceptación'"
                      :state="(!input.fecha_aceptacion && save) ? false : true"
                      >
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="input.fecha_aceptacion"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fijar fecha"
                          locale="es-ES"
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>
                   <!-- __________________________________FIN_________________________________ -->
                 
                   <!--Titulo : Proyectos de investigación científica-->
                  <!--proyecto_investigacion--->

                  <!--area_investigacion: string-->
                  <!--investigador_principal : string-->
                  <!--otros_investigadores: string-->
                  <!--entidad_financia:string-->
                  <!--fecha_inicio:date-->
                  <!--fecha_fin:date-->

                  <b-col cols="6" v-if="input.tipo_actividad=='3'">
                    <b-form-group 
                    label="Area de Investigacion"
                    :class="{ 'required': !input.area_investigacion }"
                    :invalid-feedback="input.area_investigacion ? null : 'Tipo de Area de Investigación Obligatorio'"
                    :state="(!input.area_investigacion && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.area_investigacion"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Tipo de Area de Investigación"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                  <b-col cols="6" v-if="input.tipo_actividad=='3'">
                    <b-form-group 
                    label="Investigador Principal"
                    :class="{ 'required': !input.investigador_principal }"
                    :invalid-feedback="input.investigador_principal ? null : 'Investigador Principal Obligatorio'"
                    :state="(!input.investigador_principal && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.investigador_principal"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Investigador Principal"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='3'">
                    <b-form-group 
                    label="Otros Investigadores"
                    :class="{ 'required': !input.otros_investigador }"
                    :invalid-feedback="input.otros_investigador ? null : 'Otros Investigadores Obligatorio'"
                    :state="(!input.otros_investigador && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.otros_investigador"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Otros Investigadores"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='3'">
                    <b-form-group 
                    label="Entidad que financia"
                    :class="{ 'required': !input.entidad_financia }"
                    :invalid-feedback="input.entidad_financia ? null : 'Entidad que financia obligatorio'"
                    :state="(!input.entidad_financia && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.entidad_financia"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Entidad que Financia"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='3'">
                    <b-form-group id="input-group-21" label="Fecha Inicio:" label-for="input-2"
                      
                      :class="{ 'required': !input.fecha_inicio }"
                      :invalid-feedback="input.fecha_inicio ? null : 'Campo Fecha Inicio'"
                      :state="(!input.fecha_inicio && save) ? false : true"
                      >
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="input.fecha_inicio"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fecha Inicio Obligatorio"
                          locale="es-ES"
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='3'">
                    <b-form-group id="input-group-21" label="Fecha Inicio:" label-for="input-2"
                      
                      :class="{ 'required': !input.fecha_fin }"
                      :invalid-feedback="input.fecha_fin ? null : 'Campo Fecha Fin Obligatorio'"
                      :state="(!input.fecha_fin && save) ? false : true"
                      >
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="input.fecha_fin"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fecha Fin Obligatorio"
                          locale="es-ES"
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>
                    <!--_______________________________FINNNN_____________________________-->

                  <!--Titulo : Producción científica-->
                  <!--produccion_cientifica--->
                  <!--tipo_produccion: string-->
                  <!--primer_autor_editor : string-->
                  <!--fecha_publicacion: string-->
                  <!--editorial:string-->

                  <b-col cols="6" v-if="input.tipo_actividad=='4'">
                    <b-form-group 
                    label="Tipo de Produccion"
                    :class="{ 'required': !input.tipo_produccion }"
                    :invalid-feedback="input.tipo_produccion ? null : 'Tipo de Producción obligatorio'"
                    :state="(!input.tipo_produccion && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.tipo_produccion"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Tipo de Producción"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='4'">
                    <b-form-group 
                    label="Primer Autor/Editor"
                    :class="{ 'required': !input.primer_autor_editor }"
                    :invalid-feedback="input.primer_autor_editor ? null : 'Tipo de Producción obligatorio'"
                    :state="(!input.primer_autor_editor && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.primer_autor_editor"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Primer Autor/Editor"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='4'">
                    <b-form-group id="input-group-21" label="Fecha de Publicación:" label-for="input-2"
                      
                      :class="{ 'required': !input.fecha_publicacion }"
                      :invalid-feedback="input.fecha_publicacion ? null : 'Campo Fecha de Publicación Obligatorio'"
                      :state="(!input.fecha_publicacion && save) ? false : true"
                      >
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="input.fecha_publicacion"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fecha de Publicación Obligatorio"
                          locale="es-ES"
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='4'">
                    <b-form-group 
                    label="Editorial"
                    :class="{ 'required': !input.editorial }"
                    :invalid-feedback="input.editorial ? null : 'Editorial obligatorio'"
                    :state="(!input.editorial && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.editorial"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Editorial"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                  <!--::::::::::::::::::::::::::::::   FIN   :::::::::::::::::::::::::::-->

                  <!--Titulo : registro_propiedad_intelectual-->
                  <!--tipo_propiedad_intelectual:string--->
                  <!--titulo_propiedad_intelectual:string--->
                  <!--tipo_participacion:string--->
                   <!--pais_registro:string--->


                   <b-col cols="6" v-if="input.tipo_actividad=='5'">
                    <b-form-group
                        label="Registro Propiedad Intelectual"
                        :class="{ 'required': !input.registro_propiedad_intelectual }"
                        :state="(!input.registro_propiedad_intelectual && save) ? false : true"
                        class="mb-3" 
                      >
                        <b-form-checkbox
                          id="docenteInvestigador"
                          v-model="input.registro_propiedad_intelectual"
                          :readonly="accion == 'Mostrar'"
                          class="mt-1" 
                          :aria-describedby="'tipoParticipacionHelpText'"
                        >
                        Registro Propiedad Intelectual
                        </b-form-checkbox>
                        <!-- <span class="required" style="position: absolute; top: 0; right: 0; color: red;">*</span> -->
                    </b-form-group>
                  </b-col>

                   <!-- <b-col cols="6" v-if="input.tipo_actividad=='5'">
                    <b-form-group 
                    label="Registro Propiedad Intelectual"
                    :class="{ 'required': !input.registro_propiedad_intelectual }"
                    :invalid-feedback="input.registro_propiedad_intelectual ? null : 'Registro Propiedad Intelectual obligatorio'"
                    :state="(!input.registro_propiedad_intelectual && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.registro_propiedad_intelectual"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Registro Propiedad Intelectual"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col> -->
                  <b-col cols="6" v-if="input.tipo_actividad=='5'">
                    <b-form-group 
                    label="Tipo Participacion"
                    :class="{ 'required': !input.tipo_participacion }"
                    :invalid-feedback="input.tipo_participacion ? null : 'Tipo Participacion'"
                    :state="(!input.tipo_participacion && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.tipo_participacion"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Tipo Participacion"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='5'">
                    <b-form-group 
                    label="Titulo Propiedad Intelectual"
                    :class="{ 'required': !input.titulo_propiedad_intelectual }"
                    :invalid-feedback="input.titulo_propiedad_intelectual ? null : 'Titulo Propiedad Intelectual obligatorio'"
                    :state="(!input.titulo_propiedad_intelectual && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.titulo_propiedad_intelectual"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Titulo Propiedad Intelectual"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='5'">
                    <b-form-group 
                    label="Pais Registro"
                    :class="{ 'required': !input.pais_registro }"
                    :invalid-feedback="input.pais_registro ? null : 'Pais Registro'"
                    :state="(!input.pais_registro && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.pais_registro"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Pais Registro"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <!--::::::::::::::::::::::::::::::   FIN   :::::::::::::::::::::::::::-->

                  <!--Titulo : patente_producto-->
                  <!--tipo_desarrollo:string--->
                  <!--denominacion:string--->
                  <!--tipo_participacion:string--->
                  <!--pais_registro:string--->

                  <b-col cols="6" v-if="input.tipo_actividad=='6'">
                    <b-form-group 
                    label="Tipo de Desarrollo"
                    :class="{ 'required': !input.tipo_desarrollo }"
                    :invalid-feedback="input.tipo_desarrollo ? null : 'Tipo de Desarrollo'"
                    :state="(!input.tipo_desarrollo && save) ? false : true"
                    >                     
                      <b-form-input
                        v-model="input.tipo_desarrollo"
                        :readonly="accion == 'Mostrar'"
                        class="input"
                        placeholder="Tipo de Desarrollo"
                        autocomplete="off"
                        trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>           
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='6'">
                    <b-form-group 
                    label="Denominación"
                    :class="{ 'required': !input.denominacion }"
                    :invalid-feedback="input.denominacion ? null : 'Denominación'"
                    :state="(!input.denominacion && save) ? false : true"
                    >                     
                      <b-form-input
                        v-model="input.denominacion"
                        :readonly="accion == 'Mostrar'"
                        class="input"
                        placeholder="denominación"
                        autocomplete="off"
                        trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>           
                    </b-form-group>
                  </b-col>

                  <b-col cols="6" v-if="input.tipo_actividad=='6'">
                    <b-form-group 
                    label="Tipo de Participacion"
                    :class="{ 'required': !input.tipo_participacion }"
                    :invalid-feedback="input.tipo_participacion ? null : 'Tipo_participacion'"
                    :state="(!input.denominacion && save) ? false : true"
                    >                     
                      <b-form-input
                        v-model="input.tipo_participacion"
                        :readonly="accion == 'Mostrar'"
                        class="input"
                        placeholder="Tipo de Participacion"
                        autocomplete="off"
                        trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>           
                    </b-form-group>
                  </b-col>

                   <b-col cols="6" v-if="input.tipo_actividad=='6'">
                    <b-form-group 
                    label="Pais de Registro"
                    :class="{ 'required': !input.pais_registro }"
                    :invalid-feedback="input.pais_registro ? null : 'Pais registro'"
                    :state="(!input.pais_registro && save) ? false : true"
                    >                     
                      <b-form-input
                        v-model="input.pais_registro"
                        :readonly="accion == 'Mostrar'"
                        class="input"
                        placeholder="Pais de Registro"
                        autocomplete="off"
                        trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>           
                    </b-form-group>
                  </b-col>


                </b-row>

              
                <b-row>
               
              
                  <b-col>
                      <div
                      class="border border-secondary rounded text-secondary m-3 p-3"
                      style="border-width: 3px !important"
                    >
                
                      <div class="w-8 border-r px-1">
                        <div class="container">
                          <div v-if="input.has_file"
                            class="text-center text-light rounded container" style="'background-color: #c4c0c1; width: 100%'">
                            <b-button
                              style="background-color:#311b92; width: 50%;"
                              size="sm"
                              @click="showDocument(input.archivo_id)"
                              title="Ver documento"
                            >
                              <span  class="truncate-text" style="font-size:14px;">Ver Documento</span>
                              <i class="fa fa-eye" style="color:white !important;"></i>
                            </b-button>
                          </div>
                          <div  class="m-2 text-center" v-if="input.status_doc == null || input.status_doc == false">
                            <span class="required" style="top: 0; left: 0; color: red;">*</span>
                            Ningún archivo seleccionado
                          </div>
                          
                          <div  v-else class="m-2 text-center" >
                            <b>Archivo cargado:</b> {{ input.file_doc.name }}
                          </div>
                          <div
                              class="text-center text-light rounded container"
                              :style="accion == 'Crear' || accion == 'Editar' ? 
                              'background-color: #113b66;width: 50%' : 'background-color: #c4c0c1; width: 50%'"
                            >
                              <label>
                                <span
                                  v-if="input.status_doc == null || input.status_doc == false"
                                  >Click para subir archivo
                                </span>
                                <span v-else>Click para cambiar archivo</span>
                                <input
                                  @change="verNombreArchivo($event,i)"
                                  type="file"
                                  class="sr-only"
                                  :disabled="accion == 'Mostrar'"
                                />
                                
                              </label>
                            </div>
                            <div v-if="save && !input.validation_file" style="display: flex; justify-content: center; align-items: center;">
                              <p style="font-style: italic; color: red;">seleccione archivo</p>
                            </div>
                        </div>
                      </div>
                    </div>  
                   </b-col>
                  </b-row>
                  
                <!-- </b-card-group> -->
                </b-col>
              </b-card-text>
              </b-tab>
            </div> 
            <template v-slot:tabs-end>
                <b-nav-item role="presentation"  
                @click="add" 
                href="#"
                >
                  Nueva actividad <b-icon icon="plus-square"></b-icon>
                </b-nav-item>
            </template>
          </b-tabs>
              <div v-if="this.es_pdf == false">
                <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
              </div>              
              <div v-if="this.tamaño_maximo_archivo == false">
                <b-alert show variant="danger">(*) El archivo no debe superar los 10 MB.</b-alert>
              </div>
              <!-- <div v-if="accion != 'Mostrar'">          
                <b-form-group
                  :state="validar_declaracion_jurada"
                  invalid-feedback="Debe Aceptar los Términos y Condiciones"
                  class="text-center"               
              >
                  <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                    <b-form-checkbox  v-model="infoDocAneCV.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
                    'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
                    "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
                  </b-alert>
                </b-form-group>
              </div> -->
            
          <!-- </b-row> -->
        <b-row>
          <b-col class="text-center mb-3">
              <!-- <b-button squared v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button> -->
              <b-button :disabled="estado_input" squared v-if="accion == 'Crear'" @click="validar()" variant="success"
            >
              Registrar
            </b-button>
            <b-button squared 
              v-if="accion == 'Mostrar'"
              @click="accion = 'Editar'"
              variant="warning"
              style="width:120px ;"
              >Editar</b-button
            >
              <b-button :disabled="estado_input" squared v-if="accion == 'Editar'" @click="validar()" variant="success">
              Actualizar / Registrar
            </b-button>
          </b-col>
        </b-row>
      </b-card>
    
  </div>
</template>
<script>
export default {
  name: "tabs-docente-cv-evento-social",
  props: {
    info_evento_social: {
    type: Array,
    required: true
    }
  },
  data() {
    return {
      estado_input: false,
      type: 'date',
      currentTab: 0,
      tamaño_maximo_archivo:null,
      es_pdf:null,
      id_archivo: null,
      accion: "",
      has_file: false,
      selected:"",
      files: [
      {
        file_doc: null,
      }
      ],
      infoDocAneCV:{
        persona_id: this.persona_id,
        desclaracion_jurada:null,
      },
      is_loading: false,
      state_registro:false,
      state_check: null,
      idx: 0,
      state_registro: false,
      archivos:null,
      listaTipoActividad:[
        {
          text:"Actividades de investigación formativa",
          value:"1"
        },
        {
          text:"Asesor de tesis",
          value:"2"
        },
        {
          text:"Proyectos de investigación científica",
          value:"3"
        },
        {
          text:"Producción Científica",
          value:"4"
        },
        {
          text:"Registro de derechos de propiedad intelectual",
          value:"5"
        },
        {
          text:"Patentes/productos de desarrollo industrial",
          value:"6"
        },
      ],
      listaDisciplina:[
        {
          text:"Titulo Profesional",
          value:"Titulo Profesional"
        },
        {
          text:"Segunda especialidad",
          value:"Segunda especialidad"
        }],
      eventoSocialForm: [
      {
        id: null,
        tipo_actividad: null,
        tipo_participacion: null,
        fecha: null,
        archivo_id:null,
        status_doc:null,
        file_doc:null,
        has_file:false,
        update_file:false,
        validation_file:false,
        remove :false,
        asesor_tesis:false,
        proyecto_investigacion:false,
        produccion_cientifica:false,
        registro_propiedad_intelectual:false,
        patente_producto:false,
        linea_investigacion:null,
        universidad : null,
        titulo : null,
        tesista : null,
        docente_renacyt:false,
        docente_investigador:false,
        linea_academica_profesional : null,
        tipo_programa : null,
        fecha_aceptacion : null,
        area_investigacion :null,
        investigador_principal : null,
        otros_investigador : null,
        entidad_financia : null,
        fecha_inicio : null,
        fecha_fin : null,
        universidad:null,
        titulo:null,
        tesista:null,
        linea_academica_profesional:null,
        tipo_programa:null,
        fecha_aceptacion:null,
        tipo_produccion:null,
        primer_autor_editor:null,
        fecha_publicacion: null,
        editorial:null,
        titulo_propiedad_intelectual:null,
        pais_registro:null,
        tipo_desarrollo:null,
        denominacion:null,
      }],
      save:false,
      length_info_numero:0,
      grados:[],
      errors: {},
    }
  }, 
  created(){
    if(this.info_evento_social.length == 0){
      this.accion="Crear";
    } 
    else {
    this.accion = "Mostrar";
    this.addActualizar();
    }
    this.buscarGradosAcademicos();
    setTimeout(() => this.is_loading = true, 750);
  },
  computed: {
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
    },
  },
  watch: {
  },
  methods:{
  remove(index){
    this.idx--;
    this.eventoSocialForm.splice(index, 1);
    this.$forceUpdate();
  },
  eliminar(item, index) {
            this.$bvModal
                .msgBoxConfirm("¿Estás seguro de querer eliminar la Actividad?", {
                    title: "Eliminar Actividad",
                    okVariant: "danger",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true,
                })
                .then((value) => {
                    if (value) {
                        // Realizar la solicitud DELETE con Axios
                        console.log("La actividad a eliminar",item);
                        axios
                            .post(route("trabajador.eliminar-actividad-docente", item))
                            .then((response) => {
                                // this.accion = "Mostrar";
                                var j = 0;
                                response.data.listaSocial.forEach(element => {
                                    this.eventoSocialForm[j].id = element.id;
                                    this.eventoSocialForm[j].remove = false;
                                    j++;
                                });
                                this.idx--;
                                this.eventoSocialForm.splice(index, 1);
                                this.show_mensaje(response.data.mensaje, response.data.status);
                                this.$emit('registro-completado',{numero:4,arreglo:this.eventoSocialForm});
                                this.$forceUpdate();

                            })
                            .catch((error) => {
                                this.$forceUpdate();
                                console.log("Error: " + error);
                            });
                    }
                });
        },
  handleTipoActividadChange(valor,objeto) {
    // Your event handling logic goes here
    const selectedValue = valor;
    this.selected =valor;
    

    // objeto.tipo_actividad = null;
    objeto.docente_investigador = false;
    objeto.docente_renacyt = false;
    objeto.codigo_registro = null;
    objeto.nivel=null;
    objeto.tipo_participacion = null;
    objeto.fecha = null;
    objeto.asesor_tesis = false;
    objeto.proyecto_investigacion = false;
    objeto.produccion_cientifica = false;
    objeto.registro_propiedad_intelectual = false;
    objeto.patente_producto = false;
    objeto.linea_investigacion = null;
    objeto.universidad = null;
    objeto.titulo = null;
    objeto.tesista = null;
    objeto.linea_academica_profesional = null;
    objeto.tipo_programa = null;
    objeto.fecha_aceptacion = null;
    objeto.area_investigacion = null;
    objeto.investigador_principal = null;
    objeto.otros_investigador = null;
    objeto.entidad_financia = null;
    objeto.fecha_inicio = null;
    objeto.fecha_fin = null;
    objeto.universidad = null;
    objeto.titulo = null;
    objeto.tesista = null;
    objeto.linea_academica_profesional = null;
    objeto.tipo_programa = null;
    objeto.fecha_aceptacion = null;
    objeto.tipo_produccion = null;
    objeto.primer_autor_editor = null;
    objeto.fecha_publicacion = null;
    objeto.editorial = null;
    objeto.titulo_propiedad_intelectual = null;
    objeto.pais_registro = null;
    objeto.tipo_desarrollo = null;
    objeto.denominacion = null;
      
    // Log the selected value
    console.log('Tipo de Actividad changed:', this.selected,objeto);

    // You can perform any additional actions based on the selected value
  },
  onTabChange(newTab) {
      this.currentTab = newTab; // Actualizar el índice de la pestaña activa.
      if(this.eventoSocialForm[this.currentTab].id != null){
        this.accion = "Mostrar";
      }else{
        this.accion = "Editar";
      }
      console.log('Se cambió a la pestaña:', this.currentTab);
      // Realiza acciones adicionales según el índice de la pestaña activa (this.currentTab).
    },
  addActualizar(){
    this.eventoSocialForm.splice(0, 1);



    this.info_evento_social.forEach(element => {
      var tipo_activ  = "1";
      tipo_activ = (element.asesor_tesis == true) ? "2" : tipo_activ;
      tipo_activ = (element.proyecto_investigacion == true) ? "3" : tipo_activ;
      tipo_activ = (element.produccion_cientifica == true) ? "4" : tipo_activ;
      tipo_activ = (element.registro_propiedad_intelectual == true) ? "5" : tipo_activ;
      tipo_activ = (element.patente_producto == true) ? "6" : tipo_activ;

      this.eventoSocialForm.push(
        {
        id: element.id,
        tipo_actividad: tipo_activ,
        tipo_participacion: element.tipo_participacion,
        fecha: element.fecha,
        archivo_id:element.archivo_id,
        has_file:true,
        update_file:false,
        validation_file:true,
        remove:false,
        linea_investigacion : element.linea_investigacion,
        docente_investigador : element.docente_investigador,
        docente_renacyt : element.docente_renacyt,
        codigo_registro : element.codigo_registro,
        nivel : element.nivel,
        universidad : element.universidad,
        titulo : element.titulo,
        tesista : element.tesista,
        linea_academica_profesional : element.linea_academica_profesional,
        tipo_programa : element.tipo_programa,
        fecha_aceptacion : element.fecha_aceptacion,
        area_investigacion : element.area_investigacion,
        investigador_principal : element.investigador_principal,
        otros_investigador : element.otros_investigador,
        entidad_financia : element.entidad_financia,
        fecha_inicio :element.fecha_inicio,
        fecha_fin : element.fecha_fin,
        tipo_produccion : element.tipo_produccion,
        primer_autor_editor:element.primer_autor_editor,
        fecha_publicacion:element.fecha_publicacion,
        editorial:element.editorial,
        registro_propiedad_intelectual: element.registro_propiedad_intelectual,
        titulo_propiedad_intelectual:element.titulo_propiedad_intelectual,
        pais_registro:element.pais_registro,
        tipo_desarrollo:element.tipo_desarrollo,
        denominacion:element.denominacion,

        }
      );
      this.files.push(
        {
          file_doc :''
        }
      );
      this.idx++;
    });
  },
  VerificarTipoActividad(element){
    if(element.asesor_tesis){

    }

  },
  add() {
    this.idx++;
    this.eventoSocialForm.push({
        id: null,
        tipo_actividad: null,
        tipo_participacion: null,
        fecha: null,
        archivo_id:null,
        update_file:false,
        has_file:false,
        validation_file:false,
        remove:true,
        linea_investigacion:null,
        docente_investigador:false,
        docente_renacyt:false,
        codigo_registro:null,
        nivel:null,
        universidad :null,
        titulo:null,
        tesista:null,
        linea_academica_profesional:null,
        tipo_programa:null,
        fecha_aceptacion:null,
        area_investigacion:null,
        investigador_principal:null,
        otros_investigador:null,
        entidad_financia:null,
        fecha_inicio:null,
        fecha_fin:null,
        tipo_produccion:null,
        primer_autor_editor:null,
        fecha_publicacion: null,
        editorial:null,
        registro_propiedad_intelectual:false,
        titulo_propiedad_intelectual:null,
        pais_registro:null,
        tipo_desarrollo:null,
        denominacion:null
    });
    this.files.push({
        file_doc: null,
      }
    )
  },
  
  async buscarGradosAcademicos(){
    await axios
      .post(`api/grad_tipos_academicos/tipo-grados`)
      .then(response => {
        this.grados = response.data;
      })
      .catch(function (error) {
        console.log(error);
      });
  },
  validar(){
    this.estado_input=true;
    this.state_registro = true;   
    this.save = true;
    var j = 0;
    this.eventoSocialForm.forEach(element => {
      element.asesor_tesis =  (element.tipo_actividad == 2) ? true : false;
      element.proyecto_investigacion =  (element.tipo_actividad == 3) ? true : false;
      element.produccion_cientifica =  (element.tipo_actividad == 4) ? true : false;
      element.registro_propiedad_intelectual =  (element.tipo_actividad == 5) ? true : false;
      element.patente_producto =  (element.tipo_actividad == 6) ? true : false;
    });
    
    if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
      return;
    this.infoDocAneCV.desclaracion_jurada == null;
   
    if(!this.validarCampos()){
      if(this.accion == "Crear")
         this.registrar();
      else if(this.accion == "Editar")
        this.actualizar();
      else{
        this.estado_input=false;
      }
    } 
    else{
      this.estado_input=false;
    }
    
  },

  validarCampos(){
    var j = 0;
    var state = false;
    // this.eventoSocialForm.forEach(element => {
    //   console.log("aa",element);
    //   if(!element.tipo_actividad ||  element.tipo_actividad ==''
    //      || !element.tipo_participacion || element.tipo_participacion =='' 
    //      || !element.fecha || element.fecha == '' ||
    //      !this.eventoSocialForm[j].validation_file
    //      ){
    //       this.show_mensaje("Corregir en la Actividad"+(j+1),false)
    //       state =true;  
    //   }
    //   j++;
    // });
    if(state) 
      return true; 
    else 
      return false;

  },
  registrar(){
    const config = {
      headers: {
        "content-type": "multipart/form-data",
      },
    };
    let formData = new FormData();
    var i = 0;
    this.files.forEach(element => {
      formData.append(`documentos[${i}]`, element.file_doc);
      i++;
    });
    debugger;
    const json1 = JSON.stringify(this.eventoSocialForm);
    console.log("Data a Guardar",json1);
    formData.append("eventoSocial", json1);
    axios
      .post(route("trabajador.cveventosocialdocentes.store"), formData)
      .then(response => {
        if(response.data.status){
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          var j=0;
          this.$emit('registro-completado',{arreglo:response.data.lista_evento_social,numero:4});
          response.data.lista_evento_social.forEach(element => {
            this.eventoSocialForm[j].id =element.id;
            this.eventoSocialForm[j].archivo_id = element.archivo_id;
            this.eventoSocialForm[j].update_file = false;
            this.eventoSocialForm[j].remove = false;
            j++;
          });
          this.$forceUpdate();
          this.estado_input=false;
          // console.log("Lista es ",this.eventoSocialForm);
        }
      })
      .catch((error) => {
        this.$forceUpdate();
        this.estado_input=false;
        console.log("Error: " + error);
      });
  },
  actualizar(){
    console.log("Voy aditar");      
    const config = {
      headers: {
        "content-type": "multipart/form-data",
      },
    };
    
    let formData = new FormData();
    var i = 0;
    this.eventoSocialForm.forEach(element => {
      if(element.update_file){
        formData.append(`documentos[${i}]`, element.file_doc);
        i++;
      }
    });
    const json1 = JSON.stringify(this.eventoSocialForm);
    // debugger;
    console.log("eventoSocial",json1);
    formData.append("eventoSocial", json1);
    axios
      .post(route("trabajador.actualizar-evento-social-docente",18), formData)
      .then((response) => {
        this.accion = "Mostrar";
        console.log("Actualizandooooo");
        var j = 0;
        this.$emit('registro-completado',{arreglo:response.data.lista_evento_social,numero:4});
        response.data.lista_evento_social.forEach(element => {
            this.eventoSocialForm[j].id =element.id;
            this.eventoSocialForm[j].archivo_id = element.archivo_id;
            this.eventoSocialForm[j].update_file = false;
            this.eventoSocialForm[j].remove = false;
            j++;
        });
        this.show_mensaje(response.data.mensaje, response.data.status);
        
        this.$forceUpdate();
        this.estado_input=false;
        
      })
      .catch((error) => {
        this.$forceUpdate();
        this.estado_input=false;
        console.log("Error: " + error);
      });
  },
  show_mensaje(mensaje, status) {
    const h = this.$createElement;
    const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
    const vNodesTitle = h(
      "div",
      { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
      [h("strong", { class: "mr-2" }, "Mensaje:")]
    );
    this.$bvToast.toast([vNodesMsg], {
      title: [vNodesTitle],
      solid: true,
      variant: status ? "success" : "danger",
    });
  },
 
  showDocument(valor) {
    // let id_archivo = this.id_archivo == null ? this.info_cv.id : this.id_archivo;
    window.open(process.env.MIX_APP_URL + `api/cv_docente/show/${valor}`,
        "_blanck");
  },
  verNombreArchivo(event,i) {
    // console.log("Nombre Archivo :",event);
    // console.log("valor es ",i);
    this.eventoSocialForm[i].status_doc = true;
    this.eventoSocialForm[i].file_doc = event.target.files[0];
    this.eventoSocialForm[i].has_file = true;
    this.eventoSocialForm[i].update_file = true;
    this.eventoSocialForm[i].validation_file = true;
    this.files[i].file_doc =  event.target.files[0];
    this.$forceUpdate();
    //this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
    // this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false; 
    // if(this.es_pdf && this.tamaño_maximo_archivo){
    //   this.$forceUpdate();
    //   this.files.file_doc = event.target.files[0];
    //   this.files.status_doc =  true;
    // }
  },
  limpiar(){}
  }
}
</script>
<style scoped>
/* estilo label */
.label {
  color: #74788D;
  font-size: 14px;
  font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
}
.input{
  border: #74788D solid 1px;
}
.truncate-text {
overflow: hidden;
white-space: nowrap;
text-overflow: ellipsis;
}
.custom-tabs {
  background-color: #f1f1f1; /* Replace with your desired color */
}
.required label::after {
content: '*';
color: red;
}
.required-label {
display: inline-block;
margin-right: 5px;
}

.required-indicator {
position: absolute;
top: 0;
left: 100%;
margin-left: 5px;
color: red;
}
.column-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}

.column {
  width: calc(30% - 10px); /* Espacio entre las columnas */
  padding: 10px;
}
</style>
