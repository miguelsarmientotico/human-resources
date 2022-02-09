<template>
  <div>
    <fieldset>
      <legend>DATOS PERSONALES</legend>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Nombres Completos:</b>
          </b-col>
          <b-col><span v-html="consulta.nombres" /></b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Fecha Nacimiento:</b>
          </b-col>
          <b-col><span v-html="consulta.fecha_nacimiento" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Apellido Paterno:</b>
          </b-col>
          <b-col><span v-html="consulta.apellido_paterno" /></b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Grupo Sanguineo:</b>
          </b-col>
          <b-col><span v-html="consulta.grupo_sanguineo" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Apellido Materno:</b>
          </b-col>
          <b-col><span v-html="consulta.apellido_materno" /></b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Sexo:</b>
          </b-col>
          <b-col v-if="consulta.sexo == 'M' "> MASCULINO </b-col>
          <b-col v-if="consulta.sexo == 'F' "> FEMENINO </b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Correo Institucional:</b>
          </b-col>
          <b-col><span v-html="consulta.correo_institucional" /></b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Edad:</b>
          </b-col>
          <b-col><span v-html="consulta.edad" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Correo Personal:</b>
          </b-col>
          <b-col><span v-html="consulta.correo_principal" /></b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Teléfono:</b>
          </b-col>
          <b-col><span v-html="consulta.telefono" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Estado Civil:</b>
          </b-col>
          <b-col v-if="consulta.estado_civil == 'S' "> SOLTERO </b-col>
          <b-col v-if="consulta.estado_civil == 'C' "> CASADO </b-col>
          <b-col v-if="consulta.estado_civil == 'V' "> VIUDO </b-col>
          <b-col v-if="consulta.estado_civil == 'D' "> DIVORCIADO </b-col>          <b-col sm="3" class="text-sm-right">
            <b>Celular:</b>
          </b-col>
          <b-col><span v-html="consulta.celular" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <!-- <b-col sm="3" class="text-sm-right">
            <b>Apellido Paterno:</b>
          </b-col>
          <b-col><span v-html="consulta.apellido_paterno" /></b-col> -->
          <b-col sm="3" class="text-sm-right">
            <b>Nacionalidad:</b>
          </b-col>
          <b-col><span v-html="consulta.nacionalidad" /></b-col>
        </b-row>
          <!-- <b-col sm="3" class="text-sm-right">
            <b>Tipo de Convenio:</b>
          </b-col>
          <b-col>{{ consulta.tipo_convenio.nombre }}</b-col> -->
        <!-- </b-row> -->
        <!-- <b-row class="mb-2" v-if="consulta.parent_id">
          <b-col sm="3" class="text-sm-right">
            <b>Nombre del convenio relacionado:</b>
          </b-col>
          <b-col>{{ consulta.parent_id.nombre_convenio }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Resolución del convenio relacionado:</b>
          </b-col>
          <b-col>{{ consulta.parent_id.resolucion }}</b-col>
        </b-row> -->
        <!-- <b-row class="mb-2">
          <b-col>{{ consulta.nombres }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Apellido Paterno:</b>
          </b-col>

        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Nacionalidad:</b>
          </b-col>
          <b-col>{{ consulta.nacionalidad }}</b-col>
        </b-row> -->
        <!-- <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Institución 1:</b>
          </b-col>
          <b-col>{{ consulta.institucion_1.nombre }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Firmante 1:</b>
          </b-col>
          <b-col>{{ consulta.firmante_1 }}</b-col>
        </b-row> -->
        <!-- <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Institución 2:</b>
          </b-col>
          <b-col>{{ consulta.institucion_2.nombre }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Firmante 2:</b>
          </b-col>
          <b-col>{{ consulta.firmante_2 }}</b-col>
        </b-row> -->
        <!-- <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Sexo:</b>
          </b-col>
          <b-col v-if="consulta.sexo == 'M' "> MASCULINO </b-col>
          <b-col v-if="consulta.sexo == 'F' "> FEMENINO </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Edad:</b>
          </b-col>
          <b-col><span v-html="consulta.edad" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Correo Institucional:</b>
          </b-col>
          <b-col><span v-html="consulta.correo_institucional" /></b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Correo Principal:</b>
          </b-col>
          <b-col><span v-html="consulta.correo_principal" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Estado Civil:</b>
          </b-col>
          <b-col v-if="consulta.estado_civil == 'S' "> SOLTERO </b-col>
          <b-col v-if="consulta.estado_civil == 'C' "> CASADO </b-col>
          <b-col v-if="consulta.estado_civil == 'V' "> VIUDO </b-col>
          <b-col v-if="consulta.estado_civil == 'D' "> DIVORCIADO </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Grupo Sanguineo:</b>
          </b-col>
          <b-col><span v-html="consulta.grupo_sanguineo" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Teléfono:</b>
          </b-col>
          <b-col><span v-html="consulta.telefono" /></b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Celular:</b>
          </b-col>
          <b-col><span v-html="consulta.celular" /></b-col>
        </b-row> -->
        <!-- <b-row class="mb-2">
           
        </b-row> -->
        <!-- <b-row class="mb-2">
        </b-row>
        <b-row class="mb-2">
        </b-row> -->
        </fieldset>
        <!-- <fieldset v-if="consulta.children_id.length">
            <legend>CONVENIOS DEPENDIENTES</legend>
            <b-row class="mb-2" v-for="d in consulta.children_id" :key="d.id">
            <b-col sm="3" class="text-sm-right">
                <b>Nombre:</b>
            </b-col>
            <b-col>{{ d.nombre_convenio }}</b-col>
            </b-row>
        </fieldset>
        <fieldset v-if="consulta.children_id.length">
            <legend>CORDINADORES</legend>
            <b-row class="mb-2" v-for="e in consulta.coordinadores_id" :key="e.id">

            <b-col sm="3" class="text-sm-right">
                <b>Nombre:</b>
            </b-col>
            <b-col>{{ e.usuario.full_name }}</b-col>

            </b-row>
        </fieldset> -->
        <fieldset>
          <legend>DATOS DE UBICACION</legend>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>País Nacimiento:</b>
          </b-col>
          <b-col> PERÚ </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Departamento Nacimiento:</b>
          </b-col>
          <b-col> AREQUIPA </b-col>
          </b-row>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Provincia Nacimiento:</b>
          </b-col>
          <b-col> AREQUIPA </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Distrito Nacimiento:</b>
          </b-col>
          <b-col> CERCADO </b-col>
          </b-row>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Direccion Nacimiento:</b>
          </b-col>
          <b-col> av. goyeneche #1000 </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Referencia Nacimiento:</b>
          </b-col>
          <b-col> A media cuadra de siglo XX. </b-col>
          </b-row>

          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>País Domicilio:</b>
          </b-col>
          <b-col> PERÚ </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Departamento Domicilio:</b>
          </b-col>
          <b-col> AREQUIPA </b-col>
          </b-row>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Provincia Domicilio:</b>
          </b-col>
          <b-col> AREQUIPA </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Distrito Domicilio:</b>
          </b-col>
          <b-col> MARIANO MELGAR </b-col>
          </b-row>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Direccion Domicilio:</b>
          </b-col>
          <b-col> cl. arias araguez #1000 </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Referencia Domicilio:</b>
          </b-col>
          <b-col> A media cuadra de divandro. </b-col>
          </b-row>

          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>País DNI:</b>
          </b-col>
          <b-col> PERÚ </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Departamento DNI:</b>
          </b-col>
          <b-col> AREQUIPA </b-col>
          </b-row>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Provincia DNI:</b>
          </b-col>
          <b-col> AREQUIPA </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Distrito DNI:</b>
          </b-col>
          <b-col> CERRO COLORADO </b-col>
          </b-row>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Direccion DNI:</b>
          </b-col>
          <b-col> av. pumacahua #1000 </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Referencia Domicilio:</b>
          </b-col>
          <b-col> A media cuadra de reai plaza. </b-col>
          </b-row>
        </fieldset>
        
        <fieldset>
          <legend>DATOS PRINCIPALES</legend>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Código:</b>
          </b-col>
          <b-col> 2152 </b-col>
          <b-col sm="3" class="text-sm-right">
          <b>Tipo:</b>
          </b-col>
          <b-col> DOCENTE </b-col>
          </b-row>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Régimen:</b>
          </b-col>
          <b-col> ORIDNARIO PRINCIPAL </b-col>
          <b-col sm="3" class="text-sm-right">
          <b>Duración horas semanales:</b>
          </b-col>
          <b-col> 20 </b-col>
          </b-row>

          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Categoría:</b>
          </b-col>
          <b-col> TIEMPO COMPLETO </b-col>
          <b-col sm="3" class="text-sm-right">
          <b>Cargo:</b>
          </b-col>
          <b-col> NINGUNO </b-col>
          </b-row>

          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Funcionario:</b>
          </b-col>
          <b-col> NO </b-col>
          <b-col sm="3" class="text-sm-right">
          <b>Estado:</b>
          </b-col>
          <b-col> HABILITADO </b-col>
          </b-row>

          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Observación:</b>
          </b-col>
          <b-col> NINGUNO </b-col>
          </b-row>
        </fieldset>
        <fieldset>
          <legend>ESTUDIOS</legend>
           <b-row class="mb-2">
            <b-col sm="3" class="text-sm-right">
              <b>Grado Académico:</b>
            </b-col>
            <b-col> TITULO PROFESIONAL </b-col>
            <b-col sm="3" class="text-sm-right">
            <b>Descripcion Grado:</b>
            </b-col>
            <b-col> INGENIERIA DE SISTEMAS </b-col>
            </b-row>

            <b-row class="mb-2">
            <b-col sm="3" class="text-sm-right">
              <b>Institución:</b>
            </b-col>
            <b-col> UNIVERSIDAD NACIONA DE SAN AGUSTÍN </b-col>
            <b-col sm="3" class="text-sm-right">
              <b>Fecha de Obtencion:</b>
            </b-col>
              <b-col> 2022-02-16 </b-col>
            </b-row>

            <b-row class="mb-2">
            <b-col sm="3" class="text-sm-right">
              <b>País: </b>
            </b-col>
            <b-col> PERÚ </b-col>
            <b-col sm="3" class="text-sm-right">
              <b>Realiza Investigación:</b>
            </b-col>
              <b-col> NO </b-col>
            </b-row>
            <b-row class="mb-2">
              <b-col sm="3" class="text-sm-right">
              <b>Observación:</b>
              </b-col>
              <b-col> NINGUNO </b-col>
            </b-row>
        </fieldset>
        <fieldset>
          <legend>PERIODOS DE SERVICIOS</legend>

          <b-row class="mb-2">
            <b-col sm="3" class="text-sm-right">
              <b>Fecha Ingreso:</b>
            </b-col>
              <b-col> 2022-02-16 </b-col>
            <b-col sm="3" class="text-sm-right">
              <b>Fecha Inicio Contrato:</b>
            </b-col>
              <b-col> NO DISPONIBLE </b-col>
          </b-row>
          <b-row class="mb-2">
            <b-col sm="3" class="text-sm-right">
              <b>Fecha Fin Contrato:</b>
            </b-col>
            <b-col> NO DISPONIBLE </b-col>
            <b-col sm="3" class="text-sm-right">
              <b>Fecha Nombramiento:</b>
            </b-col>
              <b-col> 2022-02-16 </b-col>
          </b-row>
          <b-row class="mb-2">
            <b-col sm="3" class="text-sm-right">
              <b>Fecha Inicio Cargo:</b>
            </b-col>
              <b-col> NO DISPONIBLE </b-col>
            <b-col sm="3" class="text-sm-right">
              <b>Fecha Fin Cargo:</b>
            </b-col>
              <b-col> NO DISPONIBLE </b-col>
          </b-row>

        </fieldset>
        <fieldset>
          <legend>DOCUMENTOS</legend>
          <b-row class="mb-2">
            <b-col sm="3" class="text-sm-right">
              <b>Tipo Documento:</b>
            </b-col>
              <b-col> CURRICULUM VITAE </b-col>
            <b-col sm="3" class="text-sm-right">
              <b>URL:</b>
            </b-col>
              <b-col>
                <a href="https://drive.google.com/file/d/1dp_hJyAji2BG7qhSV13XMufo-4bNpbec/view?usp=sharing"> CV.pdf </a>
              </b-col>
          </b-row>
        </fieldset>

        <fieldset>
          <legend>CARGA FAMILIAR</legend>
          <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Nombres Completos:</b>
          </b-col>
          <b-col> YESENIA ROMINA </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Tipo Familiar:</b>
          </b-col>
          <b-col> CONYÚGE </b-col> 
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Apellido Paterno:</b>
          </b-col>
          <b-col> GONZALES </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Grupo Sanguineo:</b>
          </b-col>
          <b-col> O+ </b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Apellido Materno:</b>
          </b-col>
          <b-col> MARQUEZ </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Sexo:</b>
          </b-col>
          <b-col> FEMENINO </b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Correo Institucional:</b>
          </b-col>
          <b-col> NO DISPONIBLE </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Edad:</b>
          </b-col>
          <b-col> 25 </b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Correo Personal:</b>
          </b-col>
          <b-col> rmarquez@gmail.com </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Teléfono:</b>
          </b-col>
          <b-col> 453265 </b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Estado Civil:</b>
          </b-col>
          <b-col> SOLTERO </b-col> 
          <b-col sm="3" class="text-sm-right">
            <b>Celular:</b>
          </b-col>
          <b-col> 955151623 </b-col> 
        </b-row>
        <b-row class="mb-2">
          <!-- <b-col sm="3" class="text-sm-right">
            <b>Apellido Paterno:</b>
          </b-col>
          <b-col><span v-html="consulta.apellido_paterno" /></b-col> -->
          <b-col sm="3" class="text-sm-right">
            <b>Nacionalidad:</b>
          </b-col>
          <b-col> PERÚ </b-col> 
          <b-col sm="3" class="text-sm-right">
            <b>Fecha Nacimiento:</b>
          </b-col>
          <b-col> 2022-02-16 </b-col>
        </b-row>
        </fieldset>
  </div>
</template>
<script>
export default {
  name: "data-legajo",
  props: {
    consulta: Object,
  },
  data() {
    return {
      depen: [],
    };
  },
  created() {
    this.legajos_dependientes();
  },
  methods: {
        legajos_dependientes() {
          let legajo_d =[];
      axios
        .get(`/escalafon/legajos/${this.consulta.id}`)
        .then(function (response) {
          legajo_d = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>
<style scoped>
fieldset {
  margin-bottom: 10px;
  display: block;
  border-radius: 4px;
  border: 1px solid #ddd;
  padding: 5px;
}

legend {
  background-color: #fff;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  font-weight: bold;
  padding: 3px 5px 3px 7px;
  width: auto;
  margin: 0 auto;
}
</style>