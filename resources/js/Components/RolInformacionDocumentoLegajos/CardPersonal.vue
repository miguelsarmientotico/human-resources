<template>
  <b-card
    no-body
    style="max-width: 20rem; background-color: #f4dddd;"
    class="mx-auto"
  >
    <template #header>
      <h4 class="mb-0">Datos Personales</h4>
    </template>
    <b-card-body>
        <center class="m-4"><img class="m-4 circle responsive-img" style="width: 60px; height: 60px" src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.iconpacks.net%2Ficons%2F2%2Ffree-user-icon-3296-thumb.png&f=1&nofb=1"></center>
        <center>
          <p>
          <b>Nombres:</b></br>{{data_persona.nombres}}
          </p>
        </center>
        <center>
          <p>
          <b>Correo Institucional:</b></br>{{data_persona.correo_institucional}}
          </p>
        </center>
        <center>
          <p>
          <b>Nacionalidad:</b></br>{{data_persona.nacionalidad}}
          </p>
        </center>
        <center>
          <p>
          <b>Fecha de Nacimiento:</b></br>{{data_persona.fecha_nacimiento}}
          </p>
        </center>
    </b-card-body>
  </b-card>
</template>
<script>
  export default {
    inject: ['data_persona'],
    name: "components.card_personal",
  };
</script>
