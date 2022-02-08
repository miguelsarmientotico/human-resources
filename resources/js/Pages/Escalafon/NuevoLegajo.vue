<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical>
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
                            <b-form-select 
                              v-model="legajoForm.estado" 
                              :options="optionsEstado" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.estado" class="text-danger">
                            {{ $page.props.errors.estado }}
                            </div>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-3" label="Vinculo Laboral:" label-for="input-3">
                            <b-form-select 
                              v-model="legajoForm.vinculo_laboral" 
                              :options="optionsVinculoLaboral" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.vinculo_laboral" class="text-danger">
                            {{ $page.props.errors.vinculo_laboral }}
                            </div>
                        </b-form-group> 
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-4" label="Horas Semanales:" label-for="input-4">
                            <b-form-input
                            id="input-4"
                            v-model="legajoForm.duracion_semanal_actividades"
                            placeholder="Ingrese horas semanales"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.duracion_semanal_actividades" class="text-danger">
                            {{ $page.props.errors.duracion_semanal_actividades }}
                            </div>
                        </b-form-group> 
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-5" label="Categoría:" label-for="input-5">
                            <b-form-select 
                              v-model="legajoForm.categoria" 
                              :options="optionsCategoria" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.categoria" class="text-danger">
                            {{ $page.props.errors.categoria }}
                            </div>
                        </b-form-group>  
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-6" label="Observación:" label-for="input-6">
                            <b-form-input
                            id="input-6"
                            v-model="legajoForm.observacion"
                            placeholder="Ingrese observación"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.observacion" class="text-danger">
                            {{ $page.props.errors.observacion }}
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
                            <b-form-input
                            id="input-10"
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
                        <b-form-group id="input-group-11" label="Sexo:" label-for="input-11">
                            <b-form-select 
                              v-model="legajoForm.sexo" 
                              :options="optionsSexo" 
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
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.grupo_sanguineo" class="text-danger">
                            {{ $page.props.errors.grupo_sanguineo }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab title="Datos Familiares" title-item-class="mytab">
                <b-card-text>
                  <!-- Tab Datos Familiares -->
                  <h5 style="color: #64001D;">Datos Familiares del Cónyuge</h5>
                  <b-container fluid>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-19" label="Nombres:" label-for="input-19">
                            <b-form-input
                            id="input-19"
                            v-model="legajoForm.nombresC"
                            placeholder="Ingrese nombre del cónyuge"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.nombresC" class="text-danger">
                            {{ $page.props.errors.nombresC }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-20" label="Apellido Paterno:" label-for="input-20">
                            <b-form-input
                            id="input-20"
                            v-model="legajoForm.apellido_paternoC"
                            placeholder="Ingrese apellido paterno del cónyuge"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.apellido_paternoC" class="text-danger">
                            {{ $page.props.errors.apellido_paternoC }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-21" label="Apellido Materno:" label-for="input-21">
                            <b-form-input
                            id="input-21"
                            v-model="legajoForm.apellido_maternoC"
                            placeholder="Ingrese apellido materno del cónyuge"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.apellido_maternoC" class="text-danger">
                            {{ $page.props.errors.apellido_maternoC }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-22" label="Nacionalidad:" label-for="input-22">
                            <b-form-input
                              id="input-22"
                              v-model="legajoForm.nacionalidadC"
                              placeholder="Ingrese nacionalidad del cónyuge"
                              autocomplete="off"
                              :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.nacionalidadC" class="text-danger">
                            {{ $page.props.errors.nacionalidadC }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-23" label="Sexo:" label-for="input-23">
                            <b-form-select 
                              v-model="legajoForm.sexoC" 
                              :options="optionsSexo" 
                              class="mt-0">
                            </b-form-select>
                            <div v-if="$page.props.errors.sexoC" class="text-danger">
                            {{ $page.props.errors.sexoC }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-24" label="Edad:" label-for="input-24">
                            <b-form-input
                              id="input-24"
                              v-model="legajoForm.edadC"
                              placeholder="Ingrese edad del cónyuge"
                              autocomplete="off"
                              :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.edadC" class="text-danger">
                            {{ $page.props.errors.edadC }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-25" label="Correo Personal:" label-for="input-25">
                            <b-form-input
                            id="input-25"
                            v-model="legajoForm.correo_principalC"
                            placeholder="Ingrese correo personal del cónyuge"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.correo_principalC" class="text-danger">
                            {{ $page.props.errors.correo_principalC }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-26" label="Telefóno:" label-for="input-26">
                            <b-form-input
                            id="input-26"
                            v-model="legajoForm.telefonoC"
                            placeholder="Ingrese numero de telefóno del cónyuge"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.telefonoC" class="text-danger">
                            {{ $page.props.errors.telefonoC }}
                            </div>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-27" label="Celular:" label-for="input-27">
                            <b-form-input
                            id="input-27"
                            v-model="legajoForm.celularC"
                            placeholder="Ingrese numero celular del cónyuge"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.celularC" class="text-danger">
                            {{ $page.props.errors.celularC }}
                            </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </b-container>
                  <h5 style="color: #64001D;">Datos Familiares de los hijos</h5>
                  <b-container fluid>
                    <tabs-familia></tabs-familia>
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
import TabsFamilia from "@/Layouts/TabsFamilia";

export default {
  name: "escalafon.legajos.show",
  props: ["legajo", "persona"],
  components: {
    AdminLayout,
    TabsFamilia,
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
      ],
      optionsSexo: [
          { value: 'MASCULINO', text: 'MASCULINO' },
          { value: 'FEMENINO', text: 'FEMENINO' }
      ],
      optionEstadoCivil: [
          { value: 'SOLTERO', text: 'SOLTERO' },
          { value: 'CASADO', text: 'CASADO' },
          { value: 'VIUDO', text: 'VIUDO' },
          { value: 'DIVORCIADO', text: 'DIVORCIADO' },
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
      optionsEstado: [        
        { value: 'HABILITADO', text: 'HABILITADO' },
        { value: 'DESHABILITADO', text: 'DESHABILITADO' },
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
        
      ]
      
      // datapicker'
    };
  },
  created() {
    
    if (!this.legajo || !this.legajo.id) {
      this.accion = "Crear";
    } else {
      this.legajoForm = {
        id: 1,
        codigo: this.legajo.codigo,
        estado: this.legajo.estado,
        vinculo_laboral: this.legajo.vinculo_laboral,
        duracion_semanal_actividades: this.legajo.duracion_semanal_actividades,
        categoria: this.legajo.categoria,
        observacion: this.legajo.observacion,
        cargo_laboral_id: 1,
        estudio_id: 1,
        historial_id: 1,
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
//      CONYUGUE
        nombresC: this.legajo.nombresC,
        apellido_paternoC: this.legajo.apellido_paternoC,
        apellido_maternoC: this.legajo.apellido_maternoC,
        nacionalidadC: this.legajo.nacionalidadC,
        sexoC: this.legajo.sexoC,
        edadC: this.legajo.edadC,
        correo_principalC: this.legajo.correo_principalC,
        telefonoC: this.legajo.telefonoC,
        celularC: this.legajo.celularC,
        // codigo: this.legajo.codigo,
        // primer_nombre: this.legajo.primer_nombre,
        // segundo_nombre: this.legajo.segundo_nombre,
        // primer_apellido: this.legajo.primer_apellido,
        // segundo_apellido: this.legajo.segundo_apellido,
        // nacionalidad: this.legajo.nacionalidad,
        // sexo: this.legajo.sexo,
        // correo_insitucional: this.legajo.correo_insitucional,
        // correo_personal: this.legajo.correo_personal,
        // telefono: this.legajo.telefono,        
        // celular: this.legajo.celular,
        // estado_civil: this.legajo.estado_civil,
        // edad: this.legajo.edad,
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
