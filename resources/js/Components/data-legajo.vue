<template>
  <div>
    <fieldset v-if="consulta">
      <legend class="text-sm-center" style="background-color: #64001D; color: white">DATOS PERSONALES</legend>
        <b-alert show variant="light">
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Nombres Completos:</b>
          </b-col>
          <b-col><span v-html="consulta.nombres" /></b-col>
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Fecha Nacimiento:</b>
          </b-col>
          <b-col><span v-html="consulta.fecha_nacimiento" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Apellido Paterno:</b>
          </b-col>
          <b-col><span v-html="consulta.apellido_paterno" /></b-col>
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Grupo Sanguineo:</b>
          </b-col>
          <b-col><span v-html="consulta.grupo_sanguineo" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Apellido Materno:</b>
          </b-col>
          <b-col><span v-html="consulta.apellido_materno" /></b-col>
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Sexo:</b>
          </b-col>
          <b-col v-if="consulta.sexo == 'Masculino' "> MASCULINO </b-col>
          <b-col v-if="consulta.sexo == 'Femenino' "> FEMENINO </b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Correo Institucional:</b>
          </b-col>
          <b-col><span v-html="consulta.correo_institucional" /></b-col>

          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Nacionalidad:</b>
          </b-col>
          <b-col><span v-html="consulta.nacionalidad" /></b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Correo Personal:</b>
          </b-col>
          <b-col><span v-html="consulta.correo_principal" /></b-col>
          <!-- <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Teléfono:</b>
          </b-col> -->
          <!-- <b-col><span v-html="consulta.telefono" /></b-col> -->
          <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Estado Civil:</b>
          </b-col>
          <b-col v-if="consulta.estado_civil == 'Soltero' "> SOLTERO </b-col>
          <b-col v-if="consulta.estado_civil == 'Casado' "> CASADO </b-col>
          <b-col v-if="consulta.estado_civil == 'Viudo' "> VIUDO </b-col>
          <b-col v-if="consulta.estado_civil == 'Divorciado' "> DIVORCIADO </b-col>
          <b-col v-if="consulta.estado_civil == 'Conviviente' "> CONVIVIENTE </b-col>
        </b-row>
        <b-row class="mb-2">
          <!-- <b-col sm="3" class="text-sm-right" style="color: #64001D;">
            <b>Celular:</b>
          </b-col>
          <b-col><span v-html="consulta.celular" /></b-col> -->
        </b-row>
        </b-alert>
        </fieldset>
        <fieldset>
          <legend style="background-color: #64001D; color: white">DOCUMENTO DE IDENTIDAD</legend>
          <b-alert show variant="secondary">
          <template v-for="(documento) in documentos">
            <b-row  
                :key="documento.id"
                class="mb-4" style="background-color: #F8F9FA;">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                <b>Tipo Documento:</b>
              </b-col>
              <b-col>{{documento.descripcion}}</b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                <b>Número:</b>
              </b-col>
              <b-col>{{documento.numero_documento}}</b-col>
              
              <b-container v-if="documento.tipo_documento_id == 4 && documento.servicio_militar == true" fluid>
                <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Arma militar:</b> 
                  </b-col>
                  <b-col>
                    {{documento.arma_militar}}
                  </b-col>

              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Clase militar:</b> 
                  </b-col>
                  <b-col>
                    {{documento.clase_militar}}
                  </b-col>
                </b-row>
                <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Grado militar:</b> 
                  </b-col>
                  <b-col>
                    {{documento.grado_militar}}
                  </b-col>
                </b-row>
              </b-container>

              <b-container v-if="documento.tipo_documento_id == 5" fluid>
                <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Catégoria:</b>
                  </b-col>
                  <b-col>
                    {{documento.categoria_licencia}}
                  </b-col>
                </b-row>
              </b-container>

            </b-row>

          </template>
          </b-alert>
        </fieldset>
        
        <fieldset>
          <legend style="background-color: #64001D; color: white">DATOS DE UBICACION</legend>
          <b-alert show variant="secondary">
          <template v-for="(ubicacion) in ubicaciones">
            <b-container :key="ubicacion.id"
                      style="background-color: #F8F9FA;"
                        fluid>
              <b-row  
                class="mb-4"
                >
                <b-container v-if="ubicacion.tipo == 'N' " fluid>
                  <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Pais Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.pais}}
                    </b-col>
                    <template v-if="ubicacion.pais == 'PERU'">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                        <b>Departamento Nacimiento:</b>
                      </b-col>
                      <b-col>
                        {{ubicacion.departamento}}
                      </b-col>
                    </template>
                  </b-row>
                  <b-row class="mb-0">
                    <template v-if="ubicacion.pais == 'PERU'">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Provincia Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.provincia}}
                    </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Distrito Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.distrito}}
                    </b-col>
                    </template>
                  </b-row>
                  <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Dirección Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.direccion}}
                    </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Referencia Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.referencia}}
                    </b-col>
                  </b-row>
                </b-container>

                <b-container v-if="ubicacion.tipo == 'U' " fluid>
                  <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Pais Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.pais}}
                    </b-col>
                    <template v-if="ubicacion.pais == 'PERU'">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Departamento Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.departamento}}
                    </b-col>
                    </template>
                  </b-row>
                  <b-row class="mb-0">
                    <template v-if="ubicacion.pais == 'PERU'">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Provincia Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.provincia}}
                    </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Distrito Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.distrito}}
                    </b-col>
                    </template>
                  </b-row>
                  <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Dirección Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.direccion}}
                    </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Referencia Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.referencia}}
                    </b-col>
                  </b-row>
                </b-container>

                <b-container v-if="ubicacion.tipo == 'D' " fluid>
                  <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Pais DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.pais}}
                    </b-col>
                    <template v-if="ubicacion.pais == 'PERU'">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Departamento DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.departamento}}
                    </b-col>
                    </template>
                  </b-row>
                  <b-row class="mb-0">
                    <template v-if="ubicacion.pais == 'PERU'">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Provincia DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.provincia}}
                    </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Distrito DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.distrito}}
                    </b-col>
                    </template>
                  </b-row>
                  <b-row class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Dirección DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.direccion}}
                    </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                      <b>Referencia DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.referencia}}
                    </b-col>
                  </b-row>
                </b-container>


              </b-row>
            </b-container>
          </template>
          </b-alert>
        </fieldset>
        
        <fieldset>
          <legend style="background-color: #64001D; color: white">IDIOMAS</legend>
                  <b-alert show variant="secondary">
          <template v-for="(idioma) in idiomas">
            
            <b-container :key="idioma.id"
            style="background-color: #F8F9FA;"
             fluid>
              <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Idioma:</b>
                  </b-col>
                  <b-col>{{idioma.descripcion}}</b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Nivel Conversación:</b>
                  </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 'BÁSICO' "> Básico </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 'INTERMEDIO' "> Intermedio </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 'AVANZADO' "> Avanzado </b-col>
              </b-row>
              <b-row  
                  class="mb-4">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Es Principal/Nativo:</b>
                  </b-col>
                  <b-col v-if="idioma.es_principal == true "> Sí </b-col>
                  <b-col v-if="idioma.es_principal == false "> No </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Nivel Escritura:</b>
                  </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 'BÁSICO' "> Básico </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 'INTERMEDIO' "> Intermedio </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 'AVANZADO' "> Avanzado </b-col>
              </b-row>
            </b-container>
            
          </template>
                  </b-alert>
        </fieldset>

        <fieldset>
          <legend style="background-color: #64001D; color: white">ESTUDIOS</legend>
                  <b-alert show variant="secondary">
            <template v-for="(estudio) in estudios">
              <b-container :key="estudio.id"
               style="background-color: #F8F9FA;"
               fluid>
                <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Grado Académico:</b>
                  </b-col>
                  <b-col>{{estudio.grado}}</b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Escuela/Denominación:</b>
                  </b-col>
                  <b-col>{{estudio.escuela_grado}}</b-col>
                </b-row>
                <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Fecha Obtención:</b>
                  </b-col>
                  <b-col>{{estudio.fecha_obtencion}}</b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Validado por SUNEDU?:</b>
                  </b-col>
                  <b-col v-if="estudio.validado_sunedu == true "> Sí </b-col>
                  <b-col v-if="estudio.validado_sunedu == false "> No </b-col>
                </b-row>
                <b-row  
                  class="mb-4">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Institución/Universidad:</b>
                  </b-col>
                  <b-col>{{estudio.institucion}}</b-col>
                </b-row>
              </b-container>
            </template>
                  </b-alert>
        </fieldset>
        
        
        <fieldset>
          <legend style="background-color: #64001D; color: white">CARGA FAMILIAR</legend>
                  <b-alert show variant="secondary">
            <template v-for="(familia) in familiar">
              <b-container :key="familia.id"
                style="background-color: #F8F9FA;"
                fluid>
                <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Datos del:</b>
                  </b-col>
                  <b-col v-if="familia.sexo == 'M' && familia.tipo_familiar_id == 2">HIJO</b-col>
                  <b-col v-if="familia.sexo == 'F' && familia.tipo_familiar_id == 2">HIJA</b-col>
                  <b-col v-if="familia.tipo_familiar_id == 1">{{familia.descripcion}}</b-col>
                </b-row>
                <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Nombres:</b>
                  </b-col>
                  <b-col>{{familia.nombres}}</b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Apellido Paterno:</b>
                  </b-col>
                  <b-col>{{familia.apellido_paterno}}</b-col>
  
                </b-row>
                <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Apellido Materno:</b>
                  </b-col>
                  <b-col>{{familia.apellido_materno}}</b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Nacionalidad:</b>
                  </b-col>
                  <b-col>{{familia.nacionalidad}}</b-col>
                  
                </b-row>
                <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Sexo:</b>
                  </b-col>
                   <b-col v-if="familia.sexo == 'Masculino' "> MASCULINO </b-col>
                   <b-col v-if="familia.sexo == 'Femenino' "> FEMENINO </b-col>

              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Fecha Nacimiento:</b>
                  </b-col>
                  <b-col>{{familia.fecha_nacimiento}}</b-col>

                 
                </b-row>
                <b-row  
                  class="mb-0">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Estado civil:</b>
                  </b-col>
                  <!-- <b-col>{{familia.estado_civil}}</b-col> -->
                  <b-col v-if="consulta.estado_civil == 'Soltero' "> SOLTERO </b-col>
                  <b-col v-if="consulta.estado_civil == 'Casado' "> CASADO </b-col>
                  <b-col v-if="consulta.estado_civil == 'Viudo' "> VIUDO </b-col>
                  <b-col v-if="consulta.estado_civil == 'Divorciado' "> DIVORCIADO </b-col>
                  <b-col v-if="consulta.estado_civil == 'Conviviente' "> CONVIVIENTE </b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Correo Personal:</b>
                  </b-col>
                  <b-col>{{familia.correo_principal}}</b-col>
                  
                </b-row>
                <!-- <b-row  
                  class="mb-4">
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Celular:</b>
                  </b-col>
                  <b-col>{{familia.celular}}</b-col>
              <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Telefono:</b>
                  </b-col>
                  <b-col>{{familia.telefono}}</b-col>
                </b-row> -->
      
              </b-container>
            </template>
                  </b-alert>
        </fieldset>
        <fieldset>
          <legend style="background-color: #64001D; color: white">TIPO DISCAPACIDAD</legend>
                  <b-alert show variant="secondary">
            <template v-for="(disc) in discapacidad">
              <b-container :key="disc.id"
                style="background-color: #F8F9FA;"
                fluid>
                <b-row  
                  class="mb-2">
                  <b-col sm="3" class="text-sm-right" style="color: #64001D;">
                    <b>Discapacidad:</b>
                  </b-col>
                  <b-col>{{disc.descripcion}}</b-col>
                </b-row>
              </b-container>
            </template>
          </b-alert>
        </fieldset>
  </div>
</template>
<script>
export default {
  name: "data-legajo",
  props: {
    persona_id: Number,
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
   this.getDataPersona();
   this.getDataDocumentos();
   this.getDataUbicaciones();
   this.getDataIdiomas();
   this.getDataEstudios();
   this.getDataFamilia();
   this.getDiscapacidad();
  },
  methods: {
    async getDataPersona(){
       await axios
        .get(`escalafon/consulta-persona/${this.persona_id}`)
        .then((response) => {
          this.consulta = response.data;
        })
        .catch((error) => {
          console.log(error);
        })
    },
    async getDataDocumentos(){
       await axios
        .get(`escalafon/consulta-documentos/${this.persona_id}`)
        .then((response) => {
          this.documentos = response.data;
        })
        .catch((error) => {
          console.log(error);
        })
    },
    async getDataUbicaciones(){
       await axios
        .get(`escalafon/consulta-ubicaciones/${this.persona_id}`)
        .then((response) => {
          this.ubicaciones = response.data;
        })
        .catch((error) => {
          console.log(error);
        })
    },
    async getDataIdiomas(){
       await axios
        .get(`escalafon/consulta-idiomas/${this.persona_id}`)
        .then((response) => {
          this.idiomas = response.data;
        })
        .catch((error) => {
          console.log(error);
        })
    },
    async getDataEstudios(){
       await axios
        .get(`escalafon/consulta-estudios/${this.persona_id}`)
        .then((response) => {
          this.estudios = response.data;
        })
        .catch((error) => {
          console.log(error);
        })
    },
    async getDataFamilia(){
       await axios
        .get(`escalafon/consulta-familiar/${this.persona_id}`)
        .then((response) => {
          this.familiar = response.data;
        })
        .catch((error) => {
          console.log(error);
        })
    },
    async getDiscapacidad(){
       await axios
        .get(`escalafon/consulta-discapacidad/${this.persona_id}`)
        .then((response) => {
          this.discapacidad = response.data;
        })
        .catch((error) => {
          console.log(error);
        })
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
  justify-content: center;
  align-items: center;
}
</style>