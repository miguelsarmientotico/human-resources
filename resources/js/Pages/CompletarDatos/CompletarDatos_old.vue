<template>
  <div>
    <top-bar-postulante />
    <hr />
    <br />
    <br />
    <div class="container">
      <!-- Control buttons-->
      <div class="text-center">
        <b-button-group class="mt-2">
          <b-button
            v-show="tabIndex != 0"
            @click="prevTab"
            style="background-color: #7e2525"
            >Anterior</b-button
          >
          <div style="border-left: 7px solid white; height: 10px"></div>
          <b-button
            v-show="tabIndex != 3"
            @click="nextTab"
            style="background-color: #661122"
            >Siguiente</b-button
          >
        </b-button-group>
      </div>
      <br />
      <br />
      <!-- Tabs with card integration -->

      <b-card
        no-body
        style="
          font-size: 25 px;
          border-radius: 10px 10px 10px 10px;
          border: 3px solid #661122;
        "
      >
        <b-tabs
          v-model="tabIndex"
          small
          card
          class="bg-darkred"
          active-nav-item-class="font-weight-bold text-uppercase text-white bg-darkred"
          style="border-radius: 10px 10px 10px 10px; border: 3px solid #661122"
        >
          <b-tab
            title="Información Personal"
            title-item-class="disabledTab"
            :disabled="tabIndex2 != 0"
            style="border-radius: 10px 10px 10px 10px; border: 3px solid #661122"
          >
            <b-row>
              <b-col md="3">
                <b-card class="white">
                  <div class="alert alert-danger" style="text-align: center">
                    <strong>¡PRECAUCIÓN!</strong><br />
                    Lea primero.
                    <i class="fas fa-arrow-down"></i>
                  </div>
                  <div>
                    <h3 style="color: black; text-align: center">Información Personal</h3>
                    <b-card-text style="color: dark; text-align: justify">
                      <b
                        >Proporcione teléfonos válidos para un contacto más rapido y
                        directo</b
                      >. Todos tus datos serán considerados correctos, completos,
                      verdaderos y con caracter de
                      <b><u>DECLARACIÓN JURADA</u></b>
                    </b-card-text>
                  </div>
                </b-card>
              </b-col>
              <b-col md="9">
                <b-card>
                  <ValidationObserver ref="form">
                    <b-form>
                      <b-row>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-1"
                            :label="'Documento de Identidad: ' + docTipo.desc"
                            label-for="input-1"
                          >
                            <b-form-input
                              id="input-1"
                              v-model="user.ndoc"
                              type="text"
                              disabled
                              placeholder="Ingrese documento de identidad"
                            ></b-form-input>
                          </b-form-group>
                        </b-col>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-2"
                            label="Apellido Paterno:"
                            label-for="input-2"
                          >
                            <b-form-input
                              id="input-2"
                              v-model="user.fathername"
                              disabled
                              type="text"
                              placeholder="Ingrese apellido paterno"
                            ></b-form-input>
                          </b-form-group>
                        </b-col>
                      </b-row>
                      <b-row>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-3"
                            label="Apellido Materno:"
                            label-for="input-3"
                          >
                            <b-form-input
                              id="input-3"
                              v-model="user.mothername"
                              disabled
                              type="text"
                              placeholder="Ingrese apellido materno"
                            ></b-form-input>
                          </b-form-group>
                        </b-col>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-4"
                            label="Nombres:"
                            label-for="input-4"
                          >
                            <b-form-input
                              id="input-4"
                              v-model="user.firstname"
                              disabled
                              type="text"
                              placeholder="Ingrese nombres"
                            ></b-form-input>
                          </b-form-group>
                        </b-col>
                      </b-row>
                      <b-row>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-5"
                            label="Correo Electrónico:"
                            label-for="input-5"
                          >
                            <b-form-input
                              id="input-5"
                              v-model="user.email"
                              disabled
                              type="text"
                              placeholder="Ingrese correo electrónico"
                            ></b-form-input>
                          </b-form-group>
                        </b-col>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-6"
                            label="Teléfono/Celular:"
                            label-for="input-6"
                          >
                            <ValidationProvider
                              name="Teléfono"
                              :rules="{
                                required: true,
                                min: 6,
                                max: 9,
                                numeric: true,
                              }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                id="input-6"
                                v-model="form.telefono"
                                type="text"
                                placeholder="Ingrese Teléfono/Celular"
                              ></b-form-input>
                              <div
                                v-if="errors.length"
                                class="alert alert-danger"
                                role="alert"
                              >
                                {{ errors[0] }}
                              </div>
                            </ValidationProvider>
                          </b-form-group>
                        </b-col>
                      </b-row>
                      <b-row>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-7"
                            label="Teléfono/Celular de Emergencia:"
                            label-for="input-7"
                          >
                            <ValidationProvider
                              name="Teléfono de emergencia"
                              :rules="{
                                required: true,
                                min: 6,
                                max: 9,
                                numeric: true,
                              }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                id="input-7"
                                v-model="form.telefono_emergencia"
                                type="text"
                                placeholder="Ingrese Teléfono/Celular de Emergencia"
                              ></b-form-input>
                              <div
                                v-if="errors.length"
                                class="alert alert-danger"
                                role="alert"
                              >
                                {{ errors[0] }}
                              </div>
                            </ValidationProvider>
                          </b-form-group>
                        </b-col>
                        <b-col md="6">
                          <b-form-group
                            id="input-group-8"
                            label="Sexo:"
                            label-for="input-8"
                          >
                            <b-form-radio
                              v-model="form.sexo"
                              name="input-8"
                              value="M"
                              :disabled="
                                (datos_siac && datos_siac.sex != null) ||
                                (post_antiguo && post_antiguo.post_sexo != null)
                              "
                              >Masculino</b-form-radio
                            >
                            <b-form-radio
                              v-model="form.sexo"
                              name="input-8"
                              value="F"
                              :disabled="
                                (datos_siac && datos_siac.sex != null) ||
                                (post_antiguo && post_antiguo.post_sexo != null)
                              "
                              >Femenino</b-form-radio
                            >
                            <div
                              v-if="select_sex"
                              class="alert alert-danger"
                              role="alert"
                            >
                              Seleccione sexo
                            </div>
                          </b-form-group>
                        </b-col>
                      </b-row>
                    </b-form>
                  </ValidationObserver>
                </b-card>
              </b-col>
            </b-row>
          </b-tab>
          <b-tab
            title="Datos de Dirección Actual"
            title-item-class="disabledTab"
            :disabled="tabIndex2 != 1"
          >
            <b-row>
              <b-col md="3">
                <b-card class="white">
                  <div class="alert alert-danger" style="text-align: center">
                    <strong>¡PRECAUCIÓN!</strong><br />
                    Lea primero.
                    <i class="fas fa-arrow-down"></i>
                  </div>
                  <div>
                    <h3 style="color: black; text-align: center">Dirección Actual</h3>
                    <b-card-text style="color: dark; text-align: justify">
                      <b>Considere los datos reales y exactos de su Residencia Actual</b>.
                      Todos tus datos serán considerados correctos, completos, verdaderos
                      y con caracter de
                      <b><u>DECLARACIÓN JURADA</u></b>
                    </b-card-text>
                  </div>
                </b-card>
              </b-col>
              <b-col md="9">
                <b-card>
                  <b-form>
                    <b-row>
                      <b-col md="4">
                        <b-form-group
                          id="input-group-9"
                          label="Departamento:"
                          label-for="input-9"
                        >
                          <b-form-select id="input-9" v-model="Ddir">
                            <template v-slot:first>
                              <option :value="null" selected disabled>
                                Seleccione...
                              </option>
                            </template>
                            <option
                              v-for="dpto in departamentos"
                              :key="dpto.id"
                              :value="dpto.id"
                            >
                              {{ dpto.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_dpto_dir"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione departamento
                          </div>
                        </b-form-group>
                      </b-col>
                      <b-col md="4">
                        <b-form-group
                          id="input-group-10"
                          label="Provincia:"
                          label-for="input-10"
                        >
                          <b-form-select id="input-10" v-model="Prdir">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="prov in provincias_dir"
                              :key="prov.id"
                              :value="prov.id"
                            >
                              {{ prov.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_prov_dir"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione provincia
                          </div>
                        </b-form-group>
                      </b-col>
                      <b-col md="4">
                        <b-form-group
                          id="input-group-11"
                          label="Distrito:"
                          label-for="input-11"
                        >
                          <b-form-select id="input-11" v-model="form.ubig_dire_id">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="dist in distritos_dir"
                              :key="dist.id"
                              :value="dist.ubigeo"
                            >
                              {{ dist.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_dist_dir"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione distrito
                          </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col>
                        <b-form-group
                          id="input-group-12"
                          label="Dirección:"
                          label-for="input-12"
                        >
                          <ValidationProvider
                            name="Dirección"
                            :rules="{ required: true, max: 60 }"
                            v-slot="{ errors }"
                          >
                            <b-form-input
                              id="input-12"
                              v-model="form.direccion"
                              type="text"
                              placeholder="Ingrese dirección"
                              oninput="this.value = this.value.toUpperCase()"
                            ></b-form-input>
                            <div
                              v-if="errors.length"
                              class="alert alert-danger"
                              role="alert"
                            >
                              {{ errors[0] }}
                            </div>
                          </ValidationProvider>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <!--<b-button type="submit" variant="success">Registrar</b-button>-->
                  </b-form>
                </b-card>
              </b-col>
            </b-row>
          </b-tab>
          <b-tab
            title="Datos de Nacimiento"
            title-item-class="disabledTab"
            :disabled="tabIndex2 != 2"
          >
            <b-row>
              <b-col md="3">
                <b-card class="white">
                  <div class="alert alert-danger" style="text-align: center">
                    <strong>¡PRECAUCIÓN!</strong><br />
                    Lea primero.
                    <i class="fas fa-arrow-down"></i>
                  </div>
                  <div>
                    <h3 style="color: black; text-align: center">Datos de Nacimiento</h3>
                    <b-card-text style="color: dark; text-align: justify">
                      Llene los datos de su lugar de nacimiento, tal y como figura en el
                      DNI.<br />
                      <b-button variant="primary">
                        <a href="#" @click="modalShow = !modalShow">
                          <b>¿Donde esta mi UBIGEO DE NACIMIENTO?</b>
                        </a>
                      </b-button>
                    </b-card-text>
                    <b-card-text>
                      <b>Departamento</b> son los primeros dos dígitos.
                      <b>Provincia</b> son los siguientes dos dígitos. <b>Distrito</b> son
                      los últimos dos dígitos.
                    </b-card-text>
                  </div>
                  <b-modal
                    v-model="modalShow"
                    title="Ubicación UBIGEO de nacimiento"
                    ok-only
                  >
                    <div style="">
                      <p class="h3 text-center">Para DNI convencional:</p>
                      <img
                        src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/preinscripcion/dni_azul_ubigeo.png"
                        class="rounded mx-auto d-block img-fluid"
                        alt="Responsive image"
                      />
                      <br />
                      <p class="h3 text-center">Para DNI electrónico (antiguo):</p>
                      <img
                        src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/preinscripcion/dni_electronico_ubigeo1.png"
                        class="rounded mx-auto d-block img-fluid"
                        alt="Responsive image"
                      />
                      <br />
                      <p class="h3 text-center">
                        Para DNI electrónico (2020 nueva versión):
                      </p>
                      <img
                        src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/preinscripcion/dni_electronico_ubigeo2.png"
                        class="rounded mx-auto d-block img-fluid"
                        alt="Responsive image"
                      />
                    </div>
                  </b-modal>
                </b-card>
              </b-col>
              <b-col md="9">
                <b-card>
                  <b-form>
                    <b-row>
                      <b-col md="6">
                        <b-form-group
                          id="input-group-13"
                          label="País Nacimiento:"
                          label-for="input-13"
                        >
                          <b-form-select
                            id="input-13"
                            v-model="Pnac"
                            :disabled="post_antiguo && post_antiguo.ubig_naci != null"
                          >
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="pais in paises"
                              :key="pais.id"
                              :value="pais.id"
                            >
                              {{ pais.description }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col md="6">
                        <b-form-group
                          id="input-group-15"
                          label="Fecha de Nacimiento:"
                          label-for="input-15"
                        >
                          <b-form-datepicker
                            id="example-datepicker"
                            v-model="form.fnac"
                            :disabled="
                              (datos_siac && datos_siac.fen != null) ||
                              (post_antiguo && post_antiguo.post_fnac != null)
                            "
                            :max="fecha_limite"
                            locale="es"
                          ></b-form-datepicker>
                          <!--<b-calendar
                              v-model="form.fnac"
                              :disabled="datos_siac && datos_siac.fen != null"
                              @context="onContext"
                              :max="fecha_limite"
                              locale="es"
                              start-weekday="Monday"
                              class="border rounded p-2"
                            ></b-calendar>-->
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <template v-if="!datos_siac">
                      <b-row v-if="Pnac == 1">
                        <b-col md="4">
                          <b-form-group
                            id="input-group-16"
                            label="Departamento:"
                            label-for="input-16"
                          >
                            <b-form-select
                              id="input-16"
                              v-model="Dnac"
                              :disabled="post_antiguo && post_antiguo.ubig_naci != null"
                            >
                              <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                              </template>
                              <option
                                v-for="dpto in departamentos"
                                :key="dpto.id"
                                :value="dpto.id"
                              >
                                {{ dpto.descodigo }}
                              </option>
                            </b-form-select>
                            <div
                              v-if="select_dpto_nac"
                              class="alert alert-danger"
                              role="alert"
                            >
                              Seleccione departamento
                            </div>
                          </b-form-group>
                        </b-col>
                        <b-col md="4">
                          <b-form-group
                            id="input-group-17"
                            label="Provincia:"
                            label-for="input-17"
                          >
                            <b-form-select
                              id="input-17"
                              v-model="Prnac"
                              :disabled="post_antiguo && post_antiguo.ubig_naci != null"
                            >
                              <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                              </template>
                              <option
                                v-for="prov in provincias_nac"
                                :key="prov.id"
                                :value="prov.id"
                              >
                                {{ prov.descodigo }}
                              </option>
                            </b-form-select>
                            <div
                              v-if="select_prov_nac"
                              class="alert alert-danger"
                              role="alert"
                            >
                              Seleccione provincia
                            </div>
                          </b-form-group>
                        </b-col>
                        <b-col md="4">
                          <b-form-group
                            id="input-group-18"
                            label="Distrito:"
                            label-for="input-18"
                          >
                            <b-form-select
                              id="input-18"
                              v-model="form.ubig_naci_id"
                              :disabled="post_antiguo && post_antiguo.ubig_naci != null"
                            >
                              <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                              </template>
                              <option
                                v-for="dist in distritos_nac"
                                :key="dist.id"
                                :value="dist.ubigeo"
                              >
                                {{ dist.descodigo }}
                              </option>
                            </b-form-select>
                            <div
                              v-if="select_dist_nac"
                              class="alert alert-danger"
                              role="alert"
                            >
                              Seleccione distrito
                            </div>
                          </b-form-group>
                        </b-col>
                      </b-row>
                    </template>
                    <!--<template v-else>-->
                    <b-row v-if="Pnac == 1">
                      <b-col md="6">
                        <b-form-group
                          id="input-group-19"
                          label="Ubigeo De Nacimiento:"
                          label-for="input-19"
                        >
                          <b-form-input
                            id="input-19"
                            v-model="form.ubig_naci_id"
                            type="text"
                            disabled
                            class="gray"
                            placeholder="Ingrese Ubigeo De Nacimiento"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col md="6" v-if="datos_siac != null">
                        <b-form-group
                          id="input-group-20"
                          label="Lugar:"
                          label-for="input-20"
                        >
                          <b-form-input
                            id="input-20"
                            v-model="datos_siac.ubigeo_nacimiento.description"
                            type="text"
                            disabled
                            placeholder="Ingrese lugar"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <!--</template>-->
                    <!--<b-button type="submit" variant="success">Registrar</b-button>-->
                  </b-form>
                </b-card>
              </b-col>
            </b-row>
          </b-tab>
          <b-tab
            title="Datos Colegio de Procedencia"
            title-item-class="disabledTab"
            :disabled="tabIndex2 != 3"
          >
            <b-row>
              <b-col md="3">
                <b-card class="white">
                  <div class="alert alert-danger" style="text-align: center">
                    <strong>¡PRECAUCIÓN!</strong><br />
                    Lea primero.
                    <i class="fas fa-arrow-down"></i>
                  </div>
                  <div>
                    <h3 style="color: black; text-align: center">
                      Datos Colegio de Procedencia
                    </h3>
                    <b-card-text style="color: dark; text-align: justify">
                      <b
                        >Considere los datos reales y exactos de su Vida Académica en
                        Secundaria.</b
                      >Todos tus datos serán considerados correctos, completos, verdaderos
                      y con caracter de
                      <b><u>DECLARACIÓN JURADA</u></b>
                    </b-card-text>
                  </div>
                </b-card>
              </b-col>
              <b-col md="9">
                <b-card>
                  <b-form>
                    <b-row v-show="Cextranjero">
                      <b-col md="6">
                        <b-form-group
                          id="input-group-27"
                          label="Colegio extranjero:"
                          label-for="input-27"
                        >
                          <b-form-input
                            id="input-27"
                            v-model="form.colegio_ext"
                            type="text"
                            placeholder="Ingrese colegio extranjero"
                            oninput="this.value = this.value.toUpperCase()"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col md="6">
                        <b-form-group
                          id="input-group-26"
                          label="Año de Egreso del colegio:"
                          label-for="input-26"
                        >
                          <b-form-select
                            id="input-26"
                            v-model="form.ano_egre"
                            :disabled="
                              datos_siac && datos_siac.direccion_alumno.egre != null
                            "
                          >
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option v-for="(year, i) in getYears" :key="i" :value="year">
                              {{ year }}
                            </option>
                          </b-form-select>
                          <div v-if="select_anho" class="alert alert-danger" role="alert">
                            Seleccione año de egreso
                          </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row
                      v-show="!Cextranjero"
                      v-if="!datos_siac || !datos_siac.direccion_alumno.ccol"
                    >
                      <b-col md="4">
                        <b-form-group
                          id="input-group-22"
                          label="Departamento:"
                          label-for="input-22"
                        >
                          <b-form-select id="input-22" v-model="Dedu">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="dpto in departamentos"
                              :key="dpto.id"
                              :value="dpto.id"
                            >
                              {{ dpto.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_dpto_edu"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione departamento
                          </div>
                        </b-form-group>
                      </b-col>
                      <b-col md="4">
                        <b-form-group
                          id="input-group-23"
                          label="Provincia:"
                          label-for="input-23"
                        >
                          <b-form-select id="input-23" v-model="Predu">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="prov in provincias_cole"
                              :key="prov.id"
                              :value="prov.id"
                            >
                              {{ prov.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_prov_edu"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione provincia
                          </div>
                        </b-form-group>
                      </b-col>
                      <b-col md="4">
                        <b-form-group
                          id="input-group-24"
                          label="Distrito:"
                          label-for="input-24"
                        >
                          <b-form-select id="input-24" v-model="form.ubig_colegio">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="dist in distritos_cole"
                              :key="dist.id"
                              :value="dist.ubigeo"
                            >
                              {{ dist.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_dist_edu"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione distrito
                          </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row v-show="!Cextranjero">
                      <b-col md="6" v-if="!datos_siac || !datos_siac.direccion_alumno.ccol">
                        <b-form-group
                          id="input-group-25"
                          label="Centro Educativo:"
                          label-for="input-25"
                        >
                          <v-select
                            id="input-25"
                            v-model="form.colegio_id"
                            :options="colegios"
                            label="nombre"
                            value="codigo"
                            key="id"
                            :reduce="(colegio) => colegio.codigo"
                            placeholder="Búsqueda por nombre del centro educativo"
                          />
                          <div
                            v-if="select_colegio"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione colegio
                          </div>
                          <!--<b-form-select id="input-25" v-model="form.colegio_id">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="colegio in colegios"
                              :key="colegio.id"
                              :value="colegio.codigo"
                            >
                              {{ colegio.nombre }}
                            </option>
                          </b-form-select>-->
                        </b-form-group>
                      </b-col>
                      <b-col v-else>
                        <b-form-group
                          id="input-group-25"
                          label="Centro Educativo:"
                          label-for="input-25"
                        >
                          <b-form-select id="input-25" v-model="form.colegio_id" disabled>
                            <option :value="datos_siac.direccion_alumno.ccol" selected>
                              {{ datos_siac.direccion_alumno.colegio.nombre }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col md="6">
                        <b-form-group
                          id="input-group-26"
                          label="Año de Egreso del colegio:"
                          label-for="input-26"
                        >
                          <b-form-select
                            id="input-26"
                            v-model="form.ano_egre"
                            :disabled="
                              datos_siac && datos_siac.direccion_alumno.egre != null
                            "
                          >
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option v-for="(year, i) in getYears" :key="i" :value="year">
                              {{ year }}
                            </option>
                          </b-form-select>
                          <div v-if="select_anho" class="alert alert-danger" role="alert">
                            Seleccione año de egreso
                          </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row v-if="!datos_siac || !datos_siac.direccion_alumno.ccol">
                      <b-col>
                        <b-form-group id="input-group-21" label-for="input-21">
                          <b-form-checkbox
                            id="input-21"
                            v-model="Cextranjero"
                            name="checkbox-1"
                            :value="true"
                            :unchecked-value="false"
                          >
                            Colegio Extranjero
                          </b-form-checkbox>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <show-errors :errors="errores_validacion" />

                    <b-button @click="validacion" v-if="!enviado" variant="darkred"
                      >Registrar</b-button
                    >
                    <b-button v-if="enviado" variant="darkred" disabled>
                      <b-spinner small type="border"></b-spinner>
                      Cargando...
                    </b-button>
                  </b-form>
                </b-card>
              </b-col>
            </b-row>
          </b-tab>
        </b-tabs>
      </b-card>
    </div>
  </div>
</template>

<script>
import TopBarPostulante from "@/Layouts/TopBarPostulante";
import ShowErrors from "@/Components/ShowErrors";

export default {
  components: {
    TopBarPostulante,
    ShowErrors,
  },
  props: ["user", "datos_siac", "post_antiguo", "docTipo", "paises", "departamentos"],
  data() {
    return {
      enviado: false,
      page_created: true,
      modalShow: false,
      tabIndex: 0,
      tabIndex2: 0,
      //docTipo: null,
      //departamentos: [],
      Ddir: null,
      Prdir: null,
      provincias_dir: [],
      distritos_dir: [],
      //paises: [],
      Pnac: "1",
      Enac: null,
      colegio: null,
      Dnac: null,
      Prnac: null,
      provincias_nac: [],
      distritos_nac: [],
      Cextranjero: false,
      Dedu: null,
      Predu: null,
      provincias_cole: [],
      distritos_cole: [],
      colegios: [],
      form: {
        user_id: this.$page.props.user.id,
        telefono: "",
        telefono_emergencia: "",
        sexo: "",
        ubig_dire_id: null,
        direccion: "",
        fnac: "",
        ubig_naci_id: null,
        colegio_ext: "",
        colegio_id: null,
        ubig_colegio: null,
        ano_egre: null,
        postulante_nuevo: true,
      },
      context: {
        selectedYMD: "2006-31-12",
        selectedDate: "2006-31-12",
        selectedFormatted: "2006-31-12",
        activeYMD: "2006-31-12",
        activeDate: "2006-31-12",
      },
      fecha_limite: "",
      status_ok: true,
      select_dpto_dir: false,
      select_prov_dir: false,
      select_dist_dir: false,
      select_sex: false,
      select_dpto_nac: false,
      select_prov_nac: false,
      select_dist_nac: false,
      select_dpto_edu: false,
      select_prov_edu: false,
      select_dist_edu: false,
      select_colegio: false,
      select_anho: false,
      errores_validacion: [],
      proxyUrl: process.env.MIX_APP_URL,
    };
  },
  async created() {
    //console.log("Completar datos created")
    //console.log(this.proxyUrl + '/modalidades')
    const response = await axios.get(`api/datos/consulta-postulante/${this.user.id}`);
    if (response.data != "Not found") {
      //console.log(this.user.id)
      //console.log("Redirigiendo")
      //console.log(response)
      window.location.href = this.proxyUrl + "/modalidades";
    }
    const now = new Date();
    var maxDate = new Date(now.getFullYear() - 15, 12, 31);
    this.fecha_limite =
      maxDate.getFullYear() + "-" + maxDate.getMonth() + "-" + maxDate.getDate();
  },
  mounted() {
    //this.buscarDocuTipo();
    //this.loadDepartamentosDir();
    //this.loadPaises();
    if (this.post_antiguo != null) {
      this.completeDataFromOldAdmision(this.post_antiguo);
      //this.page_created = false;
    } else {
      this.page_created = false;
      if (this.datos_siac != null) {
        this.completeDataFromSiac(this.datos_siac);
      }
    }

    history.pushState(null, null, location.href);
    window.onpopstate = function () {
      history.go(1);
    };
  },
  methods: {
    onContext(ctx) {
      this.context = ctx;
    },
    async validacion() {
      this.errores_validacion = [];
      let message = "";
      if (!this.Cextranjero) {
        if (this.datos_siac == null) {
          this.Dedu == null ? (this.select_dpto_edu = true) : null;
          this.Predu == null ? (this.select_prov_edu = true) : null;
          this.form.ubig_colegio == null ? (this.select_dist_edu = true) : null;
          this.form.colegio_id == null ? (this.select_colegio = true) : null;
          this.form.ano_egre == null ? (this.select_anho = true) : null;

          message +=
            this.form.ubig_colegio == null ? "Departamento, Provincia o Distrito. " : "";
        }
        message += this.form.colegio_id == null ? "Centro educativo. " : "";
        message += this.form.ano_egre == null ? "Año de egreso. " : "";
      } else {
        message += this.form.colegio_ext == "" ? "Colegio extranjero. " : "";
      }
      axios
        .get("/validar/escuelas_por_apn_fecha_nac", {
          params: {
            apellidos: this.user.fathername + "/" + this.user.mothername,
            nombres: this.user.firstname,
            fecha_nac: this.form.fnac,
            sexo: this.form.sexo,
          },
        })
        .then((response) => {
          if (!response.data.error) {
            this.registrar();
          } else {
            this.errores_validacion.push(response.data.mensaje);
          }
          //console.log("response");
          //console.log(response);
          //this.registrar(message);
        })
        .catch((e) => {
          // Podemos mostrar los errores en la consola
          //console.log("Error Completar Datos");
          console.log(e);
          this.enviado = false;
        });
      /*try {
        const response = await axios.get(`/validar/escuelas_por_apn_fecha_nac`, {
          params: {
            apellidos: this.user.fathername + "/" + this.user.mothername,
            nombres: this.user.firstname,
            fecha_nac: this.form.fnac,
            sexo: this.form.sexo,
          },
        });

        if (!response.data.error) {
          this.registrar();
        } else {
          this.errores_validacion.push(response.data.mensaje);
        }
      } catch (error) {
        console.log(error);
      }*/
    },
    registrar() {
      /*let message = "";
      if (!this.Cextranjero) {
        if (this.datos_siac == null) {
          this.Dedu == null ? (this.select_dpto_edu = true) : null;
          this.Predu == null ? (this.select_prov_edu = true) : null;
          this.form.ubig_colegio == null ? (this.select_dist_edu = true) : null;
          this.form.colegio_id == null ? (this.select_colegio = true) : null;
          this.form.ano_egre == null ? (this.select_anho = true) : null;

          message +=
            this.form.ubig_colegio == null ? "Departamento, Provincia o Distrito. " : "";
        }
        message += this.form.colegio_id == null ? "Centro educativo. " : "";
        message += this.form.ano_egre == null ? "Año de egreso. " : "";
      } else {
        message += this.form.colegio_ext == "" ? "Colegio extranjero. " : "";
      }*/
      /* if (message === "") {
        this.enviado = true; */
        this.$inertia.post(this.route("postulantes.create"), this.form);
     /*  } else {
        this.show_mensaje(message);
      } */

      /*axios.post(route("postulantes.create"), this.form)
                .then(function (response) {
                    console.log("SUccesfull" + response.data);
                })
                .catch(function (error) {
                    console.log("Error:" + error.response);
                });*/
    },
    prevTab() {
      this.tabIndex2--;
      this.tabIndex--;
    },
    nextTab() {
      let message = "";
      switch (this.tabIndex) {
        case 0:
          this.form.sexo == "" ? (this.select_sex = true) : null;

          this.$refs.form.errors["Teléfono"].length > 0
            ? (this.status_ok = true)
            : (this.status_ok = false);
          this.$refs.form.errors["Teléfono de emergencia"].length > 0
            ? (this.status_ok = true)
            : (this.status_ok = false);

          message += this.form.telefono == "" ? "Teléfono. " : "";
          message +=
            this.form.telefono_emergencia == "" ? "Teléfono de Emergencia. " : "";
          message += this.form.sexo == "" ? "Sexo. " : "";
          break;

        case 1:
          this.Ddir == null ? (this.select_dpto_dir = true) : null;
          this.Prdir == null ? (this.select_prov_dir = true) : null;
          this.form.ubig_dire_id == null ? (this.select_dist_dir = true) : null;

          message +=
            this.form.ubig_dire_id == null ? "Departamento, Provincia o Distrito. " : "";
          message += this.form.direccion == "" ? "Dirección. " : "";
          break;

        case 2:
          this.Dnac == null ? (this.select_dpto_nac = true) : null;
          this.Prnac == null ? (this.select_prov_nac = true) : null;
          this.form.ubig_naci_id == null ? (this.select_dist_nac = true) : null;

          message += this.form.fnac == "" ? "Fecha de nacimiento. " : "";
          if (this.form.fnac != "") {
            const now = new Date();
            var maxDate = new Date(now.getFullYear() - 15, 12, 31);
            var varDate = new Date(this.form.fnac);
            if (maxDate < varDate) {
              message += "Fecha de nacimiento (Debe ser menor a 2006-12-31)";
            }
          }
          if (this.Pnac == 1) {
            message +=
              this.form.ubig_naci_id == null
                ? "Departamento, Provincia o Distrito. "
                : "";
          }
          break;

        default:
          break;
      }
      if (message === "" && !this.status_ok) {
        this.tabIndex2++;
        this.tabIndex++;
      } else {
        //alert("Por favor, complete los siguientes campos: " + message);
        this.show_mensaje(message);
      }
    },
    show_mensaje(message) {
      this.enviado = false;
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [message]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Por favor, complete los siguientes campos: ")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        toaster: "b-toaster-bottom-full",
        variant: "danger",
      });
    },
    async completeDataFromOldAdmision(data) {
      this.form.telefono = data.post_tele;
      this.form.sexo = data.post_sexo;
      if (data.ubig_dire != null && data.ubig_dire != "" && data.ubig_dire.length == 6) {
        this.Ddir = data.Ddir;
        this.Prdir = data.Prdir;
        this.form.ubig_dire_id = data.ubig_dire;
      }

      if (data.ubig_naci != null && data.ubig_naci != "" && data.ubig_naci.length == 6) {
        this.Dnac = data.Dnac;
        this.Prnac = data.Prnac;
        this.form.ubig_naci_id = data.ubig_naci;
      }

      this.form.direccion = data.post_dire;
      this.form.fnac = data.post_fnac;
      this.form.colegio_id = data.cole_id;
      /*const response = await axios.get(
        `api/colegios/colegio/${this.form.colegio_id}`
      );*/
      this.form.ubig_colegio = data.ubig_colegio;
      this.Dedu = data.Dedu;
      this.Predu = data.Predu;
      this.form.ano_egre = data.post_ano_egre;
      this.form.postulante_nuevo = false;
      //this.page_created = false;
    },
    completeDataFromSiac(siac_data) {
      this.form.telefono =
        siac_data.direccion_alumno != null ? siac_data.direccion_alumno.tel : "";
      this.form.sexo = siac_data.sex;
      this.form.fnac =
        siac_data.fen.substring(0, 4) +
        "-" +
        siac_data.fen.substring(4, 6) +
        "-" +
        siac_data.fen.substring(6);
      this.form.ubig_naci_id = siac_data != null ? siac_data.lun : null;
      this.form.direccion =
        siac_data.direccion_alumno != null ? siac_data.direccion_alumno.dir : "";
      this.form.ano_egre =
        siac_data.direccion_alumno != null ? siac_data.direccion_alumno.egre : "";
      this.form.colegio_id =
        siac_data.direccion_alumno != null ? siac_data.direccion_alumno.ccol : "";
    },
    async buscarDocuTipo() {
      let me = this;
      await axios
        .get(`api/docu_tipos/${this.user.docu_tipo_id}`)
        .then(function (response) {
          me.docTipo = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(
        `api/docu_tipos/${this.user.docu_tipo_id}`
      );
      this.docTipo = response.data;*/
    },
    async loadDepartamentosDir() {
      let me = this;

      await axios
        .get(`api/ubigeos/departamentos`)
        .then(function (response) {
          me.departamentos = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(`api/ubigeos/departamentos`);
      this.departamentos = response.data;*/
    },
    async loadProvinciasDir(departamento_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(function (response) {
          me.provincias_dir = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(`api/ubigeos/${this.Ddir}/provincias`);
      this.provincias_dir = response.data;*/
    },
    async loadDistritosDir(provincia_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(function (response) {
          me.distritos_dir = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(
        `api/ubigeos/${this.Ddir}/${this.Prdir}/distritos`
      );
      this.distritos_dir = response.data;*/
    },
    async loadPaises() {
      let me = this;

      await axios
        .get(`api/ubigeos/paises`)
        .then(function (response) {
          me.paises = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(`api/ubigeos/paises`);
      this.paises = response.data;*/
    },
    async loadProvinciasNac(departamento_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(function (response) {
          me.provincias_nac = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(`api/ubigeos/${this.Dnac}/provincias`);
      this.provincias_nac = response.data;*/
    },
    async loadDistritosNac(provincia_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(function (response) {
          me.distritos_nac = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(
        `api/ubigeos/${this.Dnac}/${this.Prnac}/distritos`
      );
      this.distritos_nac = response.data;*/
    },
    async loadProvinciasEdu(departamento_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(function (response) {
          me.provincias_cole = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(`api/ubigeos/${this.Dedu}/provincias`);
      this.provincias_cole = response.data;*/
    },
    async loadDistritosEdu(provincia_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(function (response) {
          me.distritos_cole = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(
        `api/ubigeos/${this.Dedu}/${this.Predu}/distritos`
      );
      this.distritos_cole = response.data;*/
    },
    async loadColegios(colegio_ubig) {
      let me = this;

      await axios
        .get(`api/colegios/in/${colegio_ubig}`)
        .then(function (response) {
          me.colegios = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(
        `api/colegios/in/${this.form.ubig_colegio}`
      );
      this.colegios = response.data;*/
    },
  },
  watch: {
    Ddir: function (val) {
      if (val != null) {
        this.loadProvinciasDir(val);
        if (!this.page_created) {
          this.Prdir = null;
          this.form.ubig_dire_id = null;
          this.select_dpto_dir = false;
        }
      }
    },
    Prdir: function (val) {
      if (val != null) {
        this.loadDistritosDir(val);
        if (!this.page_created) {
          this.form.ubig_dire_id = null;
          this.select_prov_dir = false;
        }
      }
    },
    Pnac: function (val) {
      if (this.Pnac != 1) {
        var found = this.paises.find((element) => element.id == this.Pnac);
        this.form.ubig_naci_id = found.ubigeo;
      } else {
        this.Dnac = null;
        this.Prnac = null;
        this.form.ubig_naci_id = null;
        this.select_dpto_nac = false;
      }
    },
    /*Prdir() {
      this.loadDistritosDir();
      if (!this.page_created) {
        this.form.ubig_dire_id = null;
        this.select_prov_dir = false;
      }
    },*/
    Dnac: function (val) {
      if (val != null) {
        this.loadProvinciasNac(val);
        if (!this.page_created) {
          this.Prnac = null;
          this.form.ubig_naci_id = null;
          this.select_dpto_nac = false;
        }
      }
    },
    Prnac: function (val) {
      if (val != null) {
        this.loadDistritosNac(val);
        if (!this.page_created) {
          this.form.ubig_naci_id = null;
          this.select_prov_nac = false;
        }
      }
    },
    "form.ubig_naci_id"() {
      if (!this.page_created) {
        this.select_dist_nac = false;
      }
    },
    Dedu: function (val) {
      if (val != null) {
        this.loadProvinciasEdu(val);
        if (!this.page_created) {
          this.Predu = null;
          this.form.ubig_colegio = null;
          this.form.colegio_id = null;
          this.select_dpto_edu = false;
        }
      }
    },
    Predu: function (val) {
      if (val != null) {
        this.loadDistritosEdu(val);
        if (!this.page_created) {
          this.form.ubig_colegio = null;
          this.form.colegio_id = null;
          this.select_prov_edu = false;
        }
      }
    },
    Cextranjero: function (val) {
      if (val) {
        this.form.colegio_id = '0000';
        this.form.ubig_colegio = '040101';
        
      } else {
        this.form.colegio_ext = null;
        this.Dedu = null;
        this.Predu = null;
        this.form.colegio_id = null;
        this.form.ubig_colegio = null;
      }
    },
    "form.ubig_colegio": function (val) {
      if (val != null) {
        this.loadColegios(val);
        if (!this.page_created && !this.Cextranjero) {
          this.form.colegio_id = null;
          this.select_dist_edu = false;
        }
      }
    },
    "form.sexo"() {
      this.select_sex = false;
    },
    "form.colegio_id"() {
      this.select_colegio = false;
    },
    "form.ano_egre"() {
      this.select_anho = false;
    },
  },
  computed: {
    getYears() {
      let currentYear = new Date().getFullYear();
      let initRange = currentYear - 50;
      var years = [];
      for (let i = currentYear; i >= initRange; i--) {
        years.push(i);
      }
      return years;
    },
  },
};
</script>

<style scoped>
.beige {
  background-color: #fef3c7;
}
.gray:disabled {
  background-color: #e9eef0;
}
a {
  color: white;
}
</style>
