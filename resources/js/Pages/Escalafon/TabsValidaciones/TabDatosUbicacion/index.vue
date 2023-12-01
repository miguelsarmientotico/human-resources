<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <b-card
      style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
      border-variant="dark"
      header-border-variant="dark"
      header= "Datos Personales del Trabajador"
      header-text-variant="white"
      header-tag="header"
      header-bg-variant="darkred"
      body-bg-variant="white"
      body-border-variant="dark"
      footer=" "
      footer-tag="footer"
      footer-bg-variant="darkred"
      footer-border-variant="dark"
      align="center"
    >
      <b-card-text>
        <!-- Header and footers variants. -->
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Nombres:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.nombres}} </b>
            </span>
          </b-col>
        </b-row>
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Apellido Paterno:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.apellido_paterno}} </b>
            </span>
          </b-col>
        </b-row>
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Apellido Materno:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.apellido_materno}} </b>
            </span>
          </b-col>
        </b-row>
      </b-card-text>
    </b-card>
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item active">{{ accionN }} Dependencia</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
            </b-button>
            <b-modal id="modal-observacion" size="xl" centered title="Observaciones" @ok="cambiar_observacion">
              <p class="my-4">
                <b-form-textarea id="textarea" v-model="tempObservacion.observacion"
                  placeholder="Descripcion de la Obsernacion..." rows="3" max-rows="6"></b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">
            <inertia-link :href="route('escalafon.validaciones.specific',1)">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>
        </b-row>
      </div>
    </div>
    <b-card bg-variant="default" header="Observaciones" class="text-center">
      <b-card-text>{{tempObservacion.observacion}}</b-card-text>
    </b-card>
    <div class="card">
      <b-row>
        <b-col>
          <b-row>
            <b-col>
              <b-row class="text-center">
                <b-col>
                  <span class="p-2 text-white d-block bg-primary">Direccion de Nacimiento</span>
                </b-col>
              </b-row>
              <div v-if="tempDireccionN.ubigeo_id" class="card-header">
                <b-form>
                  <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
                    <b-form-select 
                    id="input-10" 
                    v-model="ubigeoLocalDomicilio.pais" 
                      v-on:change="selectedUbigeo(ubigeoLocalNacimiento,'pais')"
                    :disabled="accionN == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeosPaises()" :key="ubigeo.id" :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group 
                    id="input-group-2" 
                    label="Departamento:" 
                    label-for="input-2"
                  >
                    <b-form-select 
                      id="input-10" 
                      v-model="ubigeoLocalNacimiento.departamento"
                      v-on:change="selectedUbigeo(ubigeoLocalNacimiento,'departamento')"
                      :disabled="accionN == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalNacimiento.pais)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Provincia:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalNacimiento.provincia"
                      v-on:change="selectedUbigeo(ubigeoLocalNacimiento,'provincia')"
                      :disabled="accionN == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalNacimiento.departamento)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Distrito:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalNacimiento.distrito"
                      :disabled="accionN == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalNacimiento.provincia)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>

                  </b-form-group>
                  <b-button v-if="accionN == 'Crear'" @click="registrar" variant="success">
                    Registrar
                  </b-button>
                  <b-button v-else-if="accionN == 'Mostrar'" @click="accionN = 'Editar'" variant="warning">Editar
                  </b-button>
                  <b-button v-else-if="accionN == 'Editar'" @click="actualizarN" variant="success">
                    Actualizar
                  </b-button>
                </b-form>
              </div>
              <div v-else>
                No existen datos registrados
              </div>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-row class="text-center">
                <b-col>
                  <span class="p-2 text-white d-block bg-primary">Direccion del Domicilio Actual</span>
                </b-col>
              </b-row>
              <div v-if="tempDireccionU.ubigeo_id" class="card-header">
                <b-form>
                  <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDomicilio.pais" 
                    disabled
                    >
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeosPaises()" :key="ubigeo.id" :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Departamento:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDomicilio.departamento"
                      :disabled="accionU == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalDomicilio.pais)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Provincia:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDomicilio.provincia"
                      :disabled="accionU == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalDomicilio.departamento)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Distrito:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDomicilio.distrito"
                      :disabled="accionU == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalDomicilio.provincia)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>

                  </b-form-group>
                  <b-row>
                    <b-col>
                      <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                        :state="validar_direccionDA" class="label" invalid-feedback="Indique dirección">
                        <b-form-input id="input-25" v-model="tempDireccionU.direccion" placeholder="Ingrese dirección"
                          :formatter="formatter" :readonly="accionU == 'Mostrar'" autocomplete="off" class="input" trim>
                        </b-form-input>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                        :state="validar_referenciaDA" class="label" invalid-feedback="Indique referencia">
                        <b-form-input id="input-26" v-model="tempDireccionU.referencia" placeholder="Ingrese referencia"
                          autocomplete="off" :formatter="formatter" :readonly="accionU == 'Mostrar'" class="input" trim>
                        </b-form-input>
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <b-button v-if="accionU == 'Crear'" @click="registrar" variant="success">
                    Registrar
                  </b-button>
                  <b-button v-else-if="accionU == 'Mostrar'" @click="accionU = 'Editar'" variant="warning">Editar
                  </b-button>
                  <b-button v-else-if="accionU == 'Editar'" @click="actualizarU" variant="success">
                    Actualizar
                  </b-button>
                </b-form>
              </div>
              <div v-else>
                No existen datos registrados
              </div>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-row class="text-center">
                <b-col>
                  <span class="p-2 text-white d-block bg-primary">Direccion que registra en su DNI</span>
                </b-col>
              </b-row>
              <div v-if="tempDireccionD.ubigeo_id" class="card-header">
                <b-form>
                  <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDNI.pais" disabled>
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeosPaises()" :key="ubigeo.id" :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Departamento:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDNI.departamento" :disabled="accionD == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalDNI.pais)" :key="ubigeo.id" :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Provincia:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDNI.provincia" :disabled="accionD == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalDNI.departamento)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Distrito:" label-for="input-2">
                    <b-form-select id="input-10" v-model="ubigeoLocalDNI.distrito" :disabled="accionD == 'Mostrar'">
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione...
                        </option>
                      </template>
                      <option v-for="ubigeo in getUbigeos(ubigeoLocalDNI.provincia)" :key="ubigeo.id"
                        :value="ubigeo.id">
                        {{ ubigeo.description }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>

                  </b-form-group>
                  <b-row>
                    <b-col>
                      <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                        :state="validar_direccionDA" class="label" invalid-feedback="Indique dirección">
                        <b-form-input id="input-25" v-model="tempDireccionD.direccion" placeholder="Ingrese dirección"
                          :formatter="formatter" :readonly="accionD == 'Mostrar'" autocomplete="off" class="input" trim>
                        </b-form-input>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                        :state="validar_referenciaDA" class="label" invalid-feedback="Indique referencia">
                        <b-form-input id="input-26" v-model="tempDireccionD.referencia" placeholder="Ingrese referencia"
                          autocomplete="off" :formatter="formatter" :readonly="accionD == 'Mostrar'" class="input" trim>
                        </b-form-input>
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <b-button v-if="accionD == 'Crear'" @click="registrar" variant="success">
                    Registrar
                  </b-button>
                  <b-button v-else-if="accionD == 'Mostrar'" @click="accionD = 'Editar'" variant="warning">Editar
                  </b-button>
                  <b-button v-else-if="accionD == 'Editar'" @click="actualizarD" variant="success">
                    Actualizar
                  </b-button>
                </b-form>
              </div>
              <div v-else>
                No existen datos registrados
              </div>
            </b-col>
          </b-row>
        </b-col>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-primary">Informacion Anterior</span>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-row class="text-center">
                <b-col>
                  <span class="p-2 text-white d-block bg-primary">Direccion de Nacimiento</span>
                </b-col>
              </b-row>
              <div v-if="direccion_N && direccion_N.ubigeo_info && direccion_N.ubigeo_info.ubigeo_parent && direccion_N.ubigeo_info.ubigeo_parent.ubigeo_parent && direccion_N.ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent" class="card-header">
                <b-form>
                  <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
                    {{direccion_N.ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Departamento:" label-for="input-2">
                    {{direccion_N.ubigeo_info.ubigeo_parent.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Provincia:" label-for="input-2">
                    {{direccion_N.ubigeo_info.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Distrito:" label-for="input-2">
                    {{direccion_N.ubigeo_info.description}}
                  </b-form-group>
                </b-form>
              </div>
              <div v-else>
                No existe Datos Registrados
              </div>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-row class="text-center">
                <b-col>
                  <span class="p-2 text-white d-block bg-primary">Direccion del Domicilio Actual</span>
                </b-col>
              </b-row>
              <div v-if="direccion_U && direccion_U.ubigeo_info && direccion_U.ubigeo_info.ubigeo_parent && direccion_U.ubigeo_info.ubigeo_parent.ubigeo_parent && direccion_U.ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent" class="card-header">
                <b-form>
                  <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
                    {{direccion_U.ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Departamento:" label-for="input-2">
                    {{direccion_U.ubigeo_info.ubigeo_parent.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Provincia:" label-for="input-2">
                    {{direccion_U.ubigeo_info.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Distrito:" label-for="input-2">
                    {{direccion_U.ubigeo_info.description}}
                  </b-form-group>
                  <b-row>
                    <b-col>
                      <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                        :state="validar_direccionDA" class="label" invalid-feedback="Indique dirección">
                        {{direccion_U.direccion}}
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                        :state="validar_referenciaDA" class="label" invalid-feedback="Indique referencia">
                        {{direccion_U.referencia}}
                      </b-form-group>
                    </b-col>
                  </b-row>
                </b-form>
              </div>
              <div v-else>
                No existen datos registrados
              </div>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-row class="text-center">
                <b-col>
                  <span class="p-2 text-white d-block bg-primary">Direccion que registra en su DNI</span>
                </b-col>
              </b-row>
              <div v-if="direccion_D && direccion_D.ubigeo_info && direccion_D.ubigeo_info.ubigeo_parent && direccion_D.ubigeo_info.ubigeo_parent.ubigeo_parent && direccion_D.ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent" class="card-header">
                <b-form>
                  <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
                    {{direccion_D.ubigeo_info.ubigeo_parent.ubigeo_parent.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Departamento:" label-for="input-2">
                    {{direccion_D.ubigeo_info.ubigeo_parent.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Provincia:" label-for="input-2">
                    {{direccion_D.ubigeo_info.ubigeo_parent.description}}
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Distrito:" label-for="input-2">
                    {{direccion_D.ubigeo_info.description}}
                  </b-form-group>
                  <b-row>
                    <b-col>
                      <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                        :state="validar_direccionDA" class="label" invalid-feedback="Indique dirección">
                        {{direccion_D.direccion}}
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                        :state="validar_referenciaDA" class="label" invalid-feedback="Indique referencia">
                        {{direccion_D.referencia}}
                      </b-form-group>
                    </b-col>
                  </b-row>
                </b-form>
              </div>
              <div v-else>
                No existen datos registrados
              </div>
            </b-col>
          </b-row>
        </b-col>
      </b-row>
    </div>
    <div class="card">
      <b-row>
        <b-col>
          <div class="card-header">
            <b-row class="text-center">
              <b-col>
                <b-button variant="success" @click="completo">Completo</b-button>
              </b-col>
              <b-col>
                <b-button variant="danger" @click="incompleto">Incompleto</b-button>
              </b-col>
            </b-row>
          </div>
        </b-col>
      </b-row>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";
export default {
  name: "escalafon.dependencias.show",
  props: ["validacion", "info_validacion", "info_validaciones", "temp_direccion_N", "temp_direccion_U", "temp_direccion_D", "ubigeos", "direccion_N", "direccion_U", "direccion_D", "persona"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    return {
      accionN: "",
      accionU: "",
      accionD: "",
      tempObservacion: {
        observacion: ""
      },
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [
        { value: null, text: 'Seleccione una opcion' }
      ],
      // datapicker'
      optionPais: [],
      ubigeoLocalNacimiento: {
        pais: null,
        departamento: null,
        provincia: null,
        distrito: null,
        isNacional: false,
      },
      ubigeoLocalDomicilio: {
        pais: null,
        departamento: null,
        provincia: null,
        distrito: null,
        isNacional: false,
      },
      ubigeoLocalDNI: {
        pais: null,
        departamento: null,
        provincia: null,
        distrito: null,
        isNacional: false,
      },
      form_nacimiento: {
        ubigeo_id: null,
        direccion: "ND",
        referencia: "ND",
        tipo: 'N',
        persona_id: this.persona_id,
      },
      form_direccion: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
        tipo: 'U',
        persona_id: this.persona_id,
      },
      form_dni: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
        tipo: 'D',
        persona_id: this.persona_id,
      },
      form: {
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
        paisDA: "PERU",
        departamentoDA: null,
        provinciaDA: null,
        paisDNI: "PERU",
        departamentoDNI: null,
        provinciaDNI: null,
      },
      optionPais: [],
      optionDepartamentoN: [],
      optionDepartamentoDA: [],
      optionDepartamentoDNI: [],
      optionProvinciaN: [],
      optionProvinciaDA: [],
      optionProvinciaDNI: [],
      optionDistritoN: [],
      optionDistritoDA: [],
      optionDistritoDNI: [],
      state_registro: false,
      tempDireccionN: {},
      tempDireccionU: {},
      tempDireccionD: {},
    };
  },
  created() {
      this.tempObservacion.observacion = this.info_validacion.observacion;
    if (!this.temp_direccion_N || !this.temp_direccion_U || !this.temp_direccion_D) {
      this.accion = "Crear";
    } else {
      this.tempDireccionN = { ...this.temp_direccion_N };
      this.tempDireccionU = { ...this.temp_direccion_U };
      this.tempDireccionD = { ...this.temp_direccion_D };
      console.log('Direccion N', this.tempDireccionN);
      console.log('Direccion U', this.tempDireccionU);
      console.log('Direccion D', this.tempDireccionD);
      const nacionalidadN = this.ubigeos.find(element => element.id === this.tempDireccionN.ubigeo_id);
      const nacionalidadU = this.ubigeos.find(element => element.id === this.tempDireccionU.ubigeo_id);
      const nacionalidadD = this.ubigeos.find(element => element.id === this.tempDireccionD.ubigeo_id);
      try {
        if (nacionalidadN.flag_upda) {
          const ubigeoDistrito = this.ubigeos.find(element => element.id === this.tempDireccionN.ubigeo_id);
          console.log('ubigeo distrito', ubigeoDistrito);
          const ubigeoProvincia = this.ubigeos.find(element => element.id === ubigeoDistrito.parent_id);
          console.log('ubigeo provincia', ubigeoProvincia);
          const ubigeoDepartamento = this.ubigeos.find(element => element.id === ubigeoProvincia.parent_id);
          console.log('ubigeo departamento', ubigeoDepartamento);
          const ubigeoPais = this.ubigeos.find(element => element.id === ubigeoDepartamento.parent_id);
          console.log('ubigeo distrito', ubigeoPais);
          this.ubigeoLocalNacimiento = {
            distrito: ubigeoDistrito.id,
            provincia: ubigeoProvincia.id,
            departamento: ubigeoDepartamento.id,
            pais: ubigeoPais.id,
          }
          this.tempDireccionN.status = false;
        }
        else {
          console.log('pais');
          this.ubigeoLocalNacimiento = {
            pais: this.tempDireccionN.ubigeo_id,
          }
        }
        if (nacionalidadU.flag_upda) {
          const ubigeoDistrito = this.ubigeos.find(element => element.id === this.tempDireccionU.ubigeo_id);
          console.log('ubigeo distrito', ubigeoDistrito);
          const ubigeoProvincia = this.ubigeos.find(element => element.id === ubigeoDistrito.parent_id);
          console.log('ubigeo provincia', ubigeoProvincia);
          const ubigeoDepartamento = this.ubigeos.find(element => element.id === ubigeoProvincia.parent_id);
          console.log('ubigeo departamento', ubigeoDepartamento);
          const ubigeoPais = this.ubigeos.find(element => element.id === ubigeoDepartamento.parent_id);
          console.log('ubigeo distrito', ubigeoPais);
          this.ubigeoLocalDomicilio = {
            distrito: ubigeoDistrito.id,
            provincia: ubigeoProvincia.id,
            departamento: ubigeoDepartamento.id,
            pais: ubigeoPais.id,
          }
          this.tempDireccionU.status = false;
        }
        else {
          console.log('pais');
          this.ubigeoLocalDomicilio = {
            pais: this.tempDireccionU.ubigeo_id,
          }
        }
        if (nacionalidadD.flag_upda) {
          const ubigeoDistrito = this.ubigeos.find(element => element.id === this.tempDireccionD.ubigeo_id);
          console.log('ubigeo distrito', ubigeoDistrito);
          const ubigeoProvincia = this.ubigeos.find(element => element.id === ubigeoDistrito.parent_id);
          console.log('ubigeo provincia', ubigeoProvincia);
          const ubigeoDepartamento = this.ubigeos.find(element => element.id === ubigeoProvincia.parent_id);
          console.log('ubigeo departamento', ubigeoDepartamento);
          const ubigeoPais = this.ubigeos.find(element => element.id === ubigeoDepartamento.parent_id);
          console.log('ubigeo distrito', ubigeoPais);
          this.ubigeoLocalDNI = {
            distrito: ubigeoDistrito.id,
            provincia: ubigeoProvincia.id,
            departamento: ubigeoDepartamento.id,
            pais: ubigeoPais.id,
          }
          this.tempDireccionD.status = false;
        }
        else {
          console.log('pais');
          this.ubigeoLocalDNI = {
            pais: this.tempDireccionD.ubigeo_id,
          }
        }
      }
      catch (e) {
        console.log(e);
      }
      this.accionN = "Mostrar";
      this.accionU = "Mostrar";
      this.accionD = "Mostrar";
    }
  },
  watch: {
    "form.departamentoN"(val) {
      if (val != null) {
        this.loadProvinciasN(val);
        if (this.accion == 'Crear' || this.accion == 'Editar') {
          this.form.provinciaN = null;
          this.form_nacimiento.ubigeo_id = null;
        }
      }
    },
    "form.departamentoDA"(val) {
      if (val != null) {
        this.loadProvinciasDA(val);
        if (this.accion == 'Crear' || this.accion == 'Editar') {
          this.form.provinciaDA = null;
          this.form_direccion.ubigeo_id = null;
        }
      }
    },
    "form.departamentoDNI"(val) {
      if (val != null) {
        this.loadProvinciasDNI(val);
        if (this.accion == 'Crear' || this.accion == 'Editar') {
          this.form.provinciaDNI = null;
          this.form_dni.ubigeo_id = null;
        }
      }
    },
    "form.provinciaN"(val) {
      if (val != null) {
        this.loadDistritosN(val);
        if (this.accion == 'Crear' || this.accion == 'Editar') {
          this.form_nacimiento.ubigeo_id = null;
        }
      }
    },
    "form.provinciaDA"(val) {
      if (val != null) {
        this.loadDistritosDA(val);
        if (this.accion == 'Crear' || this.accion == 'Editar') {
          this.form_direccion.ubigeo_id = null;
        }
      }
    },
    "form.provinciaDNI"(val) {
      if (val != null) {
        this.loadDistritosDNI(val);
        if (this.accion == 'Crear' || this.accion == 'Editar') {
          this.form_dni.ubigeo_id = null;
        }
      }
    },
    "form.paisN"(val) {
      if (this.form.paisN != "PERU") {
        if (this.optionPais.length) {
          var found = this.optionPais.find((element) => element.value == this.form.paisN);
          this.form_nacimiento.ubigeo_id = found.id;
        }
      } else {
        this.form.departamentoN = null;
        this.form.provinciaN = null;
        this.form_nacimiento.ubigeo_id = null;
      }
    },
    "form.paisDA"(val) {
      if (this.form.paisDA != "PERU") {
        if (this.optionPais.length) {
          var found = this.optionPais.find((element) => element.value == this.form.paisDA);
          this.form_direccion.ubigeo_id = found.id;
        }
      } else {
        this.form.departamentoDA = null;
        this.form.provinciaDA = null;
        this.form_direccion.ubigeo_id = null;
      }
    },
    "form.paisDNI"(val) {
      if (this.form.paisDNI != "PERU") {
        if (this.optionPais.length) {
          var found = this.optionPais.find((element) => element.value == this.form.paisDNI);
          this.form_dni.ubigeo_id = found.id;
        }
      } else {
        this.form.departamentoDNI = null;
        this.form.provinciaDNI = null;
        this.form_dni.ubigeo_id = null;
      }
    },
  },
  computed: {
    // NACIMIENTOS
    validar_departamentoN() {
      return (this.state_registro && this.form.departamentoN == null) ? false : true;
    },
    validar_provinciaN() {
      return (this.state_registro && this.form.provinciaN == null) ? false : true;
    },
    validar_distritoN() {
      return (this.state_registro && this.form_nacimiento.ubigeo_id == null) ? false : true;
    },
    validar_direccionN() {
      if (this.state_registro)
        return (this.form_nacimiento.direccion == null) ? false : this.form_nacimiento.direccion.length > 0 && this.form_nacimiento.direccion.length < 251;
      return (this.form_nacimiento.direccion == null) ? null : this.form_nacimiento.direccion.length > 0 && this.form_nacimiento.direccion.length < 251;
    },
    validar_referenciaN() {
      if (this.state_registro)
        return (this.form_nacimiento.referencia == null) ? false : this.form_nacimiento.referencia.length > 0 && this.form_nacimiento.referencia.length < 251;
      return (this.form_nacimiento.referencia == null) ? null : this.form_nacimiento.referencia.length > 0 && this.form_nacimiento.referencia.length < 251;
    },
    // DIRECCION ACTUAL
    validar_departamentoDA() {
      return (this.state_registro && this.form.departamentoDA == null) ? false : true;
    },
    validar_provinciaDA() {
      return (this.state_registro && this.form.provinciaDA == null) ? false : true;
    },
    validar_distritoDA() {
      return (this.state_registro && this.form_direccion.ubigeo_id == null) ? false : true;
    },
    validar_direccionDA() {
      if (this.state_registro)
        return (this.form_direccion.direccion == null) ? false : this.form_direccion.direccion.length > 0 && this.form_direccion.direccion.length < 251;
      return (this.form_direccion.direccion == null) ? null : this.form_direccion.direccion.length > 0 && this.form_direccion.direccion.length < 251;
    },
    validar_referenciaDA() {
      if (this.state_registro)
        return (this.form_direccion.referencia == null) ? false : this.form_direccion.referencia.length > 0 && this.form_direccion.referencia.length < 251;
      return (this.form_direccion.referencia == null) ? null : this.form_direccion.referencia.length > 0 && this.form_direccion.referencia.length < 251;
    },
    // DNI
    validar_departamentoDNI() {
      return (this.state_registro && this.form.departamentoDNI == null) ? false : true;
    },
    validar_provinciaDNI() {
      return (this.state_registro && this.form.provinciaDNI == null) ? false : true;
    },
    validar_distritoDNI() {
      return (this.state_registro && this.form_dni.ubigeo_id == null) ? false : true;
    },
    validar_direccionDNI() {
      if (this.state_registro)
        return (this.form_dni.direccion == null) ? false : this.form_dni.direccion.length > 0 && this.form_dni.direccion.length < 251;
      return (this.form_dni.direccion == null) ? null : this.form_dni.direccion.length > 0 && this.form_dni.direccion.length < 251;
    },
    validar_referenciaDNI() {
      if (this.state_registro)
        return (this.form_dni.referencia == null) ? false : this.form_dni.referencia.length > 0 && this.form_dni.referencia.length < 251;
      return (this.form_dni.referencia == null) ? null : this.form_dni.referencia.length > 0 && this.form_dni.referencia.length < 251;
    },
  },
  methods: {
    selectedUbigeo(ubigeo_json, propiedad){
      if(propiedad==='provincia'){
          ubigeo_json[`distrito`] = null;
      }
      if(propiedad==='departamento'){
          ubigeo_json[`provincia`] = null;
          ubigeo_json[`distrito`] = null;
      }
      if(propiedad==='pais'){
          ubigeo_json[`departamento`] = null;
          ubigeo_json[`provincia`] = null;
          ubigeo_json[`distrito`] = null;
      }
    },
    getUbigeosPaises() {
      return this.ubigeos.filter(ubigeo => ubigeo.parent_id === null);
    },
    getUbigeos(uSelected) {
      return this.ubigeos.filter(ubigeo => ubigeo.parent_id === uSelected);
    },
    getUbigeosPaisesNot() {
      return this.ubigeos.filter(ubigeo => ubigeo.id !== 1 && ubigeo.parent_id === null && ubigeo.flag_upda !== true);
    },
    getUbigeos(uSelected) {
      return this.ubigeos.filter(ubigeo => ubigeo.parent_id === uSelected);
    },
    validar() {
      this.state_registro = true;
      if (this.form.paisN == 'PERU') {
        if (this.validar_departamentoN == false || this.validar_provinciaN == false || this.validar_distritoN == false)
          return;
      }
      if (this.form.paisDA == 'PERU') {
        if (this.validar_departamentoDA == false || this.validar_provinciaDA == false || this.validar_distritoDA == false)
          return;
      }
      if (this.form.paisDNI == 'PERU') {
        if (this.validar_departamentoDNI == false || this.validar_provinciaDNI == false || this.validar_distritoDNI == false)
          return;
      }
      if (this.validar_direccionN == false || this.validar_referenciaN == false ||
        this.validar_direccionDA == false || this.validar_referenciaDA == false ||
        this.validar_direccionDNI == false || this.validar_referenciaDNI == false)
        return;
      if (this.accion == "Crear")
        this.registrar();
      else if (this.accion == "Editar")
        this.actualizar();
    },
    formatter(value) {
      return String(value).substring(0, 250).toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    actualizarN() {
      this.tempDireccionN.ubigeo_id = this.ubigeoLocalNacimiento.pais!==1? this.ubigeoLocalNacimiento.pais: this.ubigeoLocalNacimiento.distrito;
      this.$inertia.put(route("escalafon.temp_info_direcciones.update", [this.temp_direccion_N.id]), this.tempDireccionN);
      this.accionN = "Mostrar";
    },
    actualizarU() {
      this.tempDireccionU.ubigeo_id = this.ubigeoLocalDomicilio.pais!==1? this.ubigeoLocalDomicilio.pais: this.ubigeoLocalDomicilio.distrito;
      this.$inertia.put(route("escalafon.temp_info_direcciones.update", [this.temp_direccion_U.id]), this.tempDireccionU);
      this.accionU = "Mostrar";
    },
    actualizarD() {
      this.tempDireccionD.ubigeo_id = this.ubigeoLocalDNI.pais!==1? this.ubigeoLocalDNI.pais: this.ubigeoLocalDNI.distrito;
      this.$inertia.put(route("escalafon.temp_info_direcciones.update", [this.temp_direccion_D.id]), this.tempDireccionD);
      this.accionD = "Mostrar";
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },
    async loadPaises() {
      await axios
        .get(`api/ubigeos/paises`)
        .then(response => {
          this.optionPais = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDepartamentos() {
      await axios
        .get(`api/ubigeos/departamentos`)
        .then(response => {
          this.optionDepartamentoN = response.data;
          this.optionDepartamentoDA = response.data;
          this.optionDepartamentoDNI = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadProvinciasN(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(response => {
          this.optionProvinciaN = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadProvinciasDA(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(response => {
          this.optionProvinciaDA = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadProvinciasDNI(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(response => {
          this.optionProvinciaDNI = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDistritosN(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(response => {
          this.optionDistritoN = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDistritosDA(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(response => {
          this.optionDistritoDA = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDistritosDNI(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(response => {
          this.optionDistritoDNI = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    cambiar_observacion() {
      console.log("observacionessss");
            this.tempObservacion.id=this.info_validacion.id;
      axios.post(route("escalafon.cambiar_observacion"), this.tempObservacion);
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
      //this.$inertia.put(route("escalafon.observaciones.cambiar_observacion", [this.info_validacion.id]), this.tempObservacion);
      //this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
    },
    completo() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 1);
    },
    incompleto() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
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
.tab-content>.tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #F6F6F6;
}
</style>