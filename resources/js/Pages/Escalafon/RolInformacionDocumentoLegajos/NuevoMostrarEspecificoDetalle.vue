<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.personales.index')">Lista de Personas</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.rolinformaciondocumentolegajopersona', persona)">
              Puestos Laborales - {{ persona.apellido_paterno }} {{ persona.apellido_materno }}, {{ persona.nombres }}
            </inertia-link>
          </li>
          <li class="breadcrumb-item active">Eventos Laborales Por Puesto Laboral</li>
        </ol>
      </div>
      <div class="color-font p-4 d-flex">
        <div class="d-flex flex-column ml-2 w-20 p-2">
          <div class="mx-auto card w-100">
            <div class="col picture mx-auto mb-2 w-100">
              <center class="m-4"><img class="m-4 circle responsive-img" style="width: 60px; height: 60px"
                  src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.iconpacks.net%2Ficons%2F2%2Ffree-user-icon-3296-thumb.png&f=1&nofb=1">
              </center>
              <center>
                <p><b>
                    Nombres:</b></br> {{ persona.apellido_paterno }} {{ persona.apellido_materno }}, {{ persona.nombres
                    }}
                </p>
              </center>
              <center>
                <p>
                  <b>Correo Institucional: </b>
                  </br>{{ persona.correo_institucional }}
                </p>
              </center>
              <center>
                <p>
                  <b>Nacionalidad: </b>
                  </br>{{ persona.nacionalidad }}
                </p>
              </center>
              <center>
                <p>
                  <b>Fecha de Nacimiento: </b>
                  </br>{{ persona.fecha_nacimiento }}
                </p>
              </center>
              <center>
                <p>
                  <b>Celular: </b>
                  </br>{{ persona.celular }}
                </p>
              </center>
            </div>
          </div>
          <div class="mx-auto card w-100 py-2">
            <div class="col picture mx-auto mb-2 p-2 w-100">
              <center>
                <p>
                  <b>Codigo: </b>
                  </br>
                  {{ !formRolInformacion ? "ND" : formRolInformacion.codigo }}
                </p>
              </center>
              <center>
                <p>
                  <b>Estado: </b>
                  </br>{{ !formRolInformacion ? "ND" : formRolInformacion.estado }}
                </p>
              </center>
              <center>
                <p>
                  <b>Tipo de Trabajador: </b>
                  </br>{{ !formRolInformacion ? "ND" : formRolInformacion.tipo_trabajador.nombre }}
                </p>
              </center>
              <center>
                <p>
                  <b>Condicion de Trabajador: </b>
                  </br>{{ !formRolInformacion ? "ND" : formRolInformacion.condicion_trabajador.nombre }}
                </p>
              </center>
              <center>
                <p>
                  <b>Categoria de Trabajador: </b>
                  </br>{{ !formRolInformacion ? "ND" : formRolInformacion.categoria_trabajador.nombre }}
                </p>
              </center>
              <center>
                <p>
                  <b>Dependencia del Trabajador: </b>
                  </br>{{ !formRolInformacion ? "ND" : formRolInformacion.dependencia.nombre }}
                </p>
              </center>
              <center>
                <p>
                  <b>Ubicacion del Trabajador: </b>
                  </br>{{ !formRolInformacion ? "ND" : formRolInformacion.ubicacion.nombre }}
                </p>
              </center>
              <center>
                <p>
                  <b>Es Jefe: </b>
                  </br>{{ !formRolInformacion ? "ND" : formRolInformacion.es_jefe }}
                </p>
              </center>
            </div>
          </div>
        </div>
        <div class="card flex-grow-1">
          <div class="card-body">
            <div>
              <b-card no-body>
                <b-tabs content-class="mt-3 m-4" v-model="tabIndex">
                  <b-tab title="Puesto Laboral" :disabled="tabRol">
                    <b-form>
                      <b-form-group id="input-group-2" label="Codigo:" label-for="input-2">
                        <b-form-input id="input-2" v-model="formRolInformacion.codigo"
                          placeholder="Codigo del Trabajador" autocomplete="off" :readonly="accionRol == 'Mostrar'"
                          :formatter="formatter12"></b-form-input>
                        <div v-if="errors.codigo.value" class="text-danger">
                          {{ errors.codigo.message }}
                        </div>
                      </b-form-group>
                      <b-form-group v-if="accionRol === 'Mostrar' || accionRol === 'Editar'" id="input-group-2"
                        label="Estado:" label-for="input-2">
                        <b-form-select id="input-9" v-model="formRolInformacion.estado"
                          :disabled="accionRol == 'Mostrar'">
                          <option v-for="estado in estados" :key="estado.key" :value="estado.key">
                            {{ estado.name }}
                          </option>
                        </b-form-select>
                      </b-form-group>
                      <b-form-group id="input-group-2" label="Seleccionar Puesto Laboral:" label-for="input-2">
                        <v-select v-model="formRolInformacion.tipo_puesto_laboral_id" :options="tipo_puesto_laborales"
                          label="nombre" value="id" :reduce="(tipo_trabajadore) => tipo_trabajadore.id"
                          placeholder="Búsqueda por Tipo de Trabajador" :disabled="accionRol == 'Mostrar'"
                          class="mt-0 input" size="lg" style="border-radius:8px;" trim />
                        <div v-if="errors.rol.value" class="text-danger">
                          {{ errors.rol.message }}
                        </div>
                      </b-form-group>
                      <b-card title="Detalle del Trabajador" tag="article" class="mb-2">
                        <!--Trabajador -->
                        <b-form-group 
                          id="input-group-2" 
                          label="Tipo de Trabajador:"
                          label-for="input-2"
                        >
                          <v-select 
                            v-model="trabajador_detalle_form.primer_dato" 
                            value="trabajador_detalle_form.primer_dato"
                            label="nombre" 
                            placeholder="Búsqueda por Tipo de Trabajador" 
                            :options="tipo_trabajadores"
                            :reduce="(tipo_trabajador) => tipo_trabajador.codigo"
                            :disabled="accionRol == 'Mostrar'"
                            class="mt-0 input" 
                            size="lg" 
                            style="border-radius:8px;" 
                            trim 
                          />
                          <div v-if="errors.rol.value" class="text-danger">
                            {{ errors.rol.message }}
                          </div>
                        </b-form-group>

                        <!--Docente -->
                        <template v-if="trabajador_detalle_form.primer_dato==='docente'">
                          <b-form-group 
                            id="input-group-2" 
                            label="Tipo de Docente:"
                            label-for="input-2"
                          >
                            <v-select 
                              v-model="trabajador_detalle_form.segundo_dato"
                              value="trabajador_detalle_form.segundo_dato"
                              label="nombre"
                              placeholder="Búsqueda por Docente"
                              :options="tipo_docentes"
                              :reduce="(tipo_docente) => tipo_docente.codigo"
                              :disabled="accionRol == 'Mostrar'"
                              class="mt-0 input"
                              size="lg"
                              style="border-radius:8px;"
                              trim
                              @input="actualizarTercerDato"
                            />
                            <div v-if="errors.rol.value" class="text-danger">
                              {{ errors.rol.message }}
                            </div>
                          </b-form-group>
                          <!--Docente Nombrado-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='nombrado'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Categoria:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.categoria_id" 
                                :options="docente_nombrado_categorias"
                                label="concepto" 
                                :reduce="(docente_nombrado_categoria) => docente_nombrado_categoria.id"
                                placeholder="Búsqueda por Categorias" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                            <b-form-group 
                              id="input-group-2" 
                              label="Regimen:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.regimen_id" 
                                :options="docente_nombrado_regimenes"
                                label="concepto" 
                                :reduce="(docente_nombrado_regimen) => docente_nombrado_regimen.id"
                                placeholder="Búsqueda por Regimenes" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                          <!--Docente Contratado-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='contratado'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Modalidad:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.modalidad_id" 
                                :options="docente_contratado_modalidades"
                                label="concepto" 
                                :reduce="(docente_contratado_modalidad) => docente_contratado_modalidad.id"
                                placeholder="Búsqueda por Modalidad" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                            <b-form-group 
                              id="input-group-2" 
                              label="Clasificacion:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.clasificacion_id" 
                                :options="docente_contratado_clasificaciones"
                                label="concepto" 
                                :reduce="(docente_contratado_clasificacion) => docente_contratado_clasificacion.id"
                                placeholder="Búsqueda por Clasificacion" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                          <!--Docente Extraordinario-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='extraordinario'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Modalidad:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.modalidad_id" 
                                :options="docente_extraordinario_modalidades"
                                label="concepto" 
                                :reduce="(docente_extraordinario_modalidad) => docente_extraordinario_modalidad.id"
                                placeholder="Búsqueda por Modalidad" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                            <b-form-group 
                              id="input-group-2" 
                              label="Clasificacion:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.tiempo_id" 
                                :options="docente_extraordinario_tiempos"
                                label="concepto" 
                                :reduce="(docente_extraordinario_tiempo) => docente_extraordinario_tiempo.id"
                                placeholder="Búsqueda por Tiempo" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                        </template>
                        <!--Administrativo-->
                        <template v-if="trabajador_detalle_form.primer_dato==='administrativo'">
                          <b-form-group 
                            id="input-group-2" 
                            label="Tipo de Administrativo:"
                            label-for="input-2"
                          >
                            <v-select 
                              v-model="trabajador_detalle_form.segundo_dato"
                              value="trabajador_detalle_form.segundo_dato"
                              label="nombre"
                              placeholder="Búsqueda por Administrativo"
                              :options="tipo_administrativos"
                              :reduce="(tipo_administrativo) => tipo_administrativo.codigo"
                              :disabled="accionRol == 'Mostrar'"
                              class="mt-0 input"
                              size="lg"
                              style="border-radius:8px;"
                              trim
                              @input="actualizarTercerDato"
                            />
                            <div v-if="errors.rol.value" class="text-danger">
                              {{ errors.rol.message }}
                            </div>
                          </b-form-group>
                          <!--Administrativo Nombrado-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='nombrado'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Ingreso:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.ingreso_id" 
                                :options="administrativo_nombrado_ingresos"
                                label="concepto" 
                                :reduce="(administrativo_nombrado_ingreso) => administrativo_nombrado_ingreso.id"
                                placeholder="Búsqueda por Ingresos" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                            <b-form-group 
                              id="input-group-2" 
                              label="Grupo Ocupacional:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.grupo_ocupacional_id" 
                                :options="administrativo_nombrado_grupo_ocupacionales"
                                label="concepto" 
                                :reduce="(administrativo_nombrado_grupo_ocupacional) => administrativo_nombrado_grupo_ocupacional.id"
                                placeholder="Búsqueda por Grupo Ocupacional" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                            <b-form-group 
                              id="input-group-2" 
                              label="Nivel Remunerativo:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.nivel_remunerativo_id" 
                                :options="administrativo_nombrado_nivel_remunerativos"
                                label="concepto" 
                                :reduce="(administrativo_nombrado_nivel_remunerativo) => administrativo_nombrado_nivel_remunerativo.id"
                                placeholder="Búsqueda por Nivel Remunerativo" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                          <!--Administrativo CAS-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='cas'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Ingreso:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.ingreso_id" 
                                :options="administrativo_cas_ingresos"
                                label="concepto" 
                                :reduce="(administrativo_cas_ingreso) => administrativo_cas_ingreso.id"
                                placeholder="Búsqueda por Ingreso" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                          <!--Administrativo Plazo Fijo-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='plazo_fijo'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Ingreso:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.ingreso_id" 
                                :options="administrativo_plazo_fijo_ingresos"
                                label="concepto" 
                                :reduce="(administrativo_plazo_fijo_ingreso) => administrativo_plazo_fijo_ingreso.id"
                                placeholder="Búsqueda por Ingresos" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                            <b-form-group 
                              id="input-group-2" 
                              label="Grupo Ocupacional:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.grupo_ocupacional_id" 
                                :options="administrativo_plazo_fijo_grupo_ocupacionales"
                                label="concepto" 
                                :reduce="(administrativo_plazo_fijo_grupo_ocupacional) => administrativo_plazo_fijo_grupo_ocupacional.id"
                                placeholder="Búsqueda por Grupo Ocupacional" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                            <b-form-group 
                              id="input-group-2" 
                              label="Nivel Remunerativo:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.nivel_remunerativo_id" 
                                :options="administrativo_plazo_fijo_nivel_remunerativos"
                                label="concepto" 
                                :reduce="(administrativo_plazo_fijo_nivel_remunerativo) => administrativo_plazo_fijo_nivel_remunerativo.id"
                                placeholder="Búsqueda por Nivel Remunerativo" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                        </template>
                        <!--Otro-->
                        <template v-if="trabajador_detalle_form.primer_dato==='otro'">
                          <b-form-group 
                            id="input-group-2" 
                            label="Tipo :"
                            label-for="input-2"
                          >
                            <v-select 
                              v-model="trabajador_detalle_form.segundo_dato"
                              value="trabajador_detalle_form.segundo_dato"
                              label="nombre"
                              placeholder="Búsqueda"
                              :options="tipo_otros"
                              :reduce="(tipo_otro) => tipo_otro.codigo"
                              :disabled="accionRol == 'Mostrar'"
                              class="mt-0 input"
                              size="lg"
                              style="border-radius:8px;"
                              trim
                              @input="actualizarTercerDato"
                            />
                            <div v-if="errors.rol.value" class="text-danger">
                              {{ errors.rol.message }}
                            </div>
                          </b-form-group>
                          <!--Otro Jefe de Practica-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='jefe_practica'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Tiempo:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.tiempo_id" 
                                :options="otro_jefe_practica_tiempos"
                                label="concepto" 
                                :reduce="(otro_jefe_practica_tiempo) => otro_jefe_practica_tiempo.id"
                                placeholder="Búsqueda por Tiempo" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                          <!--Otro SNP-->
                          <template v-if="trabajador_detalle_form.segundo_dato==='snp'">
                            <b-form-group 
                              id="input-group-2" 
                              label="Ingreso:"
                              label-for="input-2"
                            >
                              <v-select 
                                v-model="trabajador_detalle_form.tercer_dato.ingreso_id" 
                                :options="otro_snp_ingresos"
                                label="concepto" 
                                :reduce="(otro_snp_ingreso) => otro_snp_ingreso.id"
                                placeholder="Búsqueda por Ingreso" 
                                :disabled="accionRol == 'Mostrar'"
                                class="mt-0 input" 
                                size="lg" 
                                style="border-radius:8px;" 
                                trim 
                              />
                              <div v-if="errors.rol.value" class="text-danger">
                                {{ errors.rol.message }}
                              </div>
                            </b-form-group>
                          </template>
                        </template>
                      </b-card>

                      <template v-if="trabajador_detalle_form.segundo_dato==='snp'">
                      <b-form-group id="input-group-2" label="Seleccionar Condicion del Trabajador:"
                        label-for="input-2">
                        <v-select v-model="formRolInformacion.condicion_trabajador_id"
                          :options="filterCondicionTrabajadores()" label="nombre" value="id"
                          :reduce="(categoria) => categoria.id" placeholder="Búsqueda por Condicion del trabajador"
                          :disabled="accionRol == 'Mostrar'" class="mt-0 input" size="lg" style="border-radius:8px;"
                          trim />
                        <div v-if="errors.rol.value" class="text-danger">
                          {{ errors.rol.message }}
                        </div>
                      </b-form-group>
                      <b-form-group id="input-group-2" label="Seleccionar Categoria del Trabajador:"
                        label-for="input-2">
                        <v-select v-model="formRolInformacion.categoria_trabajador_id"
                          :options="filterCategoriaTrabajadores()" label="nombre" value="id"
                          :reduce="(categoria) => categoria.id" placeholder="Búsqueda por Categoria del Trabajador"
                          :disabled="accionRol == 'Mostrar'" class="mt-0 input" size="lg" style="border-radius:8px;"
                          trim />
                        <div v-if="errors.rol.value" class="text-danger">
                          {{ errors.rol.message }}
                        </div>
                      </b-form-group>
                      </template>
                      <b-form-group id="input-group-2" label="Dependencia del Trabajador:" label-for="input-2">
                        <v-select v-model="formRolInformacion.dependencia_id" :options="dependenciasOrdenadas"
                          label="nombre" value="id" :reduce="(dependencia) => dependencia.id"
                          placeholder="Búsqueda por Dependencias" :disabled="accionRol == 'Mostrar'" class="mt-0 input"
                          size="lg" style="border-radius:8px;" trim />
                        <div v-if="errors.rol.value" class="text-danger">
                          {{ errors.rol.message }}
                        </div>
                      </b-form-group>

                      <b-form-group id="input-group-2" label="Ubicacion del Trabajador:" label-for="input-2">
                        <v-select v-model="formRolInformacion.ubicacion_id" :options="ubicaciones" label="nombre"
                          value="id" :reduce="(categoria) => categoria.id" placeholder="Búsqueda por Ubicacion"
                          :disabled="accionRol == 'Mostrar'" class="mt-0 input" size="lg" style="border-radius:8px;"
                          trim />
                        <div v-if="errors.rol.value" class="text-danger">
                          {{ errors.rol.message }}
                        </div>
                      </b-form-group>



                      <b-form-group id="input-group-2" v-slot="{ isJefe }">
                        <b-form-checkbox id="checkbox-1" v-model="formRolInformacion.es_jefe" name="checkbox-1"
                          value=true unchecked-value=false|null :disabled="accionRol == 'Mostrar'">
                          Es Jefe
                        </b-form-checkbox>
                      </b-form-group>

                      <b-form-group id="input-group-2" label="Ley de Ingreso Laboral" label-for="input-2">
                        <v-select v-model="formRolInformacion.documento_patrimonio_concepto"
                          :options="documento_patrimonio_concepto" label="descripcion" value="id"
                          :reduce="(categoria) => categoria.id" placeholder="Búsqueda documento patrimonio concepto"
                          :disabled="accionRol == 'Mostrar'" class="mt-0 input" size="lg" style="border-radius:8px;"
                          trim />
                        <div v-if="errors.rol.value" class="text-danger">
                          {{ errors.rol.message }}
                        </div>
                      </b-form-group>
                      <b-card title="Ubicacion Actual" tag="article" class="mb-2">
                        <div>
                          <b-row>
                            <b-col>
                              <b-form-group id="input-group-2" label="Ubicacion Actual del Trabajador:"
                                label-for="input-2">
                                <v-select v-model="formRolInformacion.ubicacion_id" :options="ubicaciones"
                                  label="nombre" value="id" :reduce="(categoria) => categoria.id"
                                  placeholder="Búsqueda por Ubicacion" :disabled="accionRol == 'Mostrar'"
                                  class="mt-0 input" size="lg" style="border-radius:8px;" trim />
                                <div v-if="errors.rol.value" class="text-danger">
                                  {{ errors.rol.message }}
                                </div>
                              </b-form-group>
                            </b-col>
                            <b-col>

                              <b-form-group id="input-group-2" label="Dependencia Actual del Trabajador:"
                                label-for="input-2">

                                <v-select v-model="formRolInformacion.dependencia_id" :options="dependenciasOrdenadas"
                                  label="nombre" value="id" :reduce="(dependencia) => dependencia.id"
                                  placeholder="Búsqueda por Dependencias" :disabled="accionRol == 'Mostrar'" class="mt-0 input"
                                  size="lg" style="border-radius:8px;" trim />
                                <div v-if="errors.rol.value" class="text-danger">
                                  {{ errors.rol.message }}
                                </div>
                              </b-form-group>
                            </b-col>
                          </b-row>
                        </div>
                        <div>
                          <b-button block v-b-toggle.ubicaciones variant="outline-secondary">Ver Ubicaciones</b-button>
                          <b-collapse id="ubicaciones">
                            <div class="card">
                              <div class="pr-1 mt-3 mr-3">
                                <inertia-link class="float-right btn btn-success"
                                  :href="route('escalafon.ubicacion_dependencia_historiales_create', rol_informacion_documento_legajo)">
                                  Nuevo
                                </inertia-link>
                              </div>
                              <div class="card-body">
                                <b-table ref="tbl_informacion" show-empty striped hover bordered small responsive stacked="md"
                                  :items="myProviderUbicaciones" :fields="fieldsUbicacion" :current-page="currentPage"
                                  :per-page="perPage" :filter="filter" :sort-by:sync="sortBy" :sort-desc:sync="sortDesc"
                                  :sort-direction="sortDirection" @filtered="onFiltered"
                                  empty-text="No hay legajos para mostrar"
                                  empty-filtered-text="No hay legajos que coincidan con su búsqueda.">
                                  <template v-slot:cell(ubicacion_id)="data">
                                    {{ getUbicacion(data.item.ubicacion_id) }}
                                  </template>
                                  <template v-slot:cell(dependencia_id)="data">
                                    {{ getDependencia(data.item.dependencia_id) }}
                                  </template>
                                  <template v-slot:cell(estado)="row">
                                    <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
                                    <b-badge v-else variant="secondary">Inactivo</b-badge>
                                  </template>
                                  <template v-slot:cell(acciones)="row">
                                    <inertia-link v-if="!row.item.deleted_at" class="btn btn-primary btn-sm"
                                      :href="route('escalafon.informacion_roles_show', row.item.id)">
                                      <b-icon icon="eye"></b-icon>
                                    </inertia-link>
                                    <b-button v-if="!row.item.deleted_at" variant="success" size="sm" title="Activar"
                                      @click="activarInformacionRoles(row.item)">
                                      <b-icon icon="power"></b-icon>
                                    </b-button>
                                    <b-button v-if="!row.item.deleted_at" variant="danger" size="sm" title="Eliminar"
                                      @click="eliminarHistorial(row.item)">
                                      <b-icon icon="trash"></b-icon>
                                    </b-button>
                                    <b-button v-else variant="success" size="sm" title="Restaurar"
                                      @click="restaurarHistorial(row.item)">
                                      <b-icon icon="check"></b-icon>
                                    </b-button>
                                  </template>
                                </b-table>
                                <b-row>
                                  <b-col offset-md="8" md="4" class="my-1">
                                    <b-pagination v-model="currentPage" :total-rows="totalRows" :per-page="perPage"
                                      align="fill" size="sm" class="my-0"></b-pagination>
                                  </b-col>
                                </b-row>
                              </div>
                            </div>
                          </b-collapse>
                        </div>
                      </b-card>

                      <b-button v-if="accionRol == 'Crear'" @click="registrar" variant="success">
                        Siguiente
                      </b-button>
                      <b-button v-if="accionRol == 'Mostrar'" @click="accionRol = 'Editar'" variant="warning">Editar
                      </b-button>
                      <b-button v-if="accionRol == 'Editar'" @click="actualizarRol" variant="success">
                        Actualizar
                      </b-button>
                    </b-form>
                  </b-tab>
                  <b-tab title="Detalles de Contratos" :disabled="tabInfo">
                    <div v-if="!tabInfo">
                      <div class="card">
                        <div class="pr-1 mt-3 mr-3">
                          <inertia-link class="float-right btn btn-success"
                            :href="route('escalafon.informacion_roles_create', rol_informacion_documento_legajo)">
                            Nuevo
                          </inertia-link>
                        </div>
                        <div class="card-body">
                          <b-alert show variant="success" v-if="$page.props.successMessage">
                            {{ $page.props.successMessage }}</b-alert>
                          <b-alert show variant="danger" v-if="$page.props.errorMessage">
                            {{ $page.props.errorMessage }}
                          </b-alert>
                          <b-row>
                            <b-col sm="12" md="4" lg="4" class="my-1">
                              <b-form-group label="Registros por página: " label-cols-sm="6" label-align-sm="right"
                                label-size="sm" label-for="perPageSelect" class="mb-0">
                                <b-form-select v-model="perPage" id="perPageSelect" size="sm" :options="pageOptions">
                                </b-form-select>
                              </b-form-group>
                            </b-col>
                            <b-col sm="12" offset-md="3" md="5" lg="5" class="my-1">
                              <b-form-group label="Buscar: " label-cols-sm="3" label-align-sm="right" label-size="sm"
                                label-for="filterInput" class="mb-0">
                                <b-input-group size="sm">
                                  <b-form-input v-model="filter" type="search" id="filterInput"
                                    placeholder="Escriba el texto a buscar..."></b-form-input>
                                  <b-input-group-append>
                                    <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
                                  </b-input-group-append>
                                </b-input-group>
                              </b-form-group>
                            </b-col>
                          </b-row>
                          <b-table ref="tbl_informacion" show-empty striped hover bordered small responsive stacked="md"
                            :items="myProviderInformacionRoles" :fields="fieldsInformacion" :current-page="currentPage"
                            :per-page="perPage" :filter="filter" :sort-by:sync="sortBy" :sort-desc:sync="sortDesc"
                            :sort-direction="sortDirection" @filtered="onFiltered"
                            empty-text="No hay legajos para mostrar"
                            empty-filtered-text="No hay legajos que coincidan con su búsqueda.">
                            <template v-slot:cell(tipo_periodo_id)="data">
                              {{ getTipoPeriodo(data.item.tipo_periodo_id) }}
                            </template>
                            <template v-slot:cell(estado)="row">
                              <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
                              <b-badge v-else variant="secondary">Inactivo</b-badge>
                            </template>
                            <template v-slot:cell(condicion)="row">
                              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                              <b-badge v-else variant="secondary">Inactivo</b-badge>
                            </template>
                            <template v-slot:cell(acciones)="row">
                              <inertia-link v-if="!row.item.deleted_at" class="btn btn-primary btn-sm"
                                :href="route('escalafon.informacion_roles_show', row.item.id)">
                                <b-icon icon="eye"></b-icon>
                              </inertia-link>
                              <b-button v-if="!row.item.deleted_at" variant="success" size="sm" title="Activar"
                                @click="activarInformacionRoles(row.item)">
                                <b-icon icon="power"></b-icon>
                              </b-button>
                              <b-button v-if="!row.item.deleted_at" variant="danger" size="sm" title="Eliminar"
                                @click="eliminarHistorial(row.item)">
                                <b-icon icon="trash"></b-icon>
                              </b-button>
                              <b-button v-else variant="success" size="sm" title="Restaurar"
                                @click="restaurarHistorial(row.item)">
                                <b-icon icon="check"></b-icon>
                              </b-button>
                            </template>
                          </b-table>
                          <b-row>
                            <b-col offset-md="8" md="4" class="my-1">
                              <b-pagination v-model="currentPage" :total-rows="totalRows" :per-page="perPage"
                                align="fill" size="sm" class="my-0"></b-pagination>
                            </b-col>
                          </b-row>
                        </div>
                      </div>
                    </div>
                  </b-tab>
                  <b-tab title="Detalles de Contratos" :disabled="tabInfo">
                    <div v-if="!tabInfo">
                      <div class="card">
                        <div class="pr-1 mt-3 mr-3">
                          <inertia-link class="float-right btn btn-success"
                            :href="route('escalafon.informacion_roles_create', rol_informacion_documento_legajo)">
                            Nuevo
                          </inertia-link>
                        </div>
                        <div class="card-body">
                          <b-alert show variant="success" v-if="$page.props.successMessage">
                            {{ $page.props.successMessage }}</b-alert>
                          <b-alert show variant="danger" v-if="$page.props.errorMessage">
                            {{ $page.props.errorMessage }}
                          </b-alert>
                          <b-row>
                            <b-col sm="12" md="4" lg="4" class="my-1">
                              <b-form-group label="Registros por página: " label-cols-sm="6" label-align-sm="right"
                                label-size="sm" label-for="perPageSelect" class="mb-0">
                                <b-form-select v-model="perPage" id="perPageSelect" size="sm" :options="pageOptions">
                                </b-form-select>
                              </b-form-group>
                            </b-col>
                            <b-col sm="12" offset-md="3" md="5" lg="5" class="my-1">
                              <b-form-group label="Buscar: " label-cols-sm="3" label-align-sm="right" label-size="sm"
                                label-for="filterInput" class="mb-0">
                                <b-input-group size="sm">
                                  <b-form-input v-model="filter" type="search" id="filterInput"
                                    placeholder="Escriba el texto a buscar..."></b-form-input>
                                  <b-input-group-append>
                                    <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
                                  </b-input-group-append>
                                </b-input-group>
                              </b-form-group>
                            </b-col>
                          </b-row>
                          <b-table ref="tbl_informacion" show-empty striped hover bordered small responsive stacked="md"
                            :items="myProviderInformacionRoles" :fields="fieldsInformacion" :current-page="currentPage"
                            :per-page="perPage" :filter="filter" :sort-by:sync="sortBy" :sort-desc:sync="sortDesc"
                            :sort-direction="sortDirection" @filtered="onFiltered"
                            empty-text="No hay legajos para mostrar"
                            empty-filtered-text="No hay legajos que coincidan con su búsqueda.">
                            <template v-slot:cell(tipo_periodo_id)="data">
                              {{ getTipoPeriodo(data.item.tipo_periodo_id) }}
                            </template>
                            <template v-slot:cell(estado)="row">
                              <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
                              <b-badge v-else variant="secondary">Inactivo</b-badge>
                            </template>
                            <template v-slot:cell(condicion)="row">
                              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                              <b-badge v-else variant="secondary">Inactivo</b-badge>
                            </template>
                            <template v-slot:cell(acciones)="row">
                              <inertia-link v-if="!row.item.deleted_at" class="btn btn-primary btn-sm"
                                :href="route('escalafon.informacion_roles_show', row.item.id)">
                                <b-icon icon="eye"></b-icon>
                              </inertia-link>
                              <b-button v-if="!row.item.deleted_at" variant="success" size="sm" title="Activar"
                                @click="activarInformacionRoles(row.item)">
                                <b-icon icon="power"></b-icon>
                              </b-button>
                              <b-button v-if="!row.item.deleted_at" variant="danger" size="sm" title="Eliminar"
                                @click="eliminarHistorial(row.item)">
                                <b-icon icon="trash"></b-icon>
                              </b-button>
                              <b-button v-else variant="success" size="sm" title="Restaurar"
                                @click="restaurarHistorial(row.item)">
                                <b-icon icon="check"></b-icon>
                              </b-button>
                            </template>
                          </b-table>
                          <b-row>
                            <b-col offset-md="8" md="4" class="my-1">
                              <b-pagination v-model="currentPage" :total-rows="totalRows" :per-page="perPage"
                                align="fill" size="sm" class="my-0"></b-pagination>
                            </b-col>
                          </b-row>
                        </div>
                      </div>
                    </div>
                  </b-tab>
                  <b-tab title="Eventos Laborales Por Contrato" :disabled="tabHistoriales">
                    <div class="card">
                      <div class="pr-1 mt-3 mr-3">
                        <inertia-link class="float-right btn btn-success" v-if="informacion_role"
                          :href="route('escalafon.historialinformacionrolcreate', informacion_role)">
                          Nuevo
                        </inertia-link>
                      </div>
                      <div class="card-body">
                        <b-alert show variant="success" v-if="$page.props.successMessage">
                          {{ $page.props.successMessage }}</b-alert>
                        <b-alert show variant="danger" v-if="$page.props.errorMessage">
                          {{ $page.props.errorMessage }}
                        </b-alert>
                        <b-row>
                          <b-col sm="12" md="4" lg="4" class="my-1">
                            <b-form-group label="Registros por página: " label-cols-sm="6" label-align-sm="right"
                              label-size="sm" label-for="perPageSelect" class="mb-0">
                              <b-form-select v-model="perPage" id="perPageSelect" size="sm" :options="pageOptions">
                              </b-form-select>
                            </b-form-group>
                          </b-col>
                        </b-row>
                        <b-card>
                          <b-row>
                            <b-col lg="6" class="my-1">
                              <b-form-group label="Tipo de Evento" label-for="sort-by-select" label-cols-sm="3"
                                label-align-sm="right" label-size="sm" class="mb-0" v-slot="{ ariaDescribedby }">
                                <v-select multiple v-model="temp_search_eventos.tipo_eventos" :options="tipo_periodos"
                                  :reduce="tipo_periodo => tipo_periodo.id" label="descripcion" />
                              </b-form-group>
                            </b-col>
                          </b-row>
                          <b-row>
                            <b-col lg="6" class="my-1">
                              <b-form-group label="fecha_inicio: " label-cols-sm="3" label-align-sm="right"
                                label-size="sm" label-for="filterInput" class="mb-0">
                                <b-input-group size="sm">
                                  <input type="date" v-model="temp_search_eventos.fecha_inicio" />
                                </b-input-group>
                              </b-form-group>
                            </b-col>
                            <b-col lg="6" class="my-1">
                              <b-form-group label="fecha_fin: " label-cols-sm="3" label-align-sm="right" label-size="sm"
                                label-for="filterInput" class="mb-0">
                                <b-input-group size="sm">
                                  <input type="date" v-model="temp_search_eventos.fecha_fin" />
                                </b-input-group>
                              </b-form-group>
                            </b-col>
                          </b-row>
                          <b-row class="my-4">
                            <b-col>
                              <div class="row justify-content-center ">
                                <b-button @click="buscarEventos">Buscar</b-button>
                              </div>
                            </b-col>
                            <b-col>
                              <div class="row justify-content-center ">
                                <b-button>Limpiar</b-button>
                              </div>
                            </b-col>
                            <b-col>
                              <div class="row justify-content-center ">
                                <b-button @click="exportExcel()">
                                  Descargar Excel
                                </b-button>
                                <download-excel :data="data" :fields="getFields()" ref="generator"
                                  :name="(name = getName())" style="display: none"> Descargar Excel</download-excel>
                              </div>
                            </b-col>
                          </b-row>
                        </b-card>
                        <b-table ref="tbl_eventos" show-empty striped hover bordered small responsive stacked="md"
                          :items="myProviderEventos" :fields="fieldsHistorial" :current-page="currentPage"
                          :per-page="perPage" :filter="search_eventos" :sort-by:sync="sortBy" :sort-desc:sync="sortDesc"
                          :sort-direction="sortDirection" @filtered="onFiltered"
                          empty-text="No hay legajos para mostrar"
                          empty-filtered-text="No hay legajos que coincidan con su búsqueda.">
                          <template v-slot:cell(tipo_periodo_id)="data">
                            {{ getTipoPeriodo(data.item.tipo_periodo_id) }}
                          </template>
                          <template v-slot:cell(condicion)="row">
                            <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                            <b-badge v-else variant="secondary">Inactivo</b-badge>
                          </template>
                          <template v-slot:cell(acciones)="row">
                            <b-button :href="showDocumentEspecific(row.item.documento_legajo)">
                              <b-icon icon="file-arrow-down-fill"></b-icon>
                            </b-button>
                            <inertia-link v-if="!row.item.deleted_at" class="btn btn-primary btn-sm"
                              :href="route('escalafon.historialinformacionrolshow', row.item.id)">
                              <b-icon icon="eye"></b-icon>
                            </inertia-link>
                            <b-button v-if="!row.item.deleted_at" variant="danger" size="sm" title="Eliminar"
                              @click="eliminarHistorial(row.item)">
                              <b-icon icon="trash"></b-icon>
                            </b-button>
                            <b-button v-else variant="success" size="sm" title="Restaurar"
                              @click="restaurarHistorial(row.item)">
                              <b-icon icon="check"></b-icon>
                            </b-button>
                          </template>
                        </b-table>
                        <b-table-simple hover small caption-top responsive>
                          <b-tfoot>
                            <b-tr>
                              <b-td colspan="7" variant="secondary" class="text-right">
                              </b-td>
                            </b-tr>
                          </b-tfoot>
                        </b-table-simple>
                        <b-row>
                          <b-col offset-md="8" md="4" class="my-1">
                            <b-pagination v-model="currentPage" :total-rows="totalRows" :per-page="perPage" align="fill"
                              size="sm" class="my-0"></b-pagination>
                          </b-col>
                        </b-row>
                      </div>
                    </div>
                  </b-tab>
                  <b-tab title="Ingresos" :disabled="tabHistoriales">
                    <div class="card">
                      <div class="pr-1 mt-3 mr-3">
                        <inertia-link class="float-right btn btn-success" v-if="informacion_role"
                          :href="route('escalafon.ingresoinformacionrolcreate', informacion_role)">
                          Nuevo
                        </inertia-link>
                      </div>
                      <div class="card-body">
                        <b-alert show variant="success" v-if="$page.props.successMessage">
                          {{ $page.props.successMessage }}</b-alert>
                        <b-alert show variant="danger" v-if="$page.props.errorMessage">
                          {{ $page.props.errorMessage }}
                        </b-alert>
                        <b-row>
                          <b-col sm="12" md="4" lg="4" class="my-1">
                            <b-form-group label="Registros por página: " label-cols-sm="6" label-align-sm="right"
                              label-size="sm" label-for="perPageSelect" class="mb-0">
                              <b-form-select v-model="perPage" id="perPageSelect" size="sm" :options="pageOptions">
                              </b-form-select>
                            </b-form-group>
                          </b-col>
                          <b-col sm="12" offset-md="3" md="5" lg="5" class="my-1">
                            <b-form-group label="Buscar: " label-cols-sm="3" label-align-sm="right" label-size="sm"
                              label-for="filterInput" class="mb-0">
                              <b-input-group size="sm">
                                <b-form-input v-model="filter" type="search" id="filterInput"
                                  placeholder="Escriba el texto a buscar..."></b-form-input>
                                <b-input-group-append>
                                  <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
                                </b-input-group-append>
                              </b-input-group>
                            </b-form-group>
                          </b-col>
                        </b-row>
                        <b-table ref="tbl_personas" show-empty striped hover bordered small responsive stacked="md"
                          :items="ingresos" :fields="fieldsIngreso" :current-page="currentPage" :per-page="perPage"
                          :filter="filter" :sort-by:sync="sortBy" :sort-desc:sync="sortDesc"
                          :sort-direction="sortDirection" @filtered="onFiltered"
                          empty-text="No hay legajos para mostrar"
                          empty-filtered-text="No hay legajos que coincidan con su búsqueda.">
                          <template v-slot:cell(tipo_ingreso_id)="data">
                            {{ data.item.tipo_ingreso.descripcion }}
                          </template>
                          <template v-slot:cell(condicion)="row">
                            <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                            <b-badge v-else variant="secondary">Inactivo</b-badge>
                          </template>
                          <template v-slot:cell(acciones)="row">
                            <inertia-link v-if="!row.item.deleted_at" class="btn btn-primary btn-sm"
                              :href="route('escalafon.ingresoinformacionrolshow', row.item.id)">
                              <b-icon icon="eye"></b-icon>
                            </inertia-link>
                            <b-button v-if="!row.item.deleted_at" variant="danger" size="sm" title="Eliminar"
                              @click="eliminarHistorial(row.item)">
                              <b-icon icon="trash"></b-icon>
                            </b-button>
                            <b-button v-else variant="success" size="sm" title="Restaurar"
                              @click="restaurarHistorial(row.item)">
                              <b-icon icon="check"></b-icon>
                            </b-button>
                          </template>
                        </b-table>
                        <b-row>
                          <b-col offset-md="8" md="4" class="my-1">
                            <b-pagination v-model="currentPage" :total-rows="totalRows" :per-page="perPage" align="fill"
                              size="sm" class="my-0"></b-pagination>
                          </b-col>
                        </b-row>
                      </div>
                    </div>
                  </b-tab>
                  <b-tab title="Planilla" :disabled="tabHistoriales">
                    <b-card-text>
                      <b-container fluid>
                        <b-alert variant="secondary" show>
                          <b-alert variant="light" show>
                            <!-- <b-alert show variant="success" v-if="$page.props.successMessage">
                                    {{ $page.props.successMessage }}</b-alert
                                  >
                                  <b-alert show variant="danger" v-if="$page.props.errorMessage">
                                    {{ $page.props.errorMessage }}
                                </b-alert> -->
                            <b-row>

                              <b-col cols="9" class="text-left">
                                <p style="margin-top:0.25rem;" class="text-left"><b>CONCEPTO: </b> <span
                                    v-if="documento_patrimonio_conceptos != null">{{
                                        documento_patrimonio_concepto_select.descripcion
                                    }}</span>
                                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                  <b>ENLACE: </b><span v-if="documento_patrimonio_conceptos != null">{{
                                      documento_patrimonio_concepto_select.enlace_documento
                                  }}</span>
                                </p>
                              </b-col>

                              <b-col cols="3" class="text-right">
                                <b-button pill size="sm" v-b-toggle="'collapse-2'" variant="success"
                                  class="text-center">
                                  <b-icon icon="plus-circle-fill" size="sm" variant="light"></b-icon>
                                  <b>Añadir a Lista</b>
                                </b-button>
                              </b-col>
                            </b-row>
                            <b-row>
                              <b-col class="pb-0">
                                <b-collapse id="collapse-2">
                                  <b-card border-variant="dark" header-border-variant="dark"
                                    header="Concepto Patrimonio a Añadir" header-text-variant="white"
                                    header-tag="header" header-bg-variant="darkred" body-bg-variant="light"
                                    body-border-variant="dark" body-text-variant="dark" align="left">
                                    <b-card-text>
                                      <!-- Lorem ipsum dolor sit amet, consectetur adipiscing elit. -->
                                      <b-row class="pb-0">
                                        <!-- <b-col>
                                          <b-form-group label="Concepto:"
                                            label-size="sm"
                                            >
                                                <b-form-input
                                                size="sm"
                                                :disabled="accion == 'Mostrar'"
                                                v-model="patrimonioForm.descripcion"
                                                placeholder="Ingrese concepto"
                                                type="text"
                                                required
                                                autocomplete="off"
                                                trim
                                                ></b-form-input>
                                            </b-form-group>
                                        </b-col>
                                        <b-col>
                                          <b-form-group label="Monto:"
                                            label-size="sm"
                                            >
                                                <b-form-input
                                                size="sm"
                                                :disabled="accion == 'Mostrar'"
                                                v-model="patrimonioForm.monto"
                                                placeholder="Ingrese monto"
                                                type="text"
                                                required
                                                autocomplete="off"
                                                trim
                                                ></b-form-input>
                                            </b-form-group>
                                        </b-col>
                                        <b-col>
                                          <b-form-group label="Razon:"
                                            label-size="sm"
                                            >
                                                <b-form-input
                                                size="sm"
                                                :disabled="accion == 'Mostrar'"
                                                v-model="patrimonioForm.razon"
                                                placeholder="Ingrese razón"
                                                type="text"
                                                required
                                                autocomplete="off"
                                                trim
                                                ></b-form-input>
                                            </b-form-group>
                                        </b-col> -->
                                        <b-col>
                                          <b-form-group label-size="sm" label="Documento Patrimonio Concepto:"
                                            invalid-feedback="Seleccione Documento Patrimonio Concepto">
                                            <v-select background-color="#FFFFFF"
                                              v-model="patrimonioForm.documento_patrimonio_concepto"
                                              :options="documento_patrimonio_concepto_planillas" label="descripcion"
                                              value="id" :reduce="(categoria) => categoria.id"
                                              placeholder="Búsqueda documento patrimonio concepto" class="mt-0 input"
                                              size="lg" style="border-radius:8px;" trim />
                                            <div v-if="errors.rol.value" class="text-danger">
                                              {{ errors.rol.message }}
                                            </div>
                                          </b-form-group>
                                        </b-col>
                                      </b-row>
                                      <!-- <hr> -->
                                      <b-row class="text-center pt-0">
                                        <b-col>
                                          <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger"
                                            @click="limpiar" squared>Limpiar</b-button>
                                          <b-button v-if="accion == 'Crear'" @click="registrarPlanilla()"
                                            variant="success" squared>
                                            Registrar
                                          </b-button>
                                          <b-button v-if="accion == 'Mostrar'" @click="accion = 'Editar'"
                                            variant="warning" squared>Editar</b-button>
                                          <b-button v-if="accion == 'Editar'" @click="validar()" variant="success"
                                            squared>
                                            Actualizar</b-button>
                                        </b-col>
                                      </b-row>
                                    </b-card-text>
                                  </b-card>
                                </b-collapse>
                              </b-col>
                            </b-row>
                            <b-table class="pt-0" style="margin-top: -2rem; !important" ref="tbl_concepto_ley"
                              head-variant="dark" table-variant="light" borderless bordered outlined fixed hover small
                              show-empty striped responsive stacked="md" :items="this.lista_patrimonio_concepto"
                              :fields="fields" :current-page="currentPage" :per-page="perPage" :filter="filter"
                              :sort-by:sync="sortBy" :sort-desc:sync="sortDesc" :sort-direction="sortDirection"
                              @filtered="onFiltered" empty-text="No hay conceptos para mostrar"
                              empty-filtered-text="No hay legajos que coincidan con su búsqueda.">
                              <template v-slot:custom-foot>
                                <tr>
                                  <td></td>
                                  <td class="bg-dark text-white">
                                    <b>TOTAL:</b>
                                  </td>
                                  <td class="bg-light text-dark"> S/.
                                    {{ monto_pago_total.toFixed(2) }}
                                  </td>
                                </tr>
                              </template>
                              <template v-slot:cell(acciones)="row">
                                <b-button v-if="!row.item.flag" variant="danger" size="sm" title="Eliminar"
                                  @click="eliminarLey(row.item)">
                                  <b-icon icon="trash"></b-icon>
                                </b-button>
                                <!-- <b-button
                                  v-else
                                  variant="success"
                                  size="sm"
                                  title="Restaurar"
                                  @click="restaurarLey(row.item)"
                                >
                                  <b-icon icon="check"></b-icon>
                              </b-button> -->
                              </template>
                            </b-table>
                          </b-alert>
                        </b-alert>
                      </b-container>
                    </b-card-text>
                  </b-tab>
                </b-tabs>
              </b-card>
            </div>
          </div>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import JsonExcel from "vue-json-excel";

export default {
  name: "ubigeos.mostrar",
  props: [
    'tipo_trabajadores',
    'tipo_docentes',
    'tipo_administrativos',
    "roles",
    "rol_usuarios",
    "persona",
    "rol_informacion_documento_legajo",
    "cargo_laborales",
    "tipo_categorias",
    "tipo_puesto_laborales",
    "informacion_role",
    'historiales',
    'ingresos',
    'reconocimientos',
    'tipo_periodos',
    'condicion_trabajadores',
    'categoria_trabajadores',
    'dependencias',
    'ubicaciones',
    'ley_ingresos',
    'tipo_reconocimientos',
    'documento_patrimonio_concepto',
    'patrimonio_concepto',
    'documento_patrimonio_concepto_select',
    "patrimonio_concepto_informacion_rol",
    "patrimonio_concepto",
    "lista_patrimonio_concepto",
    "documento_patrimonio_conceptos",
    "tipo_movimiento",
    "documento_patrimonio_concepto_planillas",
    "docente_nombrado_categorias",
    "docente_nombrado_regimenes",
    "docente_contratado_modalidades",
    "docente_contratado_clasificaciones",
    "docente_extraordinario_modalidades",
    "docente_extraordinario_tiempos",
    "administrativo_nombrado_ingresos",
    "administrativo_nombrado_grupo_ocupacionales",
    "administrativo_nombrado_nivel_remunerativos",
    "administrativo_cas_ingresos",
    "administrativo_plazo_fijo_ingresos",
    "administrativo_plazo_fijo_grupo_ocupacionales",
    "administrativo_plazo_fijo_nivel_remunerativos",
    "otro_jefe_practica_tiempos",
    "otro_snp_ingresos"
  ],
  components: {
    AdminLayout,
    downloadExcel: JsonExcel
  },
  data() {
    return {
      accion: "",
      itemsUbicacion: [
        { nro: 1, ubicacion: 'casa verde', dependencia: 'ouis', fecha_inicio: "", fecha_fin: "", estado: true},
        { nro: 2, ubicacion: 'escalafon', dependencia: 'ouis', fecha_inicio: "", fecha_fin: "", estado: false},
        { nro: 3, ubicacion: 'rectorado', dependencia: 'ouis', fecha_inicio: "", fecha_fin: "", estado: false},
        { nro: 4, ubicacion: 'bliblioteca', dependencia: 'ouis', fecha_inicio: "", fecha_fin: "", estado: false},
      ],
      patrimonioForm: {
        id: null,
        // descripcion: null,
        // monto: null,
        // razon: null,
        rol_informacion_documento_legajo_id: null,
        documento_patrimonio_concepto: null,
        select_id: null,
        seleccionado_descripcion: null,
      },
      fields: [
        {
          key: 'id',
          label: 'ID',
          sortable: true,
          class: "text-center",
        },
        {
          key: 'descripcion',
          label: 'DESCRIPCIÓN',
          sortable: true,
          class: "text-center",
        },
        {
          key: 'monto',
          formatter: value => {
            return `S/. ${value}`;
          },
          label: 'MONTO',
          sortable: true,
          class: "text-center",
        },
        {
          key: 'razon',
          label: 'Multiplicador',
          sortable: true,
          class: "text-center",
        },
        {
          key: 'tipo_movimiento_id',
          formatter: value => {
            return (value == 1) ? 'EGRESO' : 'INGRESO';
          },
          label: 'TIPO MOVIMIENTO',
          sortable: true,
          class: "text-center",
        },
        { key: "acciones", label: "ACCIONES", class: "text-center" },
      ],
      roleUpdatelist: [],
      data: [],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 15,
      pageOptions: [30, 50, 100],
      sortBy: null,
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      estados: [
        {
          key: 'A',
          name: 'Activo'
        },
        {
          key: 'I',
          name: 'Inactivo'
        },
        {
          key: 'R',
          name: 'Retirado'
        },
        {
          key: 'C',
          name: 'Cese'
        },
      ],
      fieldsInformacion: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "horas_semanales",
          label: "Horas Semanales",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_inicio",
          label: "Fecha Inicio",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_fin",
          label: "Fecha Fin",
          class: "text-center",
          sortable: true,
        },
        {
          key: "observacion",
          label: "Observacion",
          class: "text-center",
          sortable: true,
        },
        {
          key: "estado",
          label: "Estado",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      fieldsReconocimiento: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "tipo_reconocimiento_id",
          label: "Tipo Reconocimientos",
          class: "text-center",
          sortable: true,
        },
        {
          key: "tiempo_efectivo",
          label: "Tiempo Efectivo",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha",
          label: "Fecha",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      fieldsHistorial: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "tipo_periodo_id",
          label: "Tipo Evento",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_inicio",
          label: "Fecha de Inicio",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_fin",
          label: "Fecha de Finalizacion",
          class: "text-center",
          sortable: true,
        },
        {
          key: "day_count",
          label: "Dias conteo",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      fieldsIngreso: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "descripcion",
          label: "Descripcion",
          class: "text-center",
          sortable: true,
        },
        {
          key: "monto",
          label: "Monto S/.",
          class: "text-center",
          sortable: true,
        },
        {
          key: "tipo_ingreso_id",
          label: "Tipo de Ingreso",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      fieldsUbicacion: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "dependencia_id",
          label: "Dependencia",
          class: "text-center",
          sortable: true,
        },
        {
          key: "ubicacion_id",
          label: "Ubicacion",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_inicio",
          label: "Fecha Inicio",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_fin",
          label: "Fecha Fin",
          class: "text-center",
          sortable: true,
        },
        {
          key: "estado",
          label: "Estado",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 15,
      pageOptions: [30, 50, 100],
      sortBy: null,
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      tabIndex: 0,
      accion: "",
      accionRol: "",
      accionInfo: "",
      formUbicacionActualizar: {
        ubicacion_id: null,
        dependencia_id: null,
        fecha_inicio: null,
        fecha_fin: null,
        fecha_fin_estado: false
      },

      formRolInformacion: {
        estado: 'A'
      },
      formInformacionRol: {
      },
      ubigeost: [],
      tabState: true,
      tabRol: false,
      tabInfo: true,
      tabHistoriales: false,
      tabReconocimientos: false,
      errors: {
        rol: {
          message: 'No se asigno ningun rol',
          value: false,
        },
        codigo: {
          message: 'No se asigno ningun Codigo',
          value: false,
        },
        horas: {
          message: 'No se asigno ninguna Hora',
          value: false,
        },
        cargo: {
          message: 'No se asigno ningun Cargo',
          value: false,
        },
        categoria: {
          message: 'No se asigno ningun Categoria',
          value: false,
        },
        observacion: {
          message: 'No se asigno ningun Observacion',
          value: false,
        }
      },
      rolesfiltrado: [],
      roltitulo: '',
      regimenes: [
        {
          id: 1,
          descripcion: "Docente 1"
        },
        {
          id: 2,
          descripcion: "Docente 2"
        },
        {
          id: 3,
          descripcion: "Docente 3"
        },
      ],
      categorias: [
        {
          id: 1,
          name: "administrativo"
        },
        {
          id: 2,
          name: "docente"
        },
      ],
      monto_pago_total: 0,
      dependenciasOrdenadas: [],
      temp_search_eventos: {
        tipo_eventos: [],
        fecha_inicio: "",
        fecha_fin: ""
      },
      search_eventos: {
        tipo_eventos: [],
        fecha_inicio: "",
        fecha_fin: ""
      },
      trabajador_detalle_form: {
        primer_dato: null,
        segundo_dato: null,
        tercer_dato: null

      },
    };
  },
  beforeUpdate() {
    this.accion = "Crear";
    // if(this.lista_patrimonio_concepto.length>0){
    //   for(let i of this.lista_patrimonio_concepto){
    //     if(i.razon == -1){
    //       this.monto_pago_total -= Number(i.monto);
    //     }
    //     if(i.razon == 1){
    //       this.monto_pago_total += Number(i.monto);
    //     }
    //   }
    // }
  },
  created() {
    // console.log("documento_patrimonio_concepto_planillas",this.documento_patrimonio_concepto_planillas);
    // console.log("documento_patrimonio_concepto_select",this.documento_patrimonio_concepto_select);
    // console.log("patrimonio_concepto_informacion_rol",this.patrimonio_concepto_informacion_rol);
    // console.log("patrimonio_concepto",this.patrimonio_concepto);
    // console.log("patrimonio_concepto",this.patrimonio_concepto);
    // console.log("lista_patrimonio_concepto",this.lista_patrimonio_concepto);
    // console.log("documento_patrimonio_conceptos",this.documento_patrimonio_conceptos);
    //console.log("categorias",this.categoria_trabajadores);
    //console.log("dependencias",this.dependencias);
    console.log("tipo_puesto_laborales", this.tipo_puesto_laborales);

    this.dependenciasOrdenadas = this.ordenarDependencias();
    //console.log(this.dependenciasOrdenadas);
    this.rolesfiltrado = this.roles.filter((rol) => rol.tipo_rol_id === null);

    //console.log("rol filtrado", this.rolesfiltrado);
    //console.log("rol informacion documento legajo", this.rol_informacion_documento_legajo);
    //console.log("rol informacion documento legajo", this.rol_informacion_documento_legajo.id);
    //console.log("informacion_role", this.informacion_role);
    //console.log("rol_ususarios", this.roles);
    //console.log("cargo_laboral_id", this.cargo_laborales);
    //console.log("tipo_categorias", this.tipo_categorias);
    //console.log("person", this.persona);
    //console.log("accion rol",this.rol_informacion_documento_legajo);

    console.log("patrimonio concepto", this.lista_patrimonio_concepto);
    if (this.lista_patrimonio_concepto) {
      if (this.lista_patrimonio_concepto.length > 0) {
        this.calcularMonto(this.lista_patrimonio_concepto);
      }
    }


    if (this.$page.props.successMessage) {
      this.tabIndex++;
      //console.log("data", this.$page.props);
    }
    if (!this.rol_informacion_documento_legajo || !this.rol_informacion_documento_legajo.id) {
      this.accionRol = "Crear";
      console.log("creacion", this.accionRol);
      this.accionInfo = "Crear";
      this.formRolInformacion = {
        tipo_trabajador: { nombte: "ninguno" },
        condicion_trabajador: { nombte: "ninguno" },
        categoria_trabajador: { nombte: "ninguno" },
        dependencia: { nombte: "ninguno" },
        ubicacion: { nombte: "ninguno" },
        persona_id: this.persona.id,
        tipo_trabajador_id: null,
        tipo_puesto_laboral_id: null,
        condicion_trabajador_id: null,
        categoria_trabajador_id: null,
        dependencia_id: null,
        ubicacion_id: null,
        documento_patrimonio_concepto: null,
        es_jefe: false,
        estado: 'A'
      };
      this.formInformacionRol = {
      }
      this.tabRol = false;
      this.tabInfo = true;
      this.tabHistoriales = true;
      this.tabReconocimientos = true;
    }
    else {
      //console.log("si existe el puesto");
      console.log(this.documento_patrimonio_concepto);
      this.formRolInformacion = {
        ...this.rol_informacion_documento_legajo,
        id: this.rol_informacion_documento_legajo.id,
        codigo: this.rol_informacion_documento_legajo.codigo,
        estado: this.rol_informacion_documento_legajo.estado,
        persona_id: this.rol_informacion_documento_legajo.persona_id,
        tipo_trabajador_id: this.rol_informacion_documento_legajo.tipo_trabajador_id,
        tipo_puesto_laboral_id: this.rol_informacion_documento_legajo.tipo_puesto_laboral_id,
        condicion_trabajador_id: this.rol_informacion_documento_legajo.condicion_trabajador_id,
        categoria_trabajador_id: this.rol_informacion_documento_legajo.categoria_trabajador_id,
        dependencia_id: this.rol_informacion_documento_legajo.dependencia_id,
        ubicacion_id: this.rol_informacion_documento_legajo.ubicacion_id,
        es_jefe: this.rol_informacion_documento_legajo.es_jefe,
        documento_patrimonio_concepto: this.documento_patrimonio_concepto_select,
      };
      this.formInformacionRol = {};
      this.accionRol = "Mostrar";
      //console.log("formRolInformacion", this.informacion_role);
      if (!this.informacion_role) {
        this.tabRol = false;
        this.tabInfo = false;
        this.tabHistoriales = true;
        this.tabReconocimientos = true;
        this.formInformacionRol = {
          ...this.formInformacionRol,
          rol_informacion_documento_legajo_id: this.rol_informacion_documento_legajo.id,
          estado: 'A',
        };
        this.accionInfo = "Crear";
      }
      else {
        this.formInformacionRol = {
          horas_semanales: this.informacion_role.horas_semanales,
          fecha_inicio: this.informacion_role.fecha_inicio,
          fecha_fin: this.informacion_role.fecha_fin,
          observacion: this.informacion_role.observacion,
          rol_informacion_documento_legajo_id: this.informacion_role.rol_informacion_documento_legajo_id
        };
        this.accionInfo = "Mostrar";
        this.tabRol = false
        this.tabInfo = false
      }
    }
    //console.log("acction", this.accion);
    //debugger;
  },
  computed: {
    actualizarDrop(valor) {
      this.documento_patrimonio_concepto_planillas = valor;
    },
  },
  methods: {
    actualizarTercerDato(){
      const primer_dato = this.trabajador_detalle_form.primer_dato;
      const segundo_dato = this.trabajador_detalle_form.segundo_dato;
      if(primer_dato === 'docente'){
        switch (segundo_dato){
          case 'nombrado':
            this.trabajador_detalle_form.tercer_dato = {
              categoria_id: null,
              regimen_id: null,
            };
            break;
          case 'contratado':
            this.trabajador_detalle_form.tercer_dato = {
              modalidad_id: null,
              clasificacion_id: null,
            };
            break;
          case 'extraordinario':
            this.trabajador_detalle_form.tercer_dato = {
              modalidad_id: null,
              tiempo_id: null,
            };
            break;
          default:
            break;
        }
      }
      if(primer_dato === 'administrativo'){
        switch (segundo_dato){
          case 'nombrado':
            this.trabajador_detalle_form.tercer_dato = {
              ingreso_id: null,
              grupo_ocupacional_id: null,
              nivel_remunerativo_id: null,
            };
            break;
          case 'cas':
            this.trabajador_detalle_form.tercer_dato = {
              ingreso_id: null,
            };
            break;
          case 'plazo_fijo':
            this.trabajador_detalle_form.tercer_dato = {
              ingreso_id: null,
              grupo_ocupacional_id: null,
              nivel_remunerativo_id: null,
            };
            break;
          default:
            break;
        }
      }
      if(primer_dato === 'otro'){
        switch (segundo_dato){
          case 'jefe_practica':
            this.trabajador_detalle_form.tercer_dato = {
              tiempo_id: null,
            };
            break;
          case 'snp':
            this.trabajador_detalle_form.tercer_dato = {
              ingreso_id: null,
            };
            break;
          default:
            break;
        }
      }
    },
    getName() {
      return (
        "historial.xls"
      );
    },
    getFields() {
      var fieldsHistorial = {
        id: "id",
        tipo_periodo_id: "tipo_periodo.descripcion",
        fecha_inicio: "fecha_inicio",
        fecha_fin: "fecha_fin",
        day_count: "day_count",
      };
      return fieldsHistorial;
    },
    exportExcel() {
      if (this.data.length > 0) {
        this.$refs.generator.generate();
      } else {
        alert("No existen filas para generar el excel");
      }
    },
    calcularMonto(lista_patrimonio_concepto) {
      this.monto_pago_total = 0;
      for (let i of lista_patrimonio_concepto) {
        if (i.razon == -1) {
          this.monto_pago_total -= Number(i.monto);
        }
        if (i.razon == 1) {
          this.monto_pago_total += Number(i.monto);
        }
      }
    },
    limpiar() { },
    validar() { },
    registrarPlanilla() {
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      //this.patrimonio_concepto_informacion_rol
      this.patrimonioForm.rol_informacion_documento_legajo_id = this.patrimonio_concepto_informacion_rol.rol_informacion_documento_legajo_id;
      this.patrimonioForm.select_id = this.documento_patrimonio_concepto_select
      // this.patrimonioForm.documento_patrimonio_concepto

      const json = JSON.stringify(this.patrimonioForm);

      formData.append("patrimonioForm", json);
      axios
        .post("escalafon/rol_informacion_documento_legajo_patrimonio_concepto_create", formData, config)
        .then((response) => {
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.lista_patrimonio_concepto = response.data.lista_patrimonio_concepto;
          this.documento_patrimonio_concepto_planillas = response.data.documento_patrimonio_concepto_planillas;
          this.patrimonioForm.documento_patrimonio_concepto = 0;
          this.calcularMonto(this.lista_patrimonio_concepto);
          this.refreshTable();
        })
        .catch((error) => {
          console.log("Error:" + error);
        });
    },
    async eliminarLey(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar", {
          title: "Desactivar concepto ley",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            // axios.delete('escalafon/leyes/'+item.id,{_method: 'delete'})
            // this.$inertia.delete(route("escalafon.leyes.destroyley", [item.id]));
            let formData = new FormData();
            const json = JSON.stringify(this.documento_patrimonio_concepto_planillas);
            formData.append("listaDocPatriConcepto", json);
            console.log("lista drop", this.documento_patrimonio_concepto_planillas);

            axios
              .post(route("escalafon.rol_informacion_documento_legajo_patrimonio_concepto_lista", item.id), formData)
              .then((response) => {

                this.lista_patrimonio_concepto = response.data.lista_patrimonio_concepto;
                this.documento_patrimonio_concepto_planillas.length = 0;
                console.log("Arreglo", this.documento_patrimonio_concepto_planillas);
                console.log("Arreglo 2 ", response.data.documento_patrimonio_seleccion_actual);
                this.documento_patrimonio_concepto_planillas = response.data.documento_patrimonio_seleccion_actual;
                console.log("Arreglo 3 ", this.documento_patrimonio_concepto_planillas);
                console.log("selector", response.data.documento_patrimonio_seleccion_actual);
                console.log("Lista", this.documento_patrimonio_concepto_planillas);

                // response.data.documento_patrimonio_seleccion_actual.forEach(element2 => {
                //      let nuevo = this.documento_patrimonio_concepto_planillas.find(element => element.id == element2.id);
                //      if(!nuevo){
                //       this.documento_patrimonio_concepto_planillas.push(element2);
                //      }
                // });
                // this.documento_patrimonio_concepto_planillas.push(response.data.documento_patrimonio_seleccion_actual);
                this.calcularMonto(this.lista_patrimonio_concepto);
                // this.calcularMonto(response.data.lista_patrimonio_concepto); 
              })
              .catch((error) => {
                console.log(error);
              })

            // this.refreshTable();
            // console.log("este es",this.$page.props.listaPatrimonio);
            // this.calcularMonto(this.$page.props.listaPatrimonio);
          }
        });
    },
    async restaurarLey(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este Legajo?", {
          title: "Restaurar Legajo",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("escalafon.legajos.restore", [item.id]));
            this.refreshTable();
          }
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
    refreshTableEventos() {
      this.$refs.tbl_eventos.refresh();
    },
    refreshTableInformacionRoles() {
      this.$refs.tbl_informacion.refresh();
    },
    refreshTable() {
      this.$refs.tbl_concepto_ley.refresh();
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    myProvider(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/patrimonio_concept_info_rol${params}`);

      return promise.then((response) => {
        const tipo_periodos = response.data.data;
        this.totalRows = response.data.total;
        return tipo_periodos || [];
      });
    },
    buscarEventos() {
      this.search_eventos.fecha_inicio = this.temp_search_eventos.fecha_inicio;
      this.search_eventos.fecha_fin = this.temp_search_eventos.fecha_fin;
      this.search_eventos.tipo_eventos = this.temp_search_eventos.tipo_eventos;
    },
    myProviderEventos(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage + "&informacion_rol=" + this.informacion_role.id;

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      if (ctx.filter.tipo_eventos !== [] && ctx.filter.tipo_eventos !== null) {
        params += "&tipo_eventos=" + ctx.filter.tipo_eventos.toString();
      }

      if (ctx.filter.fecha_inicio !== "" && ctx.filter.fecha_inicio !== null) {
        params += "&fecha_inicio=" + ctx.filter.fecha_inicio;
      }

      if (ctx.filter.fecha_fin !== "" && ctx.filter.fecha_fin !== null) {
        params += "&fecha_fin=" + ctx.filter.fecha_fin;
      }


      const promise = axios.get(`escalafon/historiales${params}`);

      return promise.then((response) => {
        const tipo_periodos = response.data;
        this.data = response.data;
        return tipo_periodos || [];
      });
    },
    myProviderInformacionRoles(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage + "&rol=" + this.formRolInformacion.id;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/informacion_roles${params}`);

      return promise.then((response) => {
        const tipo_periodos = response.data.data;
        this.totalRows = response.data.total;
        return tipo_periodos || [];
      });
    },

    myProviderUbicaciones(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage 
      + "&rol_informacion_documento_legajo_id=" + this.rol_informacion_documento_legajo.id;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/ubicacion_dependencia_historiales${params}`);

      return promise.then((response) => {
        const tipo_periodos = response.data.data;
        this.totalRows = response.data.total;
        return tipo_periodos || [];
      });
    },

    ordenarDependencias() {
      let dependenciasRes = [];
      const dependenciasTemp = this.dependencias.filter(element => element.parent_id === null);
      for (let i = 0; i < dependenciasTemp.length; i++) {
        dependenciasTemp[i].nombre = `${i + 1}. ${dependenciasTemp[i].nombre}`;
        dependenciasRes.push(dependenciasTemp[i]);
        let dependenciast = this.dependencias.filter(element => element.parent_id === dependenciasTemp[i].id);
        dependenciast.length !== 0 ? this.dependenciasAnidadas(`${i + 1}.`, dependenciasRes, dependenciast) : null;
      }
      return dependenciasRes;
      //return this.dependencias;
    },

    dependenciasAnidadas(orden, dependenciasRes, dependenciast) {
      //debugger;
      for (let j = 0; j < dependenciast.length; j++) {
        dependenciast[j].nombre = `${orden}${j + 1}. ${dependenciast[j].nombre}`;
        dependenciasRes.push(dependenciast[j]);
        let dependenciasTemp = this.dependencias.filter(element => element.parent_id === dependenciast[j].id);
        dependenciasTemp.length !== 0 ? this.dependenciasAnidadas(`${orden}${j + 1}.`, dependenciasRes, dependenciasTemp) : null;
      }
    },

    filterCondicionTrabajadores() {
      return this.condicion_trabajadores.filter(condicion_trabajadore => condicion_trabajadore.tipo_trabajador_id === this.formRolInformacion.tipo_trabajador_id);
      //const item = this.tipo_reconocimientos.find(element => element.id === tipo_reconocimiento_id);
      //return typeof(item) === 'undefined' ? "": item.descripcion;
    },
    filterCategoriaTrabajadores() {
      return this.categoria_trabajadores.filter(categoria_trabajadore => categoria_trabajadore.condicion_trabajador_id === this.formRolInformacion.condicion_trabajador_id);
      //const item = this.tipo_reconocimientos.find(element => element.id === tipo_reconocimiento_id);
      //return typeof(item) === 'undefined' ? "": item.descripcion;
    },
    getTipoReconocimiento(tipo_reconocimiento_id) {
      const item = this.tipo_reconocimientos.find(element => element.id === tipo_reconocimiento_id);
      return typeof (item) === 'undefined' ? "" : item.descripcion;
    },
    getTipoPeriodo(tipo_periodo_id) {
      const item = this.tipo_periodos.find(element => element.id === tipo_periodo_id);
      return typeof (item) === 'undefined' ? "" : item.descripcion;
    },
    getDependencia(dependencia_id) {
      return 'dependencia';
    },
    getUbicacion(ubicacion_id) {
      return 'ubicacion';
    },
    rolTitulo(id) {
      if (!id) {
        return '';
      }
      //console.log("filtereddd",this.rolesfiltrado.find((rol)=>rol.id===id));
      return this.rolesfiltrado.find((rol) => rol.id === id).name;
    },
    rolTab() {
      //console.log("data", this.$page.props);
      if (this.accionRol === "Mostrar" || this.accionRol === "Editar") {
        this.tabRol = false;
      }
    },
    informacionTab() {
      if (this.accionInfo === "Mostrar" || this.accionInfo === "Editar") {
        this.tabInfo = false;
      }
      //console.log("data", this.$page.props);
    },
    formatter(value) {
      return value.toUpperCase();
    },
    formatternumber(value) {
      return this.formatter(value).substring(0, 3);
    },
    formatter3(value) {
      return this.formatter(value).substring(0, 3);
    },
    formatter2(value) {
      return this.formatter(value).substring(0, 2);
    },
    formatter6(value) {
      return this.formatter(value).substring(0, 6);
    },
    formatter12(value) {
      return this.formatter(value).substring(0, 12);
    },
    async registrar() {
      //console.log('rol informacion',this.formRolInformacion);
      //console.log(!!this.formRolInformacion.rol_id);
      if (!this.formRolInformacion.codigo) {
        this.errors.codigo.value = true;
        return;
      }
      console.log(this.trabajador_detalle_form);
      await this.$inertia.post(route("escalafon.rolstore"), {
        ...this.formRolInformacion,
        ...this.trabajador_detalle_form
      });
      this.formRolInformacion = this.$page.props.successMessage.rol_informacion_documento_legajo;
      this.tabRol = true;
      this.rol_informacion_documento_legajo = this.$page.props.successMessage.rol_informacion_documento_legajo;
      this.tabRol = true;
      this.tabInfo = false;
    },
    async registrarInformacionRol() {
      //console.log('form', this.formInformacionRol);
      if (!this.formInformacionRol.horas_semanales) {
        this.errors.horas.value = true;
        return;
      }
      if (!this.formInformacionRol.rol_informacion_documento_legajo_id) {
        this.formInformacionRol.rol_informacion_documento_legajo_id = this.$page.props.successMessage.rol_informacion_documento_legajo.id;
      }
      //console.log('form', this.formInformacionRol);
      if (!this.formInformacionRol.observacion) {
        this.errors.observacion.value = true;
        return;
      }
      //console.log("informacion",this.formInformacionRol);
      await this.$inertia.post(route("escalafon.rolinformacionstore"), this.formInformacionRol);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.rol_informacion_documento_legajo.rol_informacion_documento_legajos.update", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
    },
    actualizarRol() {
      if(this.formRolInformacion.es_jefe===null){
        this.formRolInformacion.es_jefe=false;
      }
      //console.log("actualizando Rol");
      // this.roleUpdatelist=[
      //      {"rol_id": this.rol_informacion_documento_legajo.id},
      //      {"rol_id2":this.formRolInformacion.documento_patrimonio_concepto}
      // ];
      this.roleUpdatelist.push(this.rol_informacion_documento_legajo);
      this.roleUpdatelist.push(this.formRolInformacion.documento_patrimonio_concepto);
      //  var json1 = JSON.stringify(this.roleUpdatelist);
      // console.log(json1);
      // console.log("envioo ",this.roleUpdatelist);
      this.$inertia.put(route("escalafon.rolupdate", [this.rol_informacion_documento_legajo.id]), this.roleUpdatelist);
      this.$inertia.put(route("escalafon.rol_informacion_documento_legajos.update", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
      //  this.$inertia.put(route("escalafon.rolupdate", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
      this.accionRol = "Mostrar";
    },
    actualizarInfo() {
      //console.log("registro", this.formInformacionRol);
      this.$inertia.put(route("escalafon.rolinformacionupdate", [this.informacion_role.id]), this.formInformacionRol);
      this.accionInfo = "Mostrar";
    },
    eliminarHistorial(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar este Legajo?", {
          title: "Desactivar Legajo",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            //console.log('item',item);
            this.$inertia.delete(route("escalafon.historiales.destroy", [item.id]));
            //this.refreshTable();
          }
        });
    },
    showDocumentEspecific(documento_legajo) {

      if (documento_legajo === null) {
        //window.open(process.env.MIX_APP_URL + `api/documentos_general/show/${null}`);
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;

      }
      //window.open(process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`);
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
    async restaurarHistorial(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este Legajo?", {
          title: "Restaurar Legajo",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("escalafon.historiales.restore", [item.id]));
            this.refreshTable();
          }
        });
    },
    async activarInformacionRoles(item) {
      await this.$inertia.post(route("escalafon.informacion_roles.activar", [item.id]));
      this.refreshTableInformacionRoles();
      this.refreshTableEventos();
    },
    eliminarReconocimiento(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar este Historial?", {
          title: "Desactivar Historial",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("escalafon.reconocimientos.destroy", [item.id]));
            this.refreshTable();
          }
        });
    },
    async restaurarReconocimiento(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este el Reconocimiento?", {
          title: "Restaurar Reconocimiento",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("escalafon.reconocimientos.restore", [item.id]));
            this.refreshTable();
          }
        });
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
  }
};
</script>
<style>
body {
  font-family: 'Saira Semi Condensed', sans-serif;
}

.color-font {
  background-color: #F2F3F4;
}

.w-fonts {
  width: 30%;
  background-color: #FFFFFF;
  margin-top: 40px;
  margin-bottom: 40px
}

.tick {
  position: relative;
  top: 0.5vh
}

.main {
  height: auto;
  width: 35vw;
  background-color: white;
  margin: auto;
  position: relative;
  top: 15vh;
  padding: 3vh
}

.picture img {
  height: 8vw;
  width: 8vw;
  position: relative;
  top: 1vw
}

.add {
  background-color: #43a047;
  position: relative;
  top: 3vw;
  right: 2vw
}

.name {
  font-size: 20px
}

.details p {
  position: relative;
  top: 1vw
}

.name i {
  color: blue
}

td {
  text-align: center
}

tr {
  border: 2px solid white
}

.table {
  margin-top: 2vw
}

.edit {
  background-color: #43a047;
  width: 90%;
  color: #fff !important
}

@media only screen and (max-width: 425px) {
  .main {
    width: 100vw;
    height: auto
  }

  .picture img {
    height: 40vw;
    width: 40vw;
    position: relative;
    left: 5vw
  }

  .details p {
    position: relative;
    top: 5vw
  }

  .add {
    position: relative;
    top: 8vw
  }
}

@media only screen and (max-height: 725px) {
  .main {
    height: auto
  }
}
</style>
