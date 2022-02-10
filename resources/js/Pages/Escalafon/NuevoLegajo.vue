<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical>
              <b-tab title="Datos Personales" title-item-class="mytab">
                <!-- ASOCIANDOLO CON LA TABLA INFORMACION_ROL -->
                <b-card-text>
                  <b-container fluid>
                    <h5 style="color: #64001D;">Datos Personales del Trabajador</h5>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-7" label="Nombres:" label-for="input-7">
                            <b-form-input
                            id="input-7"
                            v-model="legajoForm.nombres"
                            placeholder="Ingrese nombre"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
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
                            placeholder="Ingrese apellido paterno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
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
                            placeholder="Ingrese apellido materno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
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
                            <!-- <b-form-input
                            id="input-10"
                            v-model="legajoForm.nacionalidad"
                            placeholder="Ingrese nacionalidad"
                            autocomplete="off"
                            ></b-form-input> -->
                            
                            <b-form-select 
                              v-model="legajoForm.nacionalidad" 
                              placeholder="Ingrese nacionalidad"
                              :options="optionPais" 
                              :readonly="accion == 'Mostrar'"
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
                              :readonly="accion == 'Mostrar'"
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
                            :readonly="accion == 'Mostrar'"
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
                            :readonly="accion == 'Mostrar'"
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
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.correo_principal" class="text-danger">
                            {{ $page.props.errors.correo_principal }}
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
                            :readonly="accion == 'Mostrar'"
                            type="number"
                            ></b-form-input>
                            <div v-if="$page.props.errors.telefono" class="text-danger">
                            {{ $page.props.errors.telefono }}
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
                            :readonly="accion == 'Mostrar'"
                            type="number"
                            ></b-form-input>
                            <div v-if="$page.props.errors.celular" class="text-danger">
                            {{ $page.props.errors.celular }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-17" label="Estado Civil:" label-for="input-17">
                            <b-form-select 
                              v-model="legajoForm.estado_civil" 
                              :options="optionEstadoCivil" 
                              :readonly="accion == 'Mostrar'"
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.estado_civil" class="text-danger">
                            {{ $page.props.errors.estado_civil }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-18" label="Grupo Sanguineo:" label-for="input-18">
                            <b-form-select 
                              v-model="legajoForm.grupo_sanguineo" 
                              :options="optionGrupoSanguineo" 
                              :readonly="accion == 'Mostrar'"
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
                        <!-- EL PIKER -->
                        <b-form-group id="input-group-14" label="Fecha nacimiento:" label-for="input-2">
                          <b-form-datepicker
                            id="example-datepicker"
                            v-model="legajoForm.fecha_nacimiento"
                            :readonly="accion == 'Mostrar'"
                            locale="es-ES"
                          ></b-form-datepicker> 
                        </b-form-group>
                        
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-19" label="Tipo Documento:" label-for="input-19">
                            <b-form-select 
                              v-model="legajoForm.tipo_documento" 
                              :options="optionsDocumentoI" 
                              :readonly="accion == 'Mostrar'"
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.tipo_documento" class="text-danger">
                            {{ $page.props.errors.tipo_documento }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-20" label="Numero Documento:" label-for="input-20">
                            <b-form-input
                              id="input-20"
                              v-model="legajoForm.numero_documento"
                              placeholder="Ingrese numero documento"
                              autocomplete="off"
                              :readonly="accion == 'Mostrar'"
                              type="number"
                            ></b-form-input>
                            <div v-if="$page.props.errors.numero_documento" class="text-danger">
                            {{ $page.props.errors.numero_documento }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col cols="4">
                      </b-col>
                      <b-col>
                        <b-button variant="danger"  @click="limpiar">Limpiar</b-button>
                        <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                          Registrar
                        </b-button>
                        <b-button
                          v-else-if="accion == 'Mostrar'"
                          @click="accion = 'Editar'"
                          variant="warning"
                          >Editar</b-button
                        >
                        <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
                          Actualizar
                        </b-button>
                      </b-col>
                      <b-col>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Datos Ubicaciones" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Datos Personales -->
                  <b-container fluid>
                    <h5 style="color: #64001D;">Dirección Nacionamiento</h5>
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
                    <!-- <b-row>
                      <b-col cols="4">
                      </b-col>
                      <b-col>
                        <b-button variant="danger"  @click="limpiar">Limpiar</b-button>
                        <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                          Registrar
                        </b-button>
                        <b-button
                          v-else-if="accion == 'Mostrar'"
                          @click="accion = 'Editar'"
                          variant="warning"
                          >Editar</b-button
                        >
                        <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
                          Actualizar
                        </b-button>
                      </b-col>
                      <b-col>
                      </b-col>
                    </b-row> -->
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab title="Datos Principales" title-item-class="mytab">
                <b-card-text>
                  <h5 style="color: #64001D;">Datos Principales del Personal</h5>
                    <b-container fluid>
                      <b-row>
                        <b-col>
                          <b-form-group id="input-group-1" label="Codigo:" label-for="input-1">
                            <b-form-input
                                id="input-1"
                                placeholder="Ingrese código"
                                autocomplete="off"
                                :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                              <div v-if="$page.props.errors.codigo" class="text-danger">
                              {{ $page.props.errors.codigo }}
                              </div>
                          </b-form-group> 
                        </b-col>
                        <b-col>       
                          <b-form-group label-size="sm" id="input-group-14" label="Tipo:" label-for="input-2">
                            <b-form-select
                              size="sm"
                              :options="optionsTipo">
                            </b-form-select>
                          </b-form-group>                    
                        </b-col>
                        <b-col>
                          <b-form-group id="input-group-3" label="Régimen:" label-for="input-3">
                            <b-form-select 
                              :options="optionsVinculoLaboral" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                          </b-form-group> 
                        </b-col>
                      </b-row>
                      <b-row>
                        <b-col>
                          <b-form-group id="input-group-4" label="Horas Semanales:" label-for="input-4">
                            <b-form-input
                              id="input-4"
                              placeholder="Ingrese horas semanales"
                              autocomplete="off"
                              :readonly="accion == 'Mostrar'"
                              type="number"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group> 
                        </b-col>
                        <b-col>
                          <b-form-group id="input-group-5" label="Categoría:" label-for="input-5">
                            <b-form-select 
                              :options="optionsCategoria" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>  
                        </b-col>
                        <b-col>
                          <b-form-group label-size="sm" id="input-group-14" label="Cargo:" label-for="input-2">
                            <b-form-select
                              size="sm"
                              :options="optionsCargo">
                            </b-form-select>
                          </b-form-group> 
                        </b-col>
                      </b-row>
                      <b-row>
                        <b-col>
                          <b-form-group label-size="sm" id="input-group-14" label="Funcionario:" label-for="input-2">
                            <b-form-select
                              size="sm"
                              :options="optionsSINO">
                            </b-form-select>
                          </b-form-group> 
                        </b-col>
                        <b-col>
                          <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                              <b-form-select 
                              :options="optionsEstado" 
                              class="mt-0">
                              </b-form-select>
                              <div v-if="$page.props.errors.codigo" class="text-danger">
                              {{ $page.props.errors.codigo }}
                              </div>
                          </b-form-group>
                        </b-col>
                        <b-col>
                          <b-form-group id="input-group-6" label="Observación:" label-for="input-6">
                            <b-form-input
                            id="input-6"
                            placeholder="Ingrese observación"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                              <div v-if="$page.props.errors.codigo" class="text-danger">
                              {{ $page.props.errors.codigo }}
                              </div>
                          </b-form-group>
                        </b-col>
                      </b-row>
                    </b-container>
                </b-card-text>  
              </b-tab>
              <b-tab title="Estudios Realizados" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Estudios Realizados -->
                  <h5 style="color: #64001D;">Estudios Realizados del Personal</h5>
                  <b-container fluid>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-19" label="Seleccione Grado:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            :options="grados">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-20" label="Descripcion Grado:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese descripcion del grado"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-21" label="Institucion:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            :options="optionsInstitucion">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-21" label="Fecha de Obtencion:" label-for="input-2">
                          <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-19" label="País:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            :options="optionPais">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-19" label="Realiza Investigación:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            :options="optionsSINO">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-20" label="Observación:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese observación"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Tiempo de Servicios" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Tiempo de Servicios -->
                  <h5 style="color: #64001D;">Tiempo de Servicios del Personal</h5>
                  <b-container fluid>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Ingreso:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                          </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Inicio Contrato:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Fin Contrato:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                    </b-row>
                    <b-row>
                       <b-col>
                          <b-form-group label-size="sm" id="input-group-14" label="Fecha Nombramiento:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                          </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Inicio Cargo:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                          </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Fin Cargo:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                          </b-form-group> 
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Subir Archivos" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Tiempo de Servicios -->
                  <h5 style="color: #64001D;">Subir Documentos del Personal</h5>
                  <b-container fluid>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-19" label="Tipo Documento Anexo:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            :options="optionsTipoDocumentoAnexo">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>

                    <b-row>
                      <b-card-body class="text-center tw-justify-items-center">
                        <div
                            class="border border-secondary rounded text-secondary m-3 p-3"
                            style="border-width: 3px !important"
                          >
                            <div class="w-8 border-r px-1">
                              <div class="container">
                                <div class="m-2" v-if="files.status_doc == null || files.status_doc == false">
                                  Ningún archivo seleccionado
                                </div>
                                <div v-else class="m-2">
                                  <b>Archivo cargado:</b> {{ files.file_doc.name }}
                                </div>
                                <div
                                    style="background-color: #113b66; width: 300px"
                                    class="text-center text-light rounded container"
                                  >
                                    <label>
                                      <span
                                        v-if="files.status_doc == null || files.status_doc == false"
                                        >Click para subir archivo
                                      </span>
                                      <span v-else>Click para cambiar archivo</span>
                                      <input
                                        @change="verNombreArchivo($event)"
                                        type="file"
                                        class="sr-only"
                                      />
                                    </label>
                                  </div>
                              </div>
                            </div>
                          </div>
                      </b-card-body>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-20" label="Observación:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese observación"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-button @click="addArchivo" variant="success">
                          Añadir archivo
                        </b-button>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Datos Familiares" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Datos Familiares -->
                  <!-- <h5 style="color: #64001D;">Datos Familiares del Cónyuge</h5> -->
                  
                  <!-- <h5 style="color: #64001D;">Datos Familiares de los hijos</h5> -->
                  <b-container fluid>
                    <tabs-familia>
                    </tabs-familia>
                  </b-container>
                </b-card-text>
              </b-tab>
            </b-tabs>
          </b-card>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
// import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
// import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";
import TabsFamilia from "@/Layouts/TabsFamilia";

export default {
  name: "escalafon.legajos.show",
  props: ["legajo", "tipo_documentos", "idiomas","tipo_discapacidades","grados"],
  components: {
    AdminLayout,
    TabsFamilia,
    // TableCargoLaboral,
    // FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      legajoForm: {},
      cargoLaboralForm: {},
      files: {
        status_doc: null,
        file_doc: null,
      },

      // ejemplo para los selects
      selected: null,
      optionsGrado:[
          { value: 'SECUNDARIO', text: 'SECUNDARIO' },
          { value: 'TECNICO', text: 'TECNICO' },
          { value: 'BACHILLER', text: 'BACHILLER' },
          { value: 'TITULO', text: 'TITULO' },
          { value: 'MAESTRIA', text: 'MAESTRIA' },
          { value: 'DOCTOR', text: 'DOCTOR' },
      ],
      optionsInstitucion:[
          { value: 'UNIVERSIDAD NACIONAL SAN AGUSTIN', text: 'UNIVERSIDAD NACIONAL SAN AGUSTIN' },
          { value: 'UNIVERSISDAD NACIONAL DE INGENIERIAS', text: 'UNIVERSISDAD NACIONAL DE INGENIERIAS' },
          { value: 'UNIVERSIDAD TECNOLOGICA DEL PERU', text: 'UNIVERSIDAD TECNOLOGICA DEL PERU' },
          { value: 'UNIVERSODAD CATOLICA SANTA MARIA', text: 'UNIVERSODAD CATOLICA SANTA MARIA' },
      ],
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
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
      optionsDocumentoI: [        
        { value: '1', text: 'D.N.I.' },
        { value: '2', text: 'L.M.' },
        { value: '3', text: 'C.E.' },
        { value: '4', text: 'PASAPORTE' },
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
      optionsVinculoLaboral: [        
        { value: 'ORDINARIO AUXILIAR', text: 'ORDINARIO AUXILIAR' },
        { value: 'ORDINARIO ASOCIADO', text: 'ORDINARIO ASOCIADO' },
        { value: 'ORDINARIO PRINCIPAL', text: 'ORDINARIO PRINCIPAL' },
        { value: 'EXTRAORDINARIO', text: 'EXTRAORDINARIO' },
        { value: 'CONTRATADO TIPO A-1', text: 'CONTRATADO TIPO A-1' },
        { value: 'CONTRATADO TIPO A-2', text: 'CONTRATADO TIPO A-2' },
        { value: 'CONTRATADO TIPO A-3', text: 'CONTRATADO TIPO A-3' },
        { value: 'CONTRATADO TIPO B-1', text: 'CONTRATADO TIPO B-1' },
        { value: 'CONTRATADO TIPO B-2', text: 'CONTRATADO TIPO B-2' },
        { value: 'CONTRATADO TIPO B-3', text: 'CONTRATADO TIPO B-3' },
      ],
      optionsCategoria: [
        { value: 'TIEMPO PARCIAL', text: 'TIEMPO PARCIAL' },
        { value: 'TIEMPO COMPLETO', text: 'TIEMPO COMPLETO' },
        { value: 'DEDICACION EXCLUSIVA', text: 'DEDICACION EXCLUSIVA' },
      ],
      optionsTipo:[
        { value: 'DOCENTE', text: 'DOCENTE' },
        { value: 'ADMINISTRATIVO', text: 'ADMINISTRATIVO' },        
      ],
      optionsSINO:[
        { value: 'SI', text: 'SI' },
        { value: 'NO', text: 'NO' },
      ],
      optionsTipoDocumentoAnexo:[
        { value: '1', text: 'CURRICULUM VITAE' },
        { value: '2', text: 'GRADO' },
        { value: '3', text: 'RESOLUCION' },
        { value: '4', text: 'INFORME' },
        { value: '5', text: 'MEMORANDUM' },
        { value: '6', text: 'OFICIO' },
      ],
      optionsCargo:[
        { value: 'RECTOR', text: 'RECTOR' },
        { value: 'VICERRECTOR', text: 'VICERRECTOR' },
        { value: 'DECANO', text: 'DECANO' },
        { value: 'DIRECTOR', text: 'DIRECTOR' },
        { value: 'JEFE', text: 'JEFE' },
        { value: 'ADMINISTRADOR', text: 'ADMINISTRADOR' },
        { value: 'SECRETARIO', text: 'SECRETARIO' },
        { value: 'NINGUNO', text: 'NINGUNO' },
      ]
      
      // datapicker'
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
        edad: this.legajo.edad,
        correo_institucional: this.legajo.correo_institucional,
        correo_principal: this.legajo.correo_principal,
        telefono: this.legajo.telefono,
        celular: this.legajo.celular,
        estado_civil: this.legajo.estado_civil,
        grupo_sanguineo: this.legajo.grupo_sanguineo,
        tipo_documento: this.legajo.tipo_documento,
        numero_documento: this.legajo.numero_documento,
        fecha_nacimiento: this.legajo.fecha_nacimiento,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("escalafon.legajos.store"), this.legajoForm);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.legajos.update", [this.legajo.id]), this.legajoForm);
    },
    limpiar() {
      // this.$inertia.get(route("escalafon.legajos.index"));
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      //this.files.status_loader = false;
      this.files.file_doc = event.target.files[0];
      //this.files.status_loader = true;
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

      axios
        .post("escalafon/subir-archivo", formData, config)
        .then(function (response) {
          //let file_id = response.data.file_id;
          //self.ids_files[i] = file_id;
          //self.archivo_ids[i] = response.data.file_id;
          //self.$forceUpdate();
          console.log(response.data);
        })
        .catch((error) => {
          /*if (error.response.status != 419) {
            if (error.response) {
              this.errorDoc = true;
              this.errorsDoc = error.response.data.errors.documento;
            }
          } else {
            this.errorDoc = true;
            this.error_csrf_d = true;
          }*/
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
</style>
