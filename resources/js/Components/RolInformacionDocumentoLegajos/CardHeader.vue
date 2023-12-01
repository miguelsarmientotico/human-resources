<template>
  <div class="card-header">
    <ol class="breadcrumb">
      <li v-for="(text_header, index) in header_list" :key="index" class="breadcrumb-item active">
        {{text_header}}
      </li>
    </ol>
  </div>
</template>

<script>
  export default {
    inject: ['header_list'],
    name: "components.card_header",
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
