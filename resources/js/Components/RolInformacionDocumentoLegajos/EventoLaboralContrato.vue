<template>
  <div class="card" v-if="informacionRol">
    <div class="pr-1 mt-3 mr-3">
      <inertia-link class="float-right btn btn-success" v-if="informacionRol"
        :href="route('escalafon.historialinformacionrolcreate', informacionRol)">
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
</template>
<script>
import JsonExcel from "vue-json-excel";

export default {
  name: "component.eventos_laborales",
  props: [
    "persona",
    "rol_informacion_documento_legajo",
    "informacionRol",
  ],
  components: {
    downloadExcel: JsonExcel
  },
  data() {
    return {
      tipo_periodos: [],
      accion: "",
      roleUpdatelist: [],
      data: [],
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
  mounted(){
    this.get_tipo_periodos();
  },
  beforeUpdate() {
  },
  created() {
  },
  computed: {
    actualizarDrop(valor) {
      this.documento_patrimonio_concepto_planillas = valor;
    },
  },
  methods: {
    async get_tipo_periodos(){
      const tipo_periodos_data = await axios.get('api/tipo_periodos');
      if(tipo_periodos_data.status === 200){
        const data = tipo_periodos_data.data;
        this.tipo_periodos = data;
      }
      return [];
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
      //this.patrimonio_concepto_informacionRol
      this.patrimonioForm.rol_informacion_documento_legajo_id = this.patrimonio_concepto_informacionRol.rol_informacion_documento_legajo_id;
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
      this.$refs.tbl_informacion.refresh();
      //this.$refs.tbl_concepto_ley.refresh();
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
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage + "&informacion_rol=" + this.informacionRol.id;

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
        console.log('tippppp', tipo_periodos);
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
      console.log('tipo periodos', this.tipo_periodos);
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
      this.rol_informacion_documento_legajo = this.$page.props.successMessage.rol_informacion_documento_legajo;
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
    eliminarHistorial(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar este Legajo?", {
          title: "Desactivar Legajo",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then(async(value) => {
          if (value) {
            //console.log('item',item);
            await this.$inertia.delete(route("escalafon.historiales.destroy", [item.id]));
            this.$refs.tbl_eventos.refresh();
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
        .then(async(value) => {
          if (value) {
            await this.$inertia.post(route("escalafon.historiales.restore", [item.id]));
            this.$refs.tbl_eventos.refresh();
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
