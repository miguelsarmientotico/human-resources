<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical>
              <b-tab title="Datos Generales" active title-item-class="mytab"><b-card-text>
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
                            <!-- <b-col>
                              123
                            </b-col>
                            <b-col>
                              123
                            </b-col>                    
                            <b-col>
                              123
                            </b-col> -->
                        </b-row>
                      </b-alert>
                      <b-alert show variant="secondary">
                        <!-- <h6 class="alert-heading">Información Personal</h6> -->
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
                        <!-- <h6 class="alert-heading">Contacto</h6> -->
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
                        <!-- <h6 class="alert-heading">Datos del Personal</h6> -->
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
              </b-tab>
              <b-tab title="Datos Principales" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab datos Principales -->
                  <b-container fluid>
                    <!-- <b-alert show variant="dark">
                      <h6 style="color: #64001D;">Ingrese todos los datos principales del trabajador</h6>
                    </b-alert> -->
                    <h5 style="color: #64001D;">Datos Principales del Personal</h5>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-2" label="Código:" label-for="input-2">
                          <b-form-input
                          id="input-2"
                          size="sm"
                          placeholder="Ingrese código del personal"
                          autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-2" label="Categoría:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-1" label="Fecha Ingreso:" label-for="input-2">
                          <b-form-datepicker
                          size="sm"
                          class="mb-2">
                          </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-2" label="Seleccione el cargo:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-2" label="Fecha ingreso cargo:" label-for="input-2">
                          <b-form-datepicker 
                          size="sm"
                          class="mb-2">
                          </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-4" label="Fecha cese:" label-for="input-2">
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
              <b-tab title="Datos Personales" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Datos Personales -->
                  <b-container fluid>
                    <h5 style="color: #64001D;">Datos del Personal</h5>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-2" label="Domicilio:" label-for="input-2">
                          <b-form-input
                          id="input-2"
                          size="sm"
                          placeholder="Ingrese domicilio del personal"
                          autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-5" label="Fecha nacimiento:" label-for="input-2">
                          <b-form-datepicker 
                          size="sm"
                          class="mb-2">
                          </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-4" label="Lugar:" label-for="input-2">
                          <b-form-input
                          id="input-2"
                          size="sm"
                          placeholder="Ingrese lugar del personal"
                          autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-5" label="Telefono:" label-for="input-2">
                          <b-form-input
                          id="input-2"
                          size="sm"
                          placeholder="Ingrese telefono del personal"
                          autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-6" label="Seleccione grupo sanguineo:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-7" label="Seleccione sexo:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-8" label="Seleccione tipo brevete:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-9" label="Seleccione tipo de documento:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-10" label="Ingrese numero de documento:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese numero de documento del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-11" label="Ingrese domicilio:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese domicilio del dni del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-11" label="Ingrese lugar nacimiento:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese lugar nacimiento del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-11" label="Ingrese ubicacion:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            size="sm"
                            placeholder="Ingrese domicilio actual del personal"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group> 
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
              <b-tab title="Datos del Cargo" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Estudios Realizados -->
                  <h5 style="color: #64001D;">Datos del Cargo</h5>
                  <b-container fluid>
                    <div class="card-body">
                      <b-form>
                        <b-form-group id="input-group-2" label="Nombre del Cargo:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            v-model="cargoLaboralForm.nombre"
                            placeholder="Cargo Laboral"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                          >
                          </b-form-input>
                          <div v-if="$page.props.errors.descripcion" class="text-danger">
                            {{ $page.props.errors.descripcion }}
                          </div>
                        </b-form-group>
                        <b-form-group id="input-group-3" label="Dependencia:" label-for="input-2">
                          <b-form-input
                            id="input-2"
                            v-model="cargoLaboralForm.dependencia"
                            placeholder="Dependencia"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                          ></b-form-input>
                          <div v-if="$page.props.errors.sigla" class="text-danger">
                            {{ $page.props.errors.sigla }}
                          </div>
                        </b-form-group>
                        <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                          Registrar
                        </b-button>
                      </b-form>
                    </div>
                    <table-cargo-laboral/>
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
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-21" label="Seleccione Fecha de Obtencion:" label-for="input-2">
                          <b-form-select
                            size="sm"
                            v-model="selected"
                            :options="options">
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-table
                      ref="tbl_cargos"
                      show-empty
                      striped
                      hover
                      bordered
                      small
                      responsive
                      stacked="md"
                      :items="myProviderCargos"
                      :fields="fields"
                      :current-page="currentPage"
                      :per-page="perPage"
                      :filter="filter"
                      :sort-by.sync="sortBy"
                      :sort-desc.sync="sortDesc"
                      :sort-direction="sortDirection"
                      @filtered="onFiltered"
                      empty-text="No hay Usuarios para mostrar"
                      empty-filtered-text="No hay usuarios que coincidan con su búsqueda."
                    >
                      <template v-slot:cell(condicion)="row">
                        <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(estado)="row">
                        <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(acciones)="row">
                        <inertia-link
                          v-if="!row.item.deleted_at"
                          class="btn btn-primary btn-sm"
                          :href="route('admin.usuarios', row.item.id)"
                        >
                          <b-icon icon="eye"></b-icon>
                        </inertia-link>
                        <b-button
                          v-if="!row.item.deleted_at"
                          variant="danger"
                          size="sm"
                          title="Eliminar"
                          @click="eliminar(row.item)"
                        >
                          <b-icon icon="trash"></b-icon>
                        </b-button>
                        <b-button
                          v-else
                          variant="success"
                          size="sm"
                          title="Restaurar"
                          @click="restaurar(row.item)"
                        >
                          <b-icon icon="check"></b-icon>
                        </b-button>
                      </template>
                    </b-table>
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
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Inicio de Contrato:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Fin de Contrato:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                    </b-row>
                    <b-table
                      ref="tbl_cargos"
                      show-empty
                      striped
                      hover
                      bordered
                      small
                      responsive
                      stacked="md"
                      :items="myProviderCargos"
                      :fields="fields"
                      :current-page="currentPage"
                      :per-page="perPage"
                      :filter="filter"
                      :sort-by.sync="sortBy"
                      :sort-desc.sync="sortDesc"
                      :sort-direction="sortDirection"
                      @filtered="onFiltered"
                      empty-text="No hay Usuarios para mostrar"
                      empty-filtered-text="No hay usuarios que coincidan con su búsqueda."
                    >
                      <template v-slot:cell(condicion)="row">
                        <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(estado)="row">
                        <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(acciones)="row">
                        <inertia-link
                          v-if="!row.item.deleted_at"
                          class="btn btn-primary btn-sm"
                          :href="route('admin.usuarios', row.item.id)"
                        >
                          <b-icon icon="eye"></b-icon>
                        </inertia-link>
                        <b-button
                          v-if="!row.item.deleted_at"
                          variant="danger"
                          size="sm"
                          title="Eliminar"
                          @click="eliminar(row.item)"
                        >
                          <b-icon icon="trash"></b-icon>
                        </b-button>
                        <b-button
                          v-else
                          variant="success"
                          size="sm"
                          title="Restaurar"
                          @click="restaurar(row.item)"
                        >
                          <b-icon icon="check"></b-icon>
                        </b-button>
                      </template>
                    </b-table>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Subir Archivos" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Tiempo de Servicios -->
                  <h5 style="color: #64001D;">Tiempo de Servicios del Personal</h5>
                  <b-container fluid>
                    <b-row>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Inicio de Contrato:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group label-size="sm" id="input-group-14" label="Fecha Fin de Contrato:" label-for="input-2">
                            <b-form-datepicker
                            size="sm"
                            class="mb-2">
                            </b-form-datepicker>
                        </b-form-group> 
                      </b-col>
                    </b-row>
                    <b-table
                      ref="tbl_cargos"
                      show-empty
                      striped
                      hover
                      bordered
                      small
                      responsive
                      stacked="md"
                      :items="myProviderCargos"
                      :fields="fields"
                      :current-page="currentPage"
                      :per-page="perPage"
                      :filter="filter"
                      :sort-by.sync="sortBy"
                      :sort-desc.sync="sortDesc"
                      :sort-direction="sortDirection"
                      @filtered="onFiltered"
                      empty-text="No hay Usuarios para mostrar"
                      empty-filtered-text="No hay usuarios que coincidan con su búsqueda."
                    >
                      <template v-slot:cell(condicion)="row">
                        <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(estado)="row">
                        <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(acciones)="row">
                        <inertia-link
                          v-if="!row.item.deleted_at"
                          class="btn btn-primary btn-sm"
                          :href="route('admin.usuarios', row.item.id)"
                        >
                          <b-icon icon="eye"></b-icon>
                        </inertia-link>
                        <b-button
                          v-if="!row.item.deleted_at"
                          variant="danger"
                          size="sm"
                          title="Eliminar"
                          @click="eliminar(row.item)"
                        >
                          <b-icon icon="trash"></b-icon>
                        </b-button>
                        <b-button
                          v-else
                          variant="success"
                          size="sm"
                          title="Restaurar"
                          @click="restaurar(row.item)"
                        >
                          <b-icon icon="check"></b-icon>
                        </b-button>
                      </template>
                    </b-table>
                  </b-container>
                </b-card-text>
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
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.legajos.show",
  props: ["legajo"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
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
