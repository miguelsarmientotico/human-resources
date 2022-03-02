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
            <b>Nacionalidad:</b>
          </b-col>
          <b-col><span v-html="consulta.nacionalidad" /></b-col>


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
          <b-col v-if="consulta.estado_civil == 'D' "> DIVORCIADO </b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Celular:</b>
          </b-col>
          <b-col><span v-html="consulta.celular" /></b-col>
        </b-row>



        </fieldset>

        <fieldset>
          <legend>DOCUMENTO DE IDENTIDAD</legend>
          <template v-for="(documento) in documentos">
            <b-row  
                :key="documento.id"
                class="mb-2">
              <b-col sm="3" class="text-sm-right">
                <b>Tipo Documento:</b>
              </b-col>
              <b-col>{{documento.descripcion}}</b-col>
              <b-col sm="3" class="text-sm-right">
                <b>Número:</b>
              </b-col>
              <b-col>{{documento.numero_documento}}</b-col>
              
              <b-container v-if="documento.tipo_documento_id == 4 && documento.servicio_militar == true" fluid>
                <b-row class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                      <b>Arma militar:</b> 
                  </b-col>
                  <b-col>
                    {{documento.arma_militar}}
                  </b-col>

                  <b-col sm="3" class="text-sm-right">
                    <b>Clase militar:</b> 
                  </b-col>
                  <b-col>
                    {{documento.clase_militar}}
                  </b-col>
                </b-row>
                <b-row class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Grado militar:</b> 
                  </b-col>
                  <b-col>
                    {{documento.grado_militar}}
                  </b-col>
                </b-row>
              </b-container>

              <b-container v-if="documento.tipo_documento_id == 5" fluid>
                <b-row class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Catégoria:</b>
                  </b-col>
                  <b-col>
                    {{documento.categoria_licencia}}
                  </b-col>
                </b-row>
              </b-container>
            </b-row>

          </template>

        </fieldset>
        
        <fieldset>
          <legend>DATOS DE UBICACION</legend>
          <template v-for="(ubicacion) in ubicaciones">
            <b-container :key="ubicacion.id"
                        fluid>
              <b-row  
                class="mb-2"
                >
                <b-container v-if="ubicacion.tipo == 'N' " fluid>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Pais Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Departamento Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                  </b-row>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Provincia Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Distrito Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                  </b-row>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Dirección Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.direccion}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Referencia Nacimiento:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.referencia}}
                    </b-col>
                  </b-row>
                </b-container>

                <b-container v-if="ubicacion.tipo == 'U' " fluid>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Pais Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Departamento Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                  </b-row>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Provincia Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Distrito Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                  </b-row>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Dirección Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.direccion}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Referencia Domicilio:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.referencia}}
                    </b-col>
                  </b-row>
                </b-container>

                <b-container v-if="ubicacion.tipo == 'D' " fluid>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Pais DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Departamento DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                  </b-row>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Provincia DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
                      <b>Distrito DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.ubigeo}}
                    </b-col>
                  </b-row>
                  <b-row class="mb-0">
                    <b-col sm="3" class="text-sm-right">
                      <b>Dirección DNI:</b>
                    </b-col>
                    <b-col>
                      {{ubicacion.direccion}}
                    </b-col>
                    <b-col sm="3" class="text-sm-right">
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
        </fieldset>
        
        <fieldset>
          <legend>IDIOMAS</legend>
          <template v-for="(idioma) in idiomas">
            
            <b-container :key="idioma.id"
             fluid>
              <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Idioma:</b>
                  </b-col>
                  <b-col>{{idioma.descripcion}}</b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Nivel Conversación:</b>
                  </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 1 "> Básico </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 2 "> Intermedio </b-col>
                  <b-col v-if="idioma.nivel_conversacion == 3 "> Avanzado </b-col>
              </b-row>
              <b-row  
                  class="mb-2">
                  <b-col sm="3" class="text-sm-right">
                    <b>Es Principal/Nativo:</b>
                  </b-col>
                  <b-col v-if="idioma.es_principal == true "> Sí </b-col>
                  <b-col v-if="idioma.es_principal == false "> No </b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Nivel Escritura:</b>
                  </b-col>
                  <b-col v-if="idioma.nivel_escritura == 1 "> Básico </b-col>
                  <b-col v-if="idioma.nivel_escritura == 2 "> Intermedio </b-col>
                  <b-col v-if="idioma.nivel_escritura == 3 "> Avanzado </b-col>
              </b-row>
            </b-container>
            
          </template>
        </fieldset>

        <fieldset>
          <legend>ESTUDIOS</legend>
            <template v-for="(estudio) in estudios">
              <b-container :key="estudio.id" fluid>
                <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Grado Académico:</b>
                  </b-col>
                  <b-col>{{estudio.grado}}</b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Escuela/Denominación:</b>
                  </b-col>
                  <b-col>{{estudio.escuela_grado}}</b-col>
                </b-row>
                <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Fecha Obtención:</b>
                  </b-col>
                  <b-col>{{estudio.fecha_obtencion}}</b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Validado por SUNEDU?:</b>
                  </b-col>
                  <b-col v-if="estudio.validado_sunedu == true "> Sí </b-col>
                  <b-col v-if="estudio.validado_sunedu == false "> No </b-col>
                </b-row>
                <b-row  
                  class="mb-2">
                  <b-col sm="3" class="text-sm-right">
                    <b>Institución/Universidad:</b>
                  </b-col>
                  <b-col>{{estudio.institucion}}</b-col>
                </b-row>
              </b-container>
            </template>

        </fieldset>
        
        
        <fieldset>
          <legend>CARGA FAMILIAR</legend>
            <template v-for="(familia) in familiar">
              <b-container :key="familia.id" fluid>
                <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Tipo:</b>
                  </b-col>
                  <b-col>{{familia.descripcion}}</b-col>
                  
                </b-row>
                <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Nombres:</b>
                  </b-col>
                  <b-col>{{familia.nombres}}</b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Apellido Paterno:</b>
                  </b-col>
                  <b-col>{{familia.apellido_paterno}}</b-col>
  
                </b-row>
                <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Apellido Materno:</b>
                  </b-col>
                  <b-col>{{familia.apellido_materno}}</b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Nacionalidad:</b>
                  </b-col>
                  <b-col>{{familia.nacionalidad}}</b-col>
                  
                </b-row>
                <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Sexo:</b>
                  </b-col>
                   <b-col v-if="familia.sexo == 'M' "> MASCULINO </b-col>
                   <b-col v-if="familia.sexo == 'F' "> FEMENINO </b-col>

                  <b-col sm="3" class="text-sm-right">
                    <b>Fecha Nacimiento:</b>
                  </b-col>
                  <b-col>{{familia.fecha_nacimiento}}</b-col>

                 
                </b-row>
                <b-row  
                  class="mb-0">
                  <b-col sm="3" class="text-sm-right">
                    <b>Estado civil:</b>
                  </b-col>
                  <!-- <b-col>{{familia.estado_civil}}</b-col> -->
                  <b-col v-if="familia.estado_civil == 'S' "> SOLTERO </b-col>
                  <b-col v-if="familia.estado_civil == 'C' "> CASADO </b-col>
                  <b-col v-if="familia.estado_civil == 'V' "> VIUDO </b-col>
                  <b-col v-if="familia.estado_civil == 'D' "> DIVORCIADO </b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Correo Personal:</b>
                  </b-col>
                  <b-col>{{familia.correo_principal}}</b-col>
                  
                </b-row>
                <b-row  
                  class="mb-2">
                  <b-col sm="3" class="text-sm-right">
                    <b>Celular:</b>
                  </b-col>
                  <b-col>{{familia.celular}}</b-col>
                  <b-col sm="3" class="text-sm-right">
                    <b>Telefono:</b>
                  </b-col>
                  <b-col>{{familia.telefono}}</b-col>
                </b-row>
      
              </b-container>
            </template>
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
    };
  },
  created() {
   this.getDataPersona();
   this.getDataDocumentos();
   this.getDataUbicaciones();
   this.getDataIdiomas();
   this.getDataEstudios();
   this.getDataFamilia();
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
          console.log("ubicaciones:", this.ubicaciones);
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
          console.log("idiomas:", this.idiomas);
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
          console.log("estudios:", this.estudios);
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
          console.log("familiar:", this.familiar);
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
}
</style>