<!--<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.operadores.index')"
              >Lista de operadores</inertia-link
            >
          </li>
          <li class="breadcrumb-item active">{{ accion }} operador</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Nombres:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="operadorForm.firstname"
              placeholder="Nombres"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.firstname" class="text-danger">
              {{ $page.props.errors.firstname }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Apellido Paterno:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="operadorForm.fathername"
              placeholder="Apellido paterno"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.fathername" class="text-danger">
              {{ $page.props.errors.fathername }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Apellido Materno:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="operadorForm.mothername"
              placeholder="Apellido materno"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.mothername" class="text-danger">
              {{ $page.props.errors.mothername }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Correo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="operadorForm.email"
              placeholder="correo electronico unsa"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.email" class="text-danger">
              {{ $page.props.errors.email }}
            </div>
          </b-form-group>
          <b-form-group
            id="input-group-2"
            label="Documento de identidad:"
            label-for="input-2"
          >
            <b-form-select
              v-model="operadorForm.docu_tipo_id"
              :options="docu_tipos"
              size="sm"
              :disabled="accion == 'Mostrar'"
            ></b-form-select>
            <div v-if="$page.props.errors.docu_tipo_id" class="text-danger">
              {{ $page.props.errors.docu_tipo_id }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Nro de documento:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="operadorForm.ndoc"
              placeholder="nro de documento"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.ndoc" class="text-danger">
              {{ $page.props.errors.ndoc }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-sup" label="Supervisor:" label-for="input-sup">
            <b-form-select
              v-model="operadorForm.supervisor_id"
              :options="supervisores"
              class="mb-3"
              value-field="id"
              text-field="user.full_name"
              :disabled="accion == 'Mostrar'"
            >
              <template #first>
                <b-form-select-option :value="null"
                  >-- Selecciona un supervisor si no es uno --</b-form-select-option
                >
              </template>
            </b-form-select>
            <div v-if="$page.props.errors.supervisor_id" class="text-danger">
              {{ $page.props.errors.supervisor_id }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-4" label="Roles:" label-for="checkboxes">
            <b-form-checkbox
              id="input-40"
              v-model="operadorForm.is_admin"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Es administrador
            </b-form-checkbox>
            <b-form-checkbox
              id="input-41"
              v-model="operadorForm.is_supervisor"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Es supervisor
            </b-form-checkbox>
            <div v-if="$page.props.errors.is_supervisor" class="text-danger">
              {{ $page.props.errors.is_supervisor }}
            </div>
            <div v-if="$page.props.errors.is_admin" class="text-danger">
              {{ $page.props.errors.is_admin }}
            </div>
          </b-form-group>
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
        </b-form>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "admin.operadores.mostrar",
  props: ["operador", "docu_tipos", "supervisores"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      operadorForm: {},
    };
  },
  created() {
    if (!this.operador || !this.operador.id) {
      this.accion = "Crear";
    } else {
      this.operadorForm = {
        id: this.operador.id,
        firstname: this.operador.user.firstname,
        fathername: this.operador.user.fathername,
        mothername: this.operador.user.mothername,
        email: this.operador.user.email,
        docu_tipo_id: this.operador.user.docu_tipo_id,
        ndoc: this.operador.user.ndoc,
        is_admin: this.operador.is_admin ? true : false,
        is_supervisor: this.operador.is_supervisor ? true : false,
        supervisor_id: this.operador.supervisor_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.operadores.store"), this.operadorForm);
    },
    actualizar() {
      this.$inertia.put(
        route("admin.operadores.update", [this.operador.id]),
        this.operadorForm
      );
    },
  },
};
</script>-->
<template>
    <admin-layout>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item ml-auto">
                    <inertia-link :href="route('admin.dashboard')"
                        >Inicio</inertia-link
                    >
                </li>
                <li class="breadcrumb-item">
                    <inertia-link :href="route('admin.usuarios.index')">
                        Lista de usuarios
                    </inertia-link>
                </li>
                <li class="breadcrumb-item active">{{ accion }} usuario</li>
            </ol>
        </nav>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <span class="font-weight-bold">{{ accion }} usuario</span>
            </div>
            <div class="card-body">
                <b-form @submit.prevent="enviar">
                    <b-row>
                        <b-col>
                            <b-form-group
                                id="input-group-1"
                                label="Nombre:"
                                label-for="input-1"
                            >
                                <b-form-input
                                    id="input-1"
                                    v-model="formData.name"
                                    placeholder="Nombre de usuario"
                                    :readonly="accion == 'Mostrar'"
                                ></b-form-input>
                                <div
                                    v-if="$page.props.errors.name"
                                    class="text-danger"
                                >
                                    {{ $page.props.errors.name[0] }}
                                </div>
                            </b-form-group>
                        </b-col>
                        <b-col>
                            <b-form-group
                                id="input-group-2"
                                label="Email:"
                                label-for="input-2"
                            >
                                <b-form-input
                                    id="input-2"
                                    v-model="formData.email"
                                    placeholder="Correo eletrónico"
                                    :readonly="accion == 'Mostrar'"
                                ></b-form-input>
                                <div
                                    v-if="$page.props.errors.email"
                                    class="text-danger"
                                >
                                    {{ $page.props.errors.email[0] }}
                                </div>
                            </b-form-group>
                        </b-col>
                    </b-row>
                    <b-row>
                        <!-- <b-col>
                            <b-form-group
                                id="input-group-3"
                                label="Contraseña:"
                                label-for="input-3"
                            >
                                <b-form-input
                                    id="input-3"
                                    v-model="formData.password"
                                    placeholder="Contraseña"
                                    :readonly="accion == 'Mostrar'"
                                ></b-form-input>
                                <div
                                    v-if="$page.props.errors.password"
                                    class="text-danger"
                                >
                                    {{ $page.props.errors.password[0] }}
                                </div>
                            </b-form-group>
                        </b-col> -->
                        <b-col cols="6">
                            <b-form-group
                                id="input-group-4"
                                label="Rol (es):"
                                label-for="input-4"
                            >
                                <b-form-select
                                    id="input-4"
                                    v-model="formData.roles_seleccionados"
                                    :options="roles"
                                    multiple
                                    :select-size="4"
                                    :disabled="accion == 'Mostrar'"
                                >
                                </b-form-select>
                                <div
                                    v-if="
                                        $page.props.errors.roles_seleccionados
                                    "
                                    class="text-danger"
                                >
                                    {{
                                        $page.props.errors
                                            .roles_seleccionados[0]
                                    }}
                                </div>
                            </b-form-group>
                        </b-col>
                    </b-row>
                    <template v-if="permissions">
                        <hr />
                        <h2 class="h4 mb-1">Permisos</h2>
                        <p class="small text-muted font-italic mb-4">
                            Asignación de permisos por usuario.
                        </p>
                        <b-table
                            bordered
                            striped
                            hover
                            :items="categoria_permisos"
                            :fields="fields"
                        >
                            <template v-slot:cell(permisos)="row">
                                <div
                                    style="width:150px"
                                    class="custom-control custom-checkbox custom-control-inline"
                                    v-for="permiso in row.item.permisos"
                                    :key="permiso.id"
                                >
                                    <input
                                        class="custom-control-input"
                                        :id="permiso.id"
                                        type="checkbox"
                                        v-model="
                                            formData.permisos_seleccionados
                                        "
                                        :value="permiso.id"
                                        @change="loadSelectAll(row.index)"
                                        :disabled="accion == 'Mostrar'"
                                    />
                                    <label
                                        class="cursor-pointer font-italic d-block custom-control-label"
                                        :for="permiso.id"
                                        >{{ permiso.nombre }}</label
                                    >
                                </div>
                            </template>
                            <template v-slot:cell(acciones)="select_row">
                                <div
                                    class="custom-control custom-checkbox custom-control-inline"
                                >
                                    <input
                                        class="custom-control-input"
                                        type="checkbox"
                                        :id="
                                            select_row.index +
                                                total_permisos +
                                                1
                                        "
                                        v-model="bool_allSelecteds"
                                        :value="select_row.index"
                                        :disabled="accion == 'Mostrar'"
                                        @click="
                                            selectAll(select_row.index, $event)
                                        "
                                    />
                                    <label
                                        class="cursor-pointer font-italic d-block custom-control-label"
                                        :for="
                                            select_row.index +
                                                total_permisos +
                                                1
                                        "
                                        >{{ select_row.item.acciones }}</label
                                    >
                                </div>
                            </template>
                        </b-table>
                        <hr />
                    </template>
                    <b-button
                        v-if="accion == 'Crear'"
                        @click="registrar"
                        variant="success"
                        >Registrar</b-button
                    >
                    <b-button
                        v-else-if="accion == 'Mostrar'"
                        @click="accion = 'Editar'"
                        variant="warning"
                        >Editar</b-button
                    >
                    <b-button
                        v-else-if="accion == 'Editar'"
                        @click="actualizar"
                        variant="success"
                        >Actualizar</b-button
                    >
                </b-form>
            </div>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
    name: "admin.usuarios.create_update",
    props: ["usuario", "roles", "permissions"],
    components: {
        AdminLayout
    },
    remember: "formData",
    data() {
        return {
            accion: "",
            fields: [
                {
                    key: "categoria",
                    label: "Menú",
                    sortable: true,
                    tdClass: "categoria"
                },
                { key: "permisos", label: "Permisos" },
                { key: "acciones", label: "Seleccionar" }
            ],
            formData: this.usuario,
            categoria_permisos: [],
            bool_allSelecteds: [],
            total_permisos: 0
        };
    },
    created() {
        if (!this.usuario.id) {
            this.accion = "Crear";
        } else {
            this.accion = "Mostrar";
            this.total_permisos = this.permissions.length;
            this.mostrar_permisos();
            this.loadSelectAll();
        }
    },
    methods: {
        enviar() {
            if (this.accion == "Crear") {
                this.registrar();
            } else if (this.accion == "Mostrar") {
                this.accion = "Editar";
            } else if (this.accion == "Editar") {
                this.actualizar();
            }
        },
        mostrar_permisos() {
            if (this.permissions.length > 0) {
                let permisos = [];
                let categoria_anterior = this.permissions[0].name
                    .split(" ")
                    .pop();
                let categoria, permiso_id, permiso_nombre;

                this.permissions.forEach(permission => {
                    permiso_id = permission.id;

                    if (permission.name.split(" ").length == 2) {
                        categoria = permission.name.split(" ").pop();
                        permiso_nombre = permission.name.split(" ").shift();
                    } else if (permission.name.split(" ").length == 3) {
                        categoria = permission.name.split(" ")[1];
                        permiso_nombre =
                            permission.name.split(" ")[0] +
                            " " +
                            permission.name.split(" ")[2];
                    }

                    if (categoria !== categoria_anterior) {
                        this.categoria_permisos.push({
                            categoria: categoria_anterior,
                            permisos: permisos,
                            acciones: "Todo"
                        });
                        permisos = [];
                    }

                    categoria_anterior = categoria;
                    permisos.push({
                        id: permiso_id,
                        nombre: permiso_nombre
                    });
                });

                this.categoria_permisos.push({
                    categoria: categoria_anterior,
                    permisos: permisos,
                    acciones: "Todo"
                });
            }
        },
        registrar() {
            this.$inertia.post(route("admin.usuarios.store"), this.formData);
        },
        actualizar() {
            this.$inertia.post(
                route("admin.usuarios.update", [this.formData.id]),
                this.formData
            );
        },
        selectAll(val, e) {
            this.categoria_permisos[val].permisos.forEach(permiso => {
                if (e.target.checked) {
                    //if is true add to permissions array

                    if (
                        !this.formData.permisos_seleccionados.includes(
                            permiso.id
                        )
                    ) {
                        this.formData.permisos_seleccionados.push(permiso.id);
                    }
                } else {
                    const index = this.formData.permisos_seleccionados.indexOf(
                        permiso.id
                    );
                    if (index > -1) {
                        this.formData.permisos_seleccionados.splice(index, 1);
                    }
                }
            });
        },
        loadSelectAll(category) {
            if (
                category == undefined &&
                this.formData.permisos_seleccionados.length
            ) {
                let cat_id = 0;
                this.categoria_permisos.forEach(categoria => {
                    let counter_index = 0;
                    categoria.permisos.forEach(permiso => {
                        if (
                            this.formData.permisos_seleccionados.includes(
                                permiso.id
                            )
                        ) {
                            counter_index += 1;
                        }
                    });
                    if (counter_index == categoria.permisos.length) {
                        if (!this.bool_allSelecteds.includes(cat_id))
                            this.bool_allSelecteds.push(cat_id);
                    }
                    cat_id += 1;
                });
            } else if (category != undefined) {
                let counter_index = 0;
                this.categoria_permisos[category].permisos.forEach(permiso => {
                    if (
                        this.formData.permisos_seleccionados.includes(
                            permiso.id
                        )
                    ) {
                        counter_index += 1;
                    }
                });
                if (
                    counter_index ==
                    this.categoria_permisos[category].permisos.length
                ) {
                    if (!this.bool_allSelecteds.includes(category))
                        this.bool_allSelecteds.push(category);
                } else {
                    const index = this.bool_allSelecteds.indexOf(category);
                    if (index > -1) this.bool_allSelecteds.splice(index, 1);
                }
            }
        }
    }
};
</script>
