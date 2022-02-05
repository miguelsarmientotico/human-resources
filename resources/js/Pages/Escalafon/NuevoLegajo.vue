<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical>
              <!-- <b-tab title="Datos Generales" active title-item-class="mytab"><b-card-text>
                <b-form>
                  <b-container fluid>
                      <b-alert show variant="secondary">
                        <b-row>
                            <b-col>
                                <b-form-group id="input-group-2" label="Codigo del Personal:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.codigo"
                                    placeholder="Ingrese código"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.codigo" class="text-danger">
                                    {{ $page.props.errors.codigo }}
                                    </div>
                                </b-form-group> 
                            </b-col>
                        </b-row>
                      </b-alert>
                      <b-alert show variant="secondary">
                        <b-row>
                            <b-col>
                                <b-form-group id="input-group-3" label="Primer Nombre:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.primer_nombre"
                                    placeholder="Ingrese primer nombre"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.primer_nombre" class="text-danger">
                                    {{ $page.props.errors.primer_nombre }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                                <b-form-group id="input-group-4" label="Segundo Nombre:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.segundo_nombre"
                                    placeholder="Ingrese segundo nombre"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.segundo_nombre" class="text-danger">
                                    {{ $page.props.errors.segundo_nombre }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                                <b-form-group id="input-group-6" label="Primer Apellido:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.primer_apellido"
                                    placeholder="Ingrese primer apellido"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.primer_apellido" class="text-danger">
                                    {{ $page.props.errors.primer_apellido }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                              <b-form-group id="input-group-7" label="Segundo Apellido:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.segundo_apellido"
                                    placeholder="Ingrese segundo apellido"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.segundo_apellido" class="text-danger">
                                    {{ $page.props.errors.segundo_apellido }}
                                    </div>
                                </b-form-group>
                            </b-col>
                        </b-row>
                      </b-alert>
                      <b-alert show variant="secondary">
                        <b-row>
                            <b-col>
                                <b-form-group id="input-group-5" label="Telefono:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.telefono"
                                    placeholder="Ingrese telefono"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.telefono" class="text-danger">
                                    {{ $page.props.errors.telefono }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                                <b-form-group id="input-group-8" label="Celular:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.celular"
                                    placeholder="Ingrese celular"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.celular" class="text-danger">
                                    {{ $page.props.errors.celular }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                                <b-form-group id="input-group-10" label="Correo Institucional:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.correo_insitucional"
                                    placeholder="Ingrese correo institucional"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.correo_insitucional" class="text-danger">
                                    {{ $page.props.errors.correo_insitucional }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                                <b-form-group id="input-group-11" label="Correo Personal:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.correo_personal"
                                    placeholder="Ingrese correo personal"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.correo_personal" class="text-danger">
                                    {{ $page.props.errors.correo_personal }}
                                    </div>
                                </b-form-group>
                            </b-col>
                        </b-row>
                      </b-alert>
                      <b-alert show variant="secondary">
                        <b-row>
                            <b-col>
                                <b-form-group id="input-group-9" label="Sexo:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.sexo"
                                    placeholder="Ingrese sexo"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.sexo" class="text-danger">
                                    {{ $page.props.errors.sexo }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                                <b-form-group id="input-group-12" label="Nacionalidad:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.nacionalidad"
                                    placeholder="Ingrese nacionalidad"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.nacionalidad" class="text-danger">
                                    {{ $page.props.errors.nacionalidad }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                                <b-form-group id="input-group-13" label="Estado Civil:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.estado_civil"
                                    placeholder="Ingrese estado civil"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.estado_civil" class="text-danger">
                                    {{ $page.props.errors.estado_civil }}
                                    </div>
                                </b-form-group>
                            </b-col>
                            <b-col>
                              <b-form-group id="input-group-14" label="Edad:" label-for="input-2">
                                    <b-form-input
                                    id="input-2"
                                    v-model="legajoForm.edad"
                                    placeholder="Ingrese edad"
                                    autocomplete="off"
                                    :readonly="accion == 'Mostrar'"
                                    ></b-form-input>
                                    <div v-if="$page.props.errors.edad" class="text-danger">
                                    {{ $page.props.errors.edad }}
                                    </div>
                                </b-form-group>
                            </b-col>
                        </b-row>
                      </b-alert>
                  </b-container>
                </b-form>  
              </b-card-text>
              </b-tab> -->
              <b-tab title="Datos Principales" title-item-class="mytab">
                <!-- ASOCIANDOLO CON LA TABLA INFORMACION_ROL -->
                <b-card-text>
                  <b-container fluid>
                    <h5 style="color: #64001D;">Datos Principales del Personal</h5>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-1" label="Codigo:" label-for="input-1">
                            <b-form-input
                            id="input-1"
                            v-model="legajoForm.codigo"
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
                        <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                            <b-form-input
                            id="input-2"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese estado"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-3" label="Vinculo Laboral:" label-for="input-3">
                            <b-form-input
                            id="input-3"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese vinculo laboral"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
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
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese horas semanales"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-5" label="Categoría:" label-for="input-5">
                            <b-form-input
                            id="input-5"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese categoría"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>  
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-6" label="Observación:" label-for="input-6">
                            <b-form-input
                            id="input-6"
                            v-model="legajoForm.codigo"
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
              <b-tab title="Datos Personales" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Datos Personales -->
                  <b-container fluid>
                    <h5 style="color: #64001D;">Datos del Personal</h5>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-7" label="Tipo Documento:" label-for="input-7">
                            <b-form-input
                            id="input-7"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese tipo documento"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-8" label="Número Documento:" label-for="input-8">
                            <b-form-input
                            id="input-8"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese numero documento"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-9" label="Nombres:" label-for="input-9">
                            <b-form-input
                            id="input-9"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese nombre"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-10" label="Apellido Paterno:" label-for="input-10">
                            <b-form-input
                            id="input-10"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese apellido paterno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-11" label="Apellido Materno:" label-for="input-11">
                            <b-form-input
                            id="input-11"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese apellido materno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-12" label="Ubigeo:" label-for="input-12">
                            <b-form-input
                            id="input-11"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese codigo ubigeo"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-13" label="Pais Nacimiento:" label-for="input-13">
                            <b-form-input
                            id="input-13"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese pais nacimiento"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-14" label="Pais Actual:" label-for="input-14">
                            <b-form-input
                            id="input-14"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese pais donde reside actualmente"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-15" label="Direccion Actual:" label-for="input-15">
                            <b-form-input
                            id="input-15"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese direccion donde reside actualmente"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-16" label="Referencia Actual:" label-for="input-16">
                            <b-form-input
                            id="input-16"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese referencia donde reside actualmente"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-17" label="Direccion DNI:" label-for="input-17">
                            <b-form-input
                            id="input-17"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese direccion que registra en el dni"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-18" label="Nacionalidad:" label-for="input-18">
                            <b-form-input
                            id="input-18"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese nacionalidad"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-19" label="Sexo:" label-for="input-19">
                            <b-form-input
                            id="input-19"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese sexo"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-20" label="Edad:" label-for="input-20">
                            <b-form-input
                            id="input-20"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese edad"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-21" label="Correo Institucional:" label-for="input-21">
                            <b-form-input
                            id="input-21"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese correo insitucional"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-22" label="Correo Personal:" label-for="input-22">
                            <b-form-input
                            id="input-22"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese correo personal"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-23" label="Telefóno:" label-for="input-23">
                            <b-form-input
                            id="input-23"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese numero de telefóno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-24" label="Celular:" label-for="input-24">
                            <b-form-input
                            id="input-24"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese numero celular"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-25" label="Estado Civil:" label-for="input-25">
                          <b-form-input
                            id="input-25"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese estado civil"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-26" label="Grupo Sanguineo:" label-for="input-26">
                          <b-form-input
                            id="input-26"
                            v-model="legajoForm.codigo"
                            placeholder="Ingrese grupo sanguineo"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.codigo" class="text-danger">
                            {{ $page.props.errors.codigo }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Datos Familiares" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Datos Familiares -->
                  <h5 style="color: #64001D;">Datos Familiares del Personal</h5>
                  <b-container fluid>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-12" label="Seleccione estado civil:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-13" label="Ingrese carga familiar:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese carga familiar del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-13" label="Ingrese nombre conyugue:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese nombre conyugue del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha nacimiento:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-15" label="Ingrese lugar de nacimiento:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese lugar de nacimiento del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-16" label="Selecciona grado instruccion:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Datos de Ubicación" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Estudios Realizados -->
                  <h5 style="color: #64001D;">Datos Ubicación del Personal</h5>
                  <b-container fluid>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-17" label="Seleccione zona:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-18" label="Seleccione FACULTAD/DEPENDENCIA:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-18" label="Seleccione DEPARTAMENTO/SUBDPTO.:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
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
                        <b-form-group label-size="sm" id="input-group-19" label="Seleccione grado:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-20" label="Ingrese descripcion del grado:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese descripcion del grado del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-21" label="Seleccione institucion:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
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
                        
                      </b-col>
                      <b-col>
                        
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Subir Archivos" title-item-class="mytab">
                <b-card-text>Panel para la Subida de Archivos</b-card-text>
              </b-tab>
            </b-tabs>
          </b-card>
        </div>
        <b-container fluid>
          <b-row>
            <b-col cols="5">
            </b-col>
            <b-col>
              <b-button variant="danger"  @click="cancelar">Cancelar</b-button>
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
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "escalafon.legajos.show",
  props: ["legajo"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      legajoForm: {},

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    
    if (!this.legajo || !this.legajo.id) {
      this.accion = "Crear";
    } else {
      this.legajoForm = {
        codigo: this.legajo.codigo,
        primer_nombre: this.legajo.primer_nombre,
        segundo_nombre: this.legajo.segundo_nombre,
        primer_apellido: this.legajo.primer_apellido,
        segundo_apellido: this.legajo.segundo_apellido,
        nacionalidad: this.legajo.nacionalidad,
        sexo: this.legajo.sexo,
        correo_insitucional: this.legajo.correo_insitucional,
        correo_personal: this.legajo.correo_personal,
        telefono: this.legajo.telefono,        
        celular: this.legajo.celular,
        estado_civil: this.legajo.estado_civil,
        edad: this.legajo.edad,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("escalafon.legajos.store"), this.legajoForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.legajos.update", [this.legajo.id]), this.legajoForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.legajos.index"));
    }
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