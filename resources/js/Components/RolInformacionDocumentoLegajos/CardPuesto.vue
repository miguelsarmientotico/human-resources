<template>
  <b-card
    no-body
    style="max-width: 20rem; background-color: #f4dddd;"
    class="mx-auto"
  >
    <template #header>
      <h4 class="mb-0">Datos del Trabajador</h4>
    </template>
    <b-card-body>
        <center>
          <p>
          <b>Codigo: </b>
          </br>
          {{ !data_puesto ? "" : data_puesto.codigo }}
          </p>
        </center>
        <center>
          <p>
          <b>Estado: </b>
          </br>{{ !data_puesto ? "" : data_puesto.estado }}
          </p>
        </center>
        <center>
          <p>
          <b>Tipo de Trabajador: </b>
          </br>{{ !data_puesto ? "" : data_puesto.tipo_trabajador.nombre }}
          </p>
        </center>
        <center>
          <p>
          <b>Condicion de Trabajador: </b>
          </br>{{ !data_puesto ? "" : data_puesto.condicion_trabajador.nombre }}
          </p>
        </center>
        <center>
          <p>
          <b>Categoria de Trabajador: </b>
          </br>{{ !data_puesto ? "" : data_puesto.categoria_trabajador.nombre }}
          </p>
        </center>
        <center>
          <p>
          <b>Dependencia del Trabajador: </b>
          </br>{{ !data_puesto ? "" : data_puesto.dependencia.nombre }}
          </p>
        </center>
        <center>
          <p>
          <b>Ubicacion del Trabajador: </b>
          </br>{{ !data_puesto ? "" : data_puesto.ubicacion.nombre }}
          </p>
        </center>
        <center>
          <p>
          <b>Es Jefe: </b>
          </br>{{ !data_puesto ? "" : data_puesto.es_jefe }}
          </p>
        </center>
    </b-card-body>
  </b-card>
</template>
<script>
  export default {
    inject: ['data_puesto'],
    name: "components.card_puesto",
  };
</script>
