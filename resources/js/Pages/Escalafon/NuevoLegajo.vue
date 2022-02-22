<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical>
              
              <b-tab title="Datos Personales" title-item-class="mytab">
                <!-- ASOCIANDOLO CON LA TABLA INFORMACION_ROL -->
                <!-- <b-container>
                <b-card>
                    <h5 style="color: #64001D;">Datos Personales del Trabajador</h5>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-7" label="Nombres:" label-for="input-7">
                            <b-form-input
                            id="input-7"
                            v-model="legajoForm.nombres"
                            :disabled="status_encontrado"
                            placeholder="Ingrese nombre"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.nombres" class="text-danger">
                            {{ $page.props.errors.nombres }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-8" label="Apellido Paterno:" label-for="input-8">
                            <b-form-input
                            id="input-8"
                            v-model="legajoForm.apellido_paterno"
                            :disabled="status_encontrado"
                            placeholder="Ingrese apellido paterno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.apellido_paterno" class="text-danger">
                            {{ $page.props.errors.apellido_paterno }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-9" label="Apellido Materno:" label-for="input-9">
                            <b-form-input
                            id="input-9"
                            v-model="legajoForm.apellido_materno"
                            :disabled="status_encontrado"
                            placeholder="Ingrese apellido materno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.apellido_materno" class="text-danger">
                            {{ $page.props.errors.apellido_materno }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10">
                            <b-form-select 
                              v-model="legajoForm.nacionalidad" 
                              placeholder="Ingrese nacionalidad"
                              :options="optionPais" 
                              :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                              class="mt-0">
                            </b-form-select>

                            <div v-if="$page.props.errors.nacionalidad" class="text-danger">
                            {{ $page.props.errors.nacionalidad }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-11" label="Sexo:" label-for="input-11">
                            <b-form-select 
                              v-model="legajoForm.sexo" 
                              :options="optionsSexo" 
                              :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.sexo" class="text-danger">
                            {{ $page.props.errors.sexo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-12" label="Edad:" label-for="input-12">
                            <b-form-input
                            id="input-12"
                            v-model="legajoForm.edad"
                            placeholder="Ingrese edad"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            type="number"
                            ></b-form-input>
                            <div v-if="$page.props.errors.edad" class="text-danger">
                            {{ $page.props.errors.edad }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-13" label="Correo Institucional:" label-for="input-13">
                            <b-form-input
                            id="input-13"
                            v-model="legajoForm.correo_institucional"
                            placeholder="Ingrese correo insitucional"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.correo_institucional" class="text-danger">
                            {{ $page.props.errors.correo_institucional }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-14" label="Correo Personal:" label-for="input-14">
                            <b-form-input
                            id="input-14"
                            v-model="legajoForm.correo_principal"
                            placeholder="Ingrese correo personal"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.correo_principal" class="text-danger">
                            {{ $page.props.errors.correo_principal }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-17" label="Estado Civil:" label-for="input-17">
                            <b-form-select 
                              v-model="legajoForm.estado_civil" 
                              :options="optionEstadoCivil" 
                              :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.estado_civil" class="text-danger">
                            {{ $page.props.errors.estado_civil }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-16" label="Celular:" label-for="input-16">
                            <b-form-input
                            id="input-16"
                            v-model="legajoForm.celular"
                            placeholder="Ingrese numero celular"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            type="number"
                            ></b-form-input>
                            <div v-if="$page.props.errors.celular" class="text-danger">
                            {{ $page.props.errors.celular }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-15" label="Telefóno:" label-for="input-15">
                            <b-form-input
                            id="input-15"
                            v-model="legajoForm.telefono"
                            placeholder="Ingrese numero de telefóno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            type="number"
                            ></b-form-input>
                            <div v-if="$page.props.errors.telefono" class="text-danger">
                            {{ $page.props.errors.telefono }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-18" label="Grupo Sanguineo:" label-for="input-18">
                            <b-form-select 
                              v-model="legajoForm.grupo_sanguineo" 
                              :options="optionGrupoSanguineo" 
                              :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.grupo_sanguineo" class="text-danger">
                            {{ $page.props.errors.grupo_sanguineo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-14" label="Fecha nacimiento:" label-for="input-2">
                          <b-form-datepicker
                            id="example-datepicker"
                            v-model="legajoForm.fecha_nacimiento"
                            :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                            locale="es-ES"
                          ></b-form-datepicker> 
                        </b-form-group>  
                      </b-col>
                      <b-col>
                      </b-col>
                      <b-col>
                      </b-col>
                    </b-row>
                    <b-row class="text-center">
                      <b-col>
                        <b-button variant="danger"  @click="limpiar">Limpiar</b-button>
                        <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                          Registrar
                        </b-button>
                        <b-button
                          v-else-if="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                          @click="accion = 'Editar'"
                          variant="warning"
                          >Editar</b-button
                        >
                        <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
                          Actualizar
                        </b-button>
                      </b-col>
                    </b-row>
                </b-card>
              </b-container> -->
              <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-personales 
                      @persona_id="persona_id=$event"
                     >
                    </tabs-datos-personales>
                    <!-- {{persona_id}} -->
                    </b-alert>
                  </b-container>

                </b-card-text>
              </b-tab>

              <b-tab title="Documentos de Identidad" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-doc-identidades
                       :persona_id="persona_id">
                      </tabs-doc-identidades>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Datos Ubicaciones" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-ubicaciones
                       >
                      </tabs-ubicaciones>
                    </b-alert>
                  </b-container>
                </b-card-text>
                <!-- <b-card-text> -->
                  <!-- Tab Datos Personales -->
                  <!-- <b-container fluid>
                    <h5 style="color: #64001D;">Dirección Nacimiento</h5>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-21" label="Seleccione País:" label-for="input-21">
                            <b-form-select 
                              v-model="legajoForm.paisN" 
                              :options="optionPais" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.paisN" class="text-danger">
                            {{ $page.props.errors.paisN }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-22" label="Seleccione Departamento:" label-for="input-22">
                            <b-form-select 
                              v-model="legajoForm.departamentoN" 
                              :options="optionDepartamento" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.departamentoN" class="text-danger">
                            {{ $page.props.errors.departamentoN }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-23" label="Seleccione Provincia:" label-for="input-23">
                            <b-form-select 
                              v-model="legajoForm.provinciaN" 
                              :options="optionProvincia" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.provinciaN" class="text-danger">
                            {{ $page.props.errors.provinciaN }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-24" label="Seleccione Distrito:" label-for="input-24">
                            <b-form-select 
                              v-model="legajoForm.distritoN" 
                              :options="optionDistrito" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.distritoN" class="text-danger">
                            {{ $page.props.errors.distritoN }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
                            <b-form-input
                            id="input-25"
                            v-model="legajoForm.direccionN"
                            placeholder="Ingrese dirección"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.direccionN" class="text-danger">
                            {{ $page.props.errors.direccionN }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
                            <b-form-input
                            id="input-26"
                            v-model="legajoForm.referenciaN"
                            placeholder="Ingrese referencia"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.referenciaN" class="text-danger">
                            {{ $page.props.errors.referenciaN }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </b-container>
                  <b-container fluid>
                    <h5 style="color: #64001D;">Dirección Domicilio Actual</h5>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-21" label="Seleccione País:" label-for="input-21">
                            <b-form-select 
                              v-model="legajoForm.paisDA" 
                              :options="optionPais" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.paisDA" class="text-danger">
                            {{ $page.props.errors.paisDA }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-22" label="Seleccione Departamento:" label-for="input-22">
                            <b-form-select 
                              v-model="legajoForm.departamentoDA" 
                              :options="optionDepartamento" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.departamentoDA" class="text-danger">
                            {{ $page.props.errors.departamentoDA }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-23" label="Seleccione Provincia:" label-for="input-23">
                            <b-form-select 
                              v-model="legajoForm.provinciaDA" 
                              :options="optionProvincia" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.provinciaDA" class="text-danger">
                            {{ $page.props.errors.provinciaDA }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-24" label="Seleccione Distrito:" label-for="input-24">
                            <b-form-select 
                              v-model="legajoForm.distritoDA" 
                              :options="optionDistrito" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.distritoDA" class="text-danger">
                            {{ $page.props.errors.distritoDA }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
                            <b-form-input
                            id="input-25"
                            v-model="legajoForm.direccionDA"
                            placeholder="Ingrese dirección"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.direccionDA" class="text-danger">
                            {{ $page.props.errors.direccionDA }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
                            <b-form-input
                            id="input-26"
                            v-model="legajoForm.referenciaDA"
                            placeholder="Ingrese referencia"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.referenciaDA" class="text-danger">
                            {{ $page.props.errors.referenciaDA }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </b-container>
                  <b-container fluid>
                    <h5 style="color: #64001D;">Dirección D.N.I.</h5>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-21" label="Seleccione País:" label-for="input-21">
                            <b-form-select 
                              v-model="legajoForm.paisDNI" 
                              :options="optionPais" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.paisDNI" class="text-danger">
                            {{ $page.props.errors.paisDNI }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-22" label="Seleccione Departamento:" label-for="input-22">
                            <b-form-select 
                              v-model="legajoForm.departamentoDNI" 
                              :options="optionDepartamento" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.departamentoDNI" class="text-danger">
                            {{ $page.props.errors.departamentoDNI }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-23" label="Seleccione Provincia:" label-for="input-23">
                            <b-form-select 
                              v-model="legajoForm.provinciaDNI" 
                              :options="optionProvincia" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.provinciaDNI" class="text-danger">
                            {{ $page.props.errors.provinciaDNI }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-24" label="Seleccione Distrito:" label-for="input-24">
                            <b-form-select 
                              v-model="legajoForm.distritoDNI" 
                              :options="optionDistrito" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.distritoDNI" class="text-danger">
                            {{ $page.props.errors.distritoDNI }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
                            <b-form-input
                            id="input-25"
                            v-model="legajoForm.direccionDNI"
                            placeholder="Ingrese dirección"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.direccionDNI" class="text-danger">
                            {{ $page.props.errors.direccionDNI }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
                            <b-form-input
                            id="input-26"
                            v-model="legajoForm.referenciaDNI"
                            placeholder="Ingrese referencia"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.referenciaDNI" class="text-danger">
                            {{ $page.props.errors.referenciaDNI }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text> -->
              </b-tab>

              <b-tab title="Idiomas/Discapacidades" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-principales-idioma 
                     :persona_id="persona_id"
                     >
                    </tabs-datos-principales-idioma>
                    </b-alert>
                  </b-container>
                </b-card-text>
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-principales-discapacidad 
                      :persona_id="persona_id"
                      >
                    </tabs-datos-principales-discapacidad>
                    </b-alert>
                  </b-container>
                </b-card-text>

                <b-card-text>
                </b-card-text>  
              </b-tab>
              <b-tab title="Estudios Realizados" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-estudios-realizado 
                        :persona_id="persona_id"
                        >
                      </tabs-estudios-realizado>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Datos Familiares" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-familiares 
                        :persona_id="persona_id"
                        >
                      </tabs-familiares>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
            </b-tabs>
          </b-card>
          <!-- NO BORRAR DATOS DE BUSQUEDA POR DOCUMENTO DNI -->
          <!-- <b-card no-body>
            <b-alert show variant="dark">
            <b-container fluid>
              <b-row>
                <b-col class="text-center">
                  <h3 class="text-center" style="color: #64001D">Búsqueda de Personal UNSA</h3>
                </b-col>
              </b-row>
              <b-row>
                <b-col>
                </b-col>
                <b-col>
                  <b-form-group
                    id="input-group-search"
                    label="Documento Nacional de Identidad:"
                    label-for="input-search"
                  >
                    <b-form-input
                      id="input-search"
                      required
                      v-model="num_dni"
                      placeholder="Ingrese D.N.I."
                      @keypress="onlyNumber"
                      maxlength="8"
                    ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                    <b-button @click="buscarDNI" class="btn-secondary"><b-icon icon="search"></b-icon>&nbsp;&nbsp;<b>BUSCAR</b>
                    </b-button>
                </b-col>
              </b-row>
            </b-container>
            </b-alert>
          </b-card> -->
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TabsFamilia from "@/Layouts/TabsFamilia";
import TabsDocIdentidades from "@/Layouts/TabsDocIdentidades";
import TabsDatosPrincipalesIdioma from "@/Layouts/TabsDatosPrincipalesIdioma";
import TabsDatosPrincipalesDiscapacidad from "@/Layouts/TabsDatosPrincipalesDiscapacidad";
import TabsEstudiosRealizado from "@/Layouts/TabsEstudiosRealizado";
import TabsFamiliares from "@/Layouts/TabsFamiliares";
import TabsDatosPersonales from "@/Layouts/TabsDatosPersonales";
import TabsUbicaciones from "@/Layouts/TabsUbicaciones";


export default {
  name: "escalafon.legajos.show",
  props: ["legajo", "tipo_documentos", "idiomas","tipo_discapacidades","grados"],
  components: {
    AdminLayout,
    TabsFamilia,
    TabsDatosPrincipalesIdioma,
    TabsDocIdentidades,
    TabsDatosPrincipalesDiscapacidad,
    TabsEstudiosRealizado,
    TabsFamiliares,
    TabsDatosPersonales,
    TabsUbicaciones,
  },
  data() {
    return {
      persona_id: 0,
      accion: "",
      num_dni: null,
      status_encontrado: null,
      legajoForm: {},
      cargoLaboralForm: {},
      files: {
        status_doc: null,
        file_doc: null,
      },
      // persona_id: 1,

      optionsSexo: [
          { value: 'M', text: 'MASCULINO' },
          { value: 'F', text: 'FEMENINO' }
      ],
      optionEstadoCivil: [
          { value: 'S', text: 'SOLTERO' },
          { value: 'C', text: 'CASADO' },
          { value: 'V', text: 'VIUDO' },
          { value: 'D', text: 'DIVORCIADO' },
      ],
      optionGrupoSanguineo: [
          { value: 'A', text: 'A' },
          { value: 'B', text: 'B' },
          { value: 'AB', text: 'AB' },
          { value: 'O', text: 'O' },
          { value: 'O-', text: 'O-' },
          { value: 'O+', text: 'O+' },
          { value: 'A-', text: 'A-' },
          { value: 'A+', text: 'A+' },
          { value: 'B-', text: 'B-' },
          { value: 'B+', text: 'B+' },
          { value: 'AB-', text: 'AB-' },
          { value: 'AB+', text: 'AB+' },
      ],
      optionPais:[
        { value: 'PERÚ', text: 'PERÚ' },
        { value: 'CHILE', text: 'CHILE' },
        { value: 'COLOMBIA', text: 'COLOMBIA' },
        { value: 'BRASIL', text: 'BRASIL' },
        { value: 'PARAGUAY', text: 'PARAGUAY' },
        { value: 'VENEZUELA', text: 'VENEZUELA' },
        { value: 'BOLIVIA', text: 'BOLIVIA' },
      ],
      optionDepartamento:[
        { value: 'AREQUIPA', text: 'AREQUIPA' },
        { value: 'LIMA', text: 'LIMA' },
        { value: 'AMAZONAS', text: 'AMAZONAS' },
        { value: 'ICA', text: 'ICA' },
        { value: 'LAMBAYEQUE', text: 'LAMBAYEQUE' },
      ],
      optionProvincia:[
        { value: 'AREQUIPA', text: 'AREQUIPA' },
        { value: 'LA UNIÓN', text: 'LA UNIÓN' },
        { value: 'CASTILLA', text: 'CASTILLA' },
        { value: 'APLAO', text: 'APLAO' },
        { value: 'CAYLLONA', text: 'CAYLLONA' },
        { value: 'CAMANA', text: 'CAMANA' },
        { value: 'ISLAY', text: 'ISLAY' },
      ],
      optionDistrito: [
        { value: 'MARIANO MELGAR', text: 'MARIANO MELGAR' },
        { value: 'ALTO SELVA ALEGRE', text: 'ALTO SELVA ALEGRE' },
        { value: 'HUNTER', text: 'HUNTER' },
        { value: 'CONO NORTE', text: 'CONO NORTE' },
        { value: 'PAUCARPATA', text: 'MARIANO MELGAR' },
        { value: 'MARIANO MELGAR', text: 'MARIANO MELGAR' },
      ],
      optionsEstado: [        
        { value: 'HABILITADO', text: 'HABILITADO' },
        { value: 'DESHABILITADO', text: 'DESHABILITADO' },
        { value: 'RETIRADO', text: 'RETIRADO' },
        { value: 'CESE', text: 'CESE' },
      ],
    };
  },
  created() {
    if (!this.legajo || !this.legajo.id) {
      this.accion = "Crear";
    } else {
      this.legajoForm = {
        nombres: this.legajo.nombres,
        apellido_paterno: this.legajo.apellido_paterno,
        apellido_materno: this.legajo.apellido_materno,
        nacionalidad: this.legajo.nacionalidad,
        sexo: this.legajo.sexo,
        fecha_nacimiento: this.legajo.fecha_nacimiento,
        correo_institucional: this.legajo.correo_institucional,
        correo_principal: this.legajo.correo_principal,
        telefono: this.legajo.telefono,
        celular: this.legajo.celular,
        estado_civil: this.legajo.estado_civil,
        grupo_sanguineo: this.legajo.grupo_sanguineo,
      };
      this.accion = "Mostrar";
    }
  },
  methods: {
    onlyNumber($event) {
      let keyCode = $event.keyCode ? $event.keyCode : $event.which;
      if (keyCode < 48 || keyCode > 57) {
        $event.preventDefault();
      }
    },
    buscarDNI(){
      axios
        .get(
          `https://dniruc.apisperu.com/api/v1/dni/${this.num_dni}?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJlbWFpbCI6Im91aXNkZXNhcnJvbGxvQHVuc2EuZWR1LnBlIn0.Xv8voZ5qveUxuJNC35Nbg3OkixdzrIWgqL6dkyZaslE`
        )
        .then((response) => {
          if (response.data) {
            if (
              response.data.nombres === "" ||
              response.data.nombres === null
            ) {
              this.status_encontrado = false;
            } else {
              this.status_encontrado = true;
            }
            this.$nextTick(() => {
              this.legajoForm.nombres = response.data.nombres;
              this.legajoForm.apellido_paterno = response.data.apellidoPaterno;
              this.legajoForm.apellido_materno = response.data.apellidoMaterno;
            });
          }
        })
        .catch((error) => {
          this.status_encontrado = false;
        });
    },
    registrar() {
      axios
        .post(route("escalafon.legajos.store"), this.legajoForm)
        .then(response => {
          this.persona_id = response.data.persona_id;
          this.accion = "Mostrar_persona";
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
    },
    actualizar() {
      this.$inertia.put(route("escalafon.legajos.update", [this.legajo.id]), this.legajoForm);
    },
    limpiar() {
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.files.status_doc =  true;
    },
    addArchivo(){
       var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("tipo_documento_legajo_id", '1');
      formData.append("documento", this.files.file_doc);
      console.log(formData);

      axios
        .post("escalafon/subir-archivo", formData, config)
        .then(function (response) {
          console.log(response.data);
        })
        .catch((error) => {
          self.$forceUpdate();
          console.log("Error: " + error);
        });
    },
  },
};
</script>
<style scoped>

  ::v-deep .nav-pills .mytab .nav-link:not(.active) {
    background-color: #F6F6F6 !important;
  }

  ::v-deep .nav-pills .mytab .nav-link {
    background-color: #64001D !important;
  }

  .tab-content > .tab-pane {
    border: 1px solid;
    border-left: 0px none;
    border-color: #F6F6F6;
  }
  .btn-secondary {
    color: white !important;
    background-color: #64001D !important;
    border-color: #380000 !important;
    margin-top: 1.75rem !important;
  }
</style>
