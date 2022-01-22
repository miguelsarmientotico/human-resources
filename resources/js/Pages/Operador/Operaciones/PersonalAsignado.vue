<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('operador.distribucion_atenciones')"
              >Distribucion atenciones</inertia-link
            >
          </li>
          <li class="breadcrumb-item active">Asignar personal</li>
        </ol>
      </div>
      <div class="card-body">
        <b-alert show variant="success" v-if="$page.props.successMessage">
          {{ $page.props.successMessage }}
        </b-alert>
        <b-alert show variant="danger" v-if="$page.props.errorMessage">
          {{ $page.props.errorMessage }}
        </b-alert>
        <h3>
          Proceso
          {{ proceso.nombre }}
        </h3>
        <b-table-simple hover small caption-top responsive>
          <colgroup>
            <col />
            <col />
          </colgroup>
          <colgroup>
            <col />
            <col />
            <col />
          </colgroup>
          <colgroup>
            <col />
            <col />
          </colgroup>
          <b-thead head-variant="dark">
            <b-tr>
              <b-th colspan="8"
                >Distribucion de operadores asignados para la atencion en este
                proceso</b-th
              >
            </b-tr>
            <b-tr>
              <b-th>Operador</b-th>
              <b-th>Modalidad</b-th>
              <b-th>Atendiendo</b-th>
              <b-th>Por atender</b-th>
              <b-th>Total</b-th>
              <b-th>Ultima asignacion</b-th>
              <b-th colspan="2">Operaciones</b-th>
            </b-tr>
          </b-thead>
          <b-tbody>
            <b-tr v-for="p in personal_asignado" :key="p.id">
              <b-td>{{ p.name }}</b-td>
              <b-td class="text-center">{{ p.modalidades }}</b-td>
              <b-td>
                <b-badge
                  v-if="p.atendiendo_proceso || p.atendiendo_modalidad"
                  variant="warning"
                  >Atendiendo</b-badge
                >
                <b-badge v-else variant="secondary">Sin asignar</b-badge>
              </b-td>
              <b-td>{{ p.n_pendiente || "-" }}</b-td>
              <b-td>{{ p.total }}</b-td>
              <b-td>{{ p.last_assigned_at }}</b-td>
              <b-td
                ><b-button
                  @click="reasignarAtenciones(p)"
                  variant="outline-primary"
                  size="sm"
                  pill
                  >reasignar</b-button
                >
                <b-button
                  @click="get_operador_details(p.operador_id)"
                  variant="outline-primary"
                  size="sm"
                  pill
                  v-b-modal.modal-detalles
                  >detalles</b-button
                >
                <b-button
                  @click="asignarOperadorAProceso(p)"
                  variant="outline-primary"
                  size="sm"
                  pill
                  >Asignar</b-button
                >
              </b-td>
              <!--</template>-->
            </b-tr>
          </b-tbody>
          <b-tfoot>
            <b-tr> </b-tr>
          </b-tfoot>
        </b-table-simple>
      </div>
    </div>

    <!-- MODAL DE ASIGNACION -->
    <b-modal v-model="modalAsignarShow" v-if="modalAsignarShow" @ok="asignar">
      <b-container fluid>
        <p>
          Asignar en el proceso
          {{ proceso.nombre }}
        </p>
        <b-row class="mb-1">
          <b-form-group
            label="Modalidades que atiende"
            v-slot="{ ariaDescribedby }"
          >
            <b-form-checkbox-group
              v-model="modalidades"
              :options="tipo_extraordinarios"
              :aria-describedby="ariaDescribedby"
              name="flavour-2a"
              stacked
            ></b-form-checkbox-group>
          </b-form-group>
        </b-row>
      </b-container>
    </b-modal>

    <!-- MODAL DE REASIGNACION -->
    <b-modal v-model="modalShow" v-if="modalShow" @ok="reasignar">
      <b-container fluid>
        <p>
          Reasignar atenciones de {{ nombre_operador }} del proceso
          {{ proceso.nombre }} (Por atender:
          {{ distribucion_seleccionada.n_pendiente }})
        </p>
        <b-row class="mb-1">
          <b-col cols="3">Asignar a operador</b-col>
          <b-col>
            <b-form-select
              v-model="nuevo_operador"
              :options="operadores_elegibles"
            ></b-form-select>
          </b-col>
          <b-col>
            <b-form-input
              v-model.number="cantidad"
              placeholder="Cantidad"
            ></b-form-input>
          </b-col>
        </b-row>
      </b-container>
    </b-modal>

    <!-- MODAL DE DETALLES -->
    <b-modal id="modal-detalles" title="Atencion por Estados">
      <b-container fluid>
        <div v-for="(values, index, i) in atencion_detalles" :key="i">
          <h2 v-if="index">{{ index }}</h2>
          <h2 v-else>{{ proceso.nombre }}</h2>
          <p
            v-for="atencion in values"
            :key="`${atencion.operador_id}${atencion.estado}`"
          >
            <template v-if="atencion.estado == '1'">
              <b>Asignado:</b> {{ atencion.count }}
            </template>
            <template v-if="atencion.estado == '2'">
              <b>Observados:</b> {{ atencion.count }}
            </template>
            <template v-if="atencion.estado == '3'">
              <b>Revisado:</b> {{ atencion.count }}
            </template>
          </p>
        </div>
      </b-container>
    </b-modal>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "operadores.personal_de_atencion",
  props: ["personal_asignado", "proceso", "operadores", "tipo_extraordinarios"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      modalShow: false,
      modalAsignarShow: false,
      distribucion_seleccionada: null,
      modalidades: [],
      nuevo_operador: null,
      nombre_operador: "",
      operador_seleccionado: null,
      cantidad: 0,
      fields: [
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
          key: "condicion",
          label: "Condicion",
          class: "text-center",
          sortable: true,
        },
        {
          key: "acciones",
          label: "Acciones",
          class: "text-center",
          sortable: true,
        },
      ],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 5,
      pageOptions: [5, 10, 15],
      sortBy: null,
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      atencion_detalles: null,
    };
  },
  computed: {
    operadores_elegibles() {
      return this.distribucion_seleccionada
        ? this.operadores.map((el) =>
            el.value == this.distribucion_seleccionada.operador_id
              ? { ...el, disabled: true }
              : el
          )
        : this.operadores;
    },
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_detalles.refresh();
    },
    myProvider(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`reportes/viewdetalles${params}`);

      return promise.then((response) => {
        const viewdetalles = response.data.data;
        this.totalRows = response.data.total;

        return viewdetalles || [];
      });
    },
    reasignarAtenciones(distribucion) {
      this.operadores.forEach((element) => {
        if (element.value == distribucion.operador_id) {
          this.nombre_operador = element.text;
        }
      });
      this.distribucion_seleccionada = distribucion;
      this.nuevo_operador = null;
      //console.log("Distribucion" + distribucion);
      this.modalShow = true;
    },
    reasignar() {
      if (this.distribucion_seleccionada.n_pendiente < this.cantidad) {
        alert(
          "La cantidad ingresada debe ser menor o igual al numero de atenciones por atender"
        );
        return;
      }

      this.$inertia.post(
        route("operador.reasignar_atenciones"),
        {
          cantidad: this.cantidad,
          operador_ant: this.distribucion_seleccionada.operador_id,
          operador_new: this.nuevo_operador,
          proceso_fase_id: this.proceso.id,
        },
        {
          onSuccess: () => {
            this.nuevo_operador = null;
            this.distribucion_seleccionada = null;
            this.cantidad = 0;
            this.modalShow = false;
          },
        }
      );
    },
    get_operador_details(operador_id) {
      axios
        .get(route("operador.count_atenciones_operador"), {
          params: {
            operador_id: operador_id,
            proceso_fase_id: this.proceso.id,
          },
        })
        .then((response) => {
          if (!response.data.error) {
            console.log(response.data.data);
            this.atencion_detalles = response.data.data;
          } else {
            console.log("error en la funcion get_operador_details()");
          }
        });
    },
    asignarOperadorAProceso(distribucion) {
      this.operadores.forEach((element) => {
        if (element.value == distribucion.operador_id) {
          this.nombre_operador = element.text;
        }
      });

      console.log(distribucion);
      this.operador_seleccionado = distribucion.operador_id;

      this.modalidades = [];
      let arr_modalidades = [];
      if (distribucion.modalidades) {
        arr_modalidades = distribucion.modalidades.split("-");
      }
      this.modalidades.push(...arr_modalidades);

      if (distribucion.atendiendo_proceso) {
        this.modalidades.push(null); // -- Atendiendo actualmente a todas las modalidades del proceso
      }

      this.modalAsignarShow = true;
    },
    asignar() {
      this.$inertia.post(
        route("operador.asignar_personal_proceso"),
        {
          proceso_fase_id: this.proceso.id,
          operador_id: this.operador_seleccionado,
          modalidades: this.modalidades,
        },
        { preserveState: true }
      );
    },
  },
};
</script>
