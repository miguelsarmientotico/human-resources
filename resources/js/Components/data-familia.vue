<template>
  <div>

        <fieldset>
          <!-- <legend style="background-color: #64001D; color: white">DATOS PERSONALES DEL FAMILIAR</legend> -->
                  <b-alert show variant="secondary">
            <template v-for="(familia) in familiar">
              <b-container :key="familia.id"
                style="background-color: #F8F9FA;"
                fluid>
                <!-- <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Datos del:</b>
                  </b-col>
                  <b-col v-if="familia.sexo == 'Masculino' && familia.tipo_familiar_id == 2">HIJO</b-col>
                  <b-col v-if="familia.sexo == 'Femenino' && familia.tipo_familiar_id == 2">HIJA</b-col>
                  <b-col v-if="familia.tipo_familiar_id == 1">{{familia.descripcion}}</b-col>
                </b-row> -->
              <legend style="background-color: #64001D; color: white">DATOS PERSONALES DEL FAMILIAR</legend>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Nombres:</b>
                  </b-col>
                  <b-col>{{familia.nombres}}</b-col>
                </b-row>
                <b-row class="mb-0">
                    <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                      <b>Apellido Paterno:</b>
                    </b-col>
                    <b-col>{{familia.apellido_paterno}}</b-col>
                </b-row>
                <b-row class="mb-0">
                    <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                      <b>Apellido Materno:</b>
                    </b-col>
                  <b-col>{{familia.apellido_materno}}</b-col>
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Nacionalidad:</b>
                  </b-col>
                  <b-col>{{familia.nacionalidad}}</b-col>
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Sexo:</b>
                  </b-col>
                   <b-col v-if="familia.sexo == 'Masculino' "> MASCULINO </b-col>
                   <b-col v-if="familia.sexo == 'Femenino' "> FEMENINO </b-col>
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Fecha Nacimiento:</b>
                  </b-col>
                  <b-col>{{familia.fecha_nacimiento}}</b-col>
                </b-row>
                <!-- <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Estado civil:</b>
                  </b-col>
                  <b-col v-if="familia.estado_civil == 'Soltero' "> SOLTERO </b-col>
                  <b-col v-if="familia.estado_civil == 'Casado' "> CASADO </b-col>
                  <b-col v-if="familia.estado_civil == 'Viudo' "> VIUDO </b-col>
                  <b-col v-if="familia.estado_civil == 'Divorciado' "> DIVORCIADO </b-col>
                  <b-col v-if="familia.estado_civil == 'Conviviente' "> CONVIVIENTE </b-col>
                </b-row> -->
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Correo Personal:</b>
                  </b-col>
                  <b-col>{{familia.correo_principal}}</b-col>                  
                </b-row>
                <!-- <hr> -->
                <legend style="background-color: #64001D; color: white">LUGAR DE NACIMIENTO</legend>
                <!-- <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Celular:</b>
                  </b-col>
                  <b-col>{{familia.celular}}</b-col>
                  </b-row>
                <b-row class="mb-0">
                    <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                      <b>Telefono:</b>
                    </b-col>
                    <b-col>{{familia.telefono}}</b-col>
                </b-row>       -->
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Pais:</b>
                  </b-col>
                  <b-col>{{familia.paisN}}</b-col>                  
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Departamento:</b>
                  </b-col>
                  <b-col>{{familia.departamentoN}}</b-col>                  
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Provincia:</b>
                  </b-col>
                  <b-col>{{familia.provinciaN}}</b-col>                  
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Distrito:</b>
                  </b-col>
                  <b-col>{{familia.distritoN}}</b-col>                  
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Direccion:</b>
                  </b-col>
                  <b-col>{{familia.direccionN}}</b-col>                  
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Referencia:</b>
                  </b-col>
                  <b-col>{{familia.referenciaN}}</b-col>                  
                </b-row>

                <legend style="background-color: #64001D; color: white">NUMERO DE CELULAR Y/O TELEFONO</legend>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Número:</b>
                  </b-col>
                  <b-col>{{familia.numero}}</b-col>                  
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Descripción:</b>
                  </b-col>
                  <b-col>{{familia.descripcion}}</b-col>                  
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="6" class="text-sm-right" style="color: #64001D;">
                    <b>Estado:</b>
                  </b-col>
                  <b-col>{{familia.estado}}</b-col>                  
                </b-row>
              </b-container>
            </template>
          </b-alert>
        </fieldset>
  </div>
</template>
<script>
export default {
  name: "data-familia",
  props: {
    listFamilias: Object,
  },
  data() {
    return {
      consulta: null,
      documentos: [],
      ubicaciones: [],
      idiomas: [],
      estudios: [],
      familiar:[],
      discapacidad:[],
    };
  },
  created() {
    console.log("persona_id", this.listFamilias);
    this.familiar.push(this.listFamilias);
  //  this.getDataPersona();
  //  this.getDataDocumentos();
  //  this.getDataUbicaciones();
  //  this.getDataIdiomas();
  //  this.getDataEstudios();
  //  this.getDataFamilia();
  //  this.getDiscapacidad();
  },
  methods: {
    // async getDataFamilia(){
    //    await axios
    //     .get(`escalafon/consulta-familiar/${this.persona_id}`)
    //     .then((response) => {
    //       this.familiar = response.data;
    //     })
    //     .catch((error) => {
    //       console.log(error);
    //     })
    // },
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
  justify-content: center;
  align-items: center;
}
</style>