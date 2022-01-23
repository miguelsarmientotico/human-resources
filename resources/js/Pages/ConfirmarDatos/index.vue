<template>
  <app-layout-banner>
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <meta http-equiv="X-UA-Compatible" content="ie=edge" />
      <title>Tailwind Profile Card Template : Tailwind Toolbox</title>
      <meta name="description" content="" />
      <meta name="keywords" content="" />
      <meta name="author" content="" />
      <link rel="stylesheet" href="https://unpkg.com/tailwindcss/dist/tailwind.min.css" />
      <link
        href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css"
        rel="stylesheet"
      />
    </head>
    <div class="tw-max-w-7xl tw-mx-auto tw-px-4 sm:tw-px-6 lg:tw-px-8">
      <body class="tw-antialiased tw-font-sans">
        <div
          class="tw-bg-gray-100 tw-max-w-6xl tw-flex tw-overflow-hidden tw-items-center tw-h-auto tw-flex-wrap tw-mx-auto tw-my-32 lg:tw-my-0"
        >
          <div class="tw-max-w-7xl tw-mx-auto tw-py-6 sm:tw-px-6 lg:tw-px-8">
            <!-- Seccion 1 -->
            <div
              class="tw-flex tw-justify-center tw-mt-10 sm:tw-mt-1 tw-bg-red-900 sm:tw-rounded-md"
            >
              <div class="tw-hidden sm:tw-block" aria-hidden="true">
                <div class="tw-py-2"></div>
              </div>
              <div class="md:tw-grid md:tw-grid-cols-3 md:tw-gap-2 tw-m-3">
                <div class="md:tw-col-span-1">
                  <div
                    class="tw-relative tw-bg-yellow-100 tw-py-6 tw-px-6 tw-rounded-3xl tw-w-64 tw-my-4 sm:tw-px-3 tw-shadow-xl"
                  >
                    <div class="tw-mt-8">
                      <h3 class="tw-text-xl tw-font-semibold tw-my-2 tw-text-gray-900">
                        Confirmación de datos
                      </h3>
                      <div class="tw-flex tw-space-x-2 tw-text-gray-900 tw-text-base">
                        <p class="tw-mt-1 tw-text-sm tw-text-gray-600 tw-text-justify">
                          Confirma si los datos mostrados son correctos, de esta forma nos
                          mantendremos en contacto contigo. Puedes actualizar tu email,
                          teléfono o los datos de tu dirección actual. Si los demás datos
                          han cambiado, o fueron llenados erroneamente y deseas
                          actualizarlos por favor contáctate con
                          <b>abc@unsa.edu.pe</b>.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="tw-mt-5 md:tw-mt-0 md:tw-col-span-2">
                  <jet-validation-errors class="tw-mb-4" />
                  <ValidationObserver v-slot="{ invalid }">
                    <form action="#" method="POST" @submit.prevent="Confirmar">
                      <div
                        class="shadow overflow-hidden sm:rounded-md border-2 border-gray-900"
                      >
                        <div class="px-4 py-5 bg-white sm:p-6">
                          <div
                            class="grid grid-cols-1 gap-6 shadow overflow-hidden sm:rounded-md border-2 border-red-900 col-span-6"
                          >
                            <div class="px-4 py-5 bg-white sm:p-6">
                              <div class="grid grid-cols-1 gap-2">
                                <h3 class="font-semibold leading-tight text-gray-900">
                                  Datos Personales
                                </h3>
                                <hr />
                                <br />
                              </div>
                              <div class="grid grid-cols-6 gap-6">
                                <div class="col-span-2 sm:col-span-3">
                                  <label
                                    for="doc"
                                    class="block text-sm font-medium text-gray-700"
                                    >Documento de Identidad: {{ docTipo }}</label
                                  >
                                  <input
                                    disabled
                                    :value="$page.props.user.ndoc"
                                    type="text"
                                    name="ndoc"
                                    id="ndoc"
                                    autocomplete="ndoc"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  />
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="apPaterno"
                                    class="block text-sm font-medium text-gray-700"
                                    >Apellido Paterno</label
                                  >
                                  <input
                                    disabled
                                    :value="$page.props.user.fathername"
                                    type="text"
                                    name="apPaterno"
                                    id="apPaterno"
                                    autocomplete="apPaterno"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  />
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="apMaterno"
                                    class="block text-sm font-medium text-gray-700"
                                    >Apellido Materno</label
                                  >
                                  <input
                                    disabled
                                    :value="$page.props.user.mothername"
                                    type="text"
                                    name="apMaterno"
                                    id="apMaterno"
                                    autocomplete="apMaterno"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  />
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="nombres"
                                    class="block text-sm font-medium text-gray-700"
                                    >Nombres</label
                                  >
                                  <input
                                    disabled
                                    :value="$page.props.user.firstname"
                                    type="text"
                                    name="nombres"
                                    id="nombres"
                                    autocomplete="nombres"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  />
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="email"
                                    class="block text-sm font-medium text-gray-700"
                                    >Correo Electrónico</label
                                  >
                                  <ValidationProvider
                                    name="Correo electrónico"
                                    :rules="{ required: true, email: true }"
                                    v-slot="{ errors }"
                                  >
                                    <input
                                      v-model="form.email"
                                      type="text"
                                      name="email"
                                      id="email"
                                      autocomplete="email"
                                      class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                    />
                                    <div
                                      v-if="errors.length"
                                      class="flex items-center text-yellow-500 max-w-sm w-full bg-yellow-100 shadow-md rounded-lg overflow-hidden"
                                    >
                                      <div class="w-10 border-r px-2">
                                        <svg
                                          class="w-6 h-6"
                                          fill="none"
                                          stroke="currentColor"
                                          viewBox="0 0 24 24"
                                          xmlns="http://www.w3.org/2000/svg"
                                        >
                                          <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                          ></path>
                                        </svg>
                                      </div>
                                      <div class="flex items-center mx-3 text-sm">
                                        {{ errors[0] }}
                                      </div>
                                    </div>
                                  </ValidationProvider>
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="telefono"
                                    class="block text-sm font-medium text-gray-700"
                                    >Teléfono/Celular</label
                                  >
                                  <ValidationProvider
                                    name="Teléfono"
                                    :rules="{ required: true, max: 15, numeric: true }"
                                    v-slot="{ errors }"
                                  >
                                    <input
                                      v-model="form.telefono"
                                      type="text"
                                      name="telefono"
                                      id="telefono"
                                      autocomplete="telefono"
                                      class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                    />
                                    <div
                                      v-if="errors.length"
                                      class="flex items-center text-yellow-500 max-w-sm w-full bg-yellow-100 shadow-md rounded-lg overflow-hidden"
                                    >
                                      <div class="w-10 border-r px-2">
                                        <svg
                                          class="w-6 h-6"
                                          fill="none"
                                          stroke="currentColor"
                                          viewBox="0 0 24 24"
                                          xmlns="http://www.w3.org/2000/svg"
                                        >
                                          <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                          ></path>
                                        </svg>
                                      </div>
                                      <div class="flex items-center mx-3 text-sm">
                                        {{ errors[0] }}
                                      </div>
                                    </div>
                                  </ValidationProvider>
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="telefono_emergencia"
                                    class="block text-sm font-medium text-gray-700"
                                    >Teléfono/Celular de Emergencia</label
                                  >
                                  <ValidationProvider
                                    name="Teléfono de emergencia"
                                    :rules="{ required: true, max: 15, numeric: true }"
                                    v-slot="{ errors }"
                                  >
                                    <input
                                      v-model="form.telefono_emergencia"
                                      type="text"
                                      name="telefono_emergencia"
                                      id="telefono_emergencia"
                                      autocomplete="telefono_emergencia"
                                      class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                    />
                                    <div
                                      v-if="errors.length"
                                      class="flex items-center text-yellow-500 max-w-sm w-full bg-yellow-100 shadow-md rounded-lg overflow-hidden"
                                    >
                                      <div class="w-10 border-r px-2">
                                        <svg
                                          class="w-6 h-6"
                                          fill="none"
                                          stroke="currentColor"
                                          viewBox="0 0 24 24"
                                          xmlns="http://www.w3.org/2000/svg"
                                        >
                                          <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                          ></path>
                                        </svg>
                                      </div>
                                      <div class="flex items-center mx-3 text-sm">
                                        {{ errors[0] }}
                                      </div>
                                    </div>
                                  </ValidationProvider>
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="city"
                                    class="block text-sm font-medium text-gray-700"
                                    >Sexo</label
                                  >
                                  <input
                                    disabled
                                    :value="
                                      postulante.sexo == 'F' ? 'Femenino' : 'Masculino'
                                    "
                                    type="text"
                                    name="sexo"
                                    id="sexo"
                                    autocomplete="sexo"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  />
                                </div>
                              </div>
                            </div>
                          </div>
                          <br />
                          <div
                            class="grid grid-cols-1 gap-6 shadow overflow-hidden sm:rounded-md border-2 border-red-900 col-span-6"
                          >
                            <div class="px-4 py-5 bg-white sm:p-6">
                              <div class="grid grid-cols-1 gap-2">
                                <h3 class="font-semibold leading-tight text-gray-900">
                                  Datos de Dirección Actual
                                </h3>
                                <hr />
                                <br />
                              </div>
                              <div class="grid grid-cols-6 gap-6">
                                <div class="col-span-6 sm:col-span-6 lg:col-span-2">
                                  <label
                                    for="Ddir"
                                    class="block text-sm font-medium text-gray-700"
                                    >Departamento</label
                                  >
                                  <select
                                    v-model="Ddir"
                                    id="Ddir"
                                    name="Ddir"
                                    autocomplete="Ddir"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  >
                                    <option
                                      v-for="dpto in departamentos"
                                      :key="dpto.id"
                                      :value="dpto.dpto"
                                    >
                                      {{ dpto.description }}
                                    </option>
                                  </select>
                                </div>
                                <div class="col-span-6 sm:col-span-3 lg:col-span-2">
                                  <label
                                    for="Prdir"
                                    class="block text-sm font-medium text-gray-700"
                                    >Provincia</label
                                  >
                                  <select
                                    v-model="Prdir"
                                    id="Prdir"
                                    name="Prdir"
                                    autocomplete="Prdir"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  >
                                    <option
                                      v-for="prov in provincias_dir"
                                      :key="prov.id"
                                      :value="prov.prov"
                                    >
                                      {{ prov.description }}
                                    </option>
                                  </select>
                                </div>
                                <div class="col-span-6 sm:col-span-3 lg:col-span-2">
                                  <label
                                    for="Didir"
                                    class="block text-sm font-medium text-gray-700"
                                    >Distrito</label
                                  >
                                  <select
                                    v-model="Didir"
                                    id="Didir"
                                    name="Didir"
                                    autocomplete="Didir"
                                    class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                  >
                                    <option
                                      v-for="dist in distritos_dir"
                                      :key="dist.id"
                                      :value="dist.dist"
                                    >
                                      {{ dist.description }}
                                    </option>
                                  </select>
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                  <label
                                    for="direccion"
                                    class="block text-sm font-medium text-gray-700"
                                    >Dirección</label
                                  >
                                  <ValidationProvider
                                    name="Dirección"
                                    :rules="{ required: true, max: 60 }"
                                    v-slot="{ errors }"
                                  >
                                    <input
                                      v-model="form.direccion"
                                      type="text"
                                      name="direccion"
                                      id="direccion"
                                      autocomplete="direccion"
                                      class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:border-red-900 focus:z-10 sm:text-sm"
                                    />
                                    <div
                                      v-if="errors.length"
                                      class="flex items-center text-yellow-500 max-w-sm w-full bg-yellow-100 shadow-md rounded-lg overflow-hidden"
                                    >
                                      <div class="w-10 border-r px-2">
                                        <svg
                                          class="w-6 h-6"
                                          fill="none"
                                          stroke="currentColor"
                                          viewBox="0 0 24 24"
                                          xmlns="http://www.w3.org/2000/svg"
                                        >
                                          <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                          ></path>
                                        </svg>
                                      </div>
                                      <div class="flex items-center mx-3 text-sm">
                                        {{ errors[0] }}
                                      </div>
                                    </div>
                                  </ValidationProvider>
                                </div>
                              </div>
                            </div>
                          </div>
                          <br />
                          <div
                            class="tw-grid tw-grid-cols-1 tw-gap-6 tw-shadow tw-overflow-hidden sm:tw-rounded-md tw-border-2 tw-border-red-900 tw-col-span-6"
                          >
                            <div class="tw-px-4 tw-py-5 tw-bg-white sm:tw-p-6">
                              <div class="tw-grid tw-grid-cols-1 tw-gap-2">
                                <h3
                                  class="tw-font-semibold tw-leading-tight tw-text-gray-900"
                                >
                                  Datos de Nacimiento
                                </h3>
                                <hr />
                                <br />
                              </div>
                              <div class="tw-grid tw-grid-cols-6 tw-gap-6">
                                <!--<div class="tw-col-span-6 sm:tw-col-span-3">
                          <label
                            for="Pnac"
                            class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                            >País Nacimiento</label
                          >
                          <input
                            disabled
                            v-model="Pnac"
                            type="text"
                            name="Pnac"
                            id="Pnac"
                            autocomplete="Pnac"
                            class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                          />
                        </div>
                        <div
                          v-show="Pnac !== '1'"
                          class="tw-col-span-6 sm:tw-col-span-3"
                        >
                          <label
                            for="Enac"
                            class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                            >Estado Nacimiento</label
                          >
                          <input
                            disabled
                            v-model="Enac"
                            type="text"
                            name="Enac"
                            id="Enac"
                            autocomplete="Enac"
                            class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                          />
                        </div>-->
                                <div
                                  class="tw-col-span-6 sm:tw-col-span-6 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Fnac"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Fecha de Nacimiento</label
                                  >
                                  <input
                                    disabled
                                    :value="postulante.fnac"
                                    type="text"
                                    name="Fnac"
                                    id="Fnac"
                                    autocomplete="Fnac"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                                <div class="tw-col-span-6">
                                  <h3
                                    class="tw-font-semibold tw-block tw-text-base tw-text-gray-700"
                                  >
                                    Lugar de Nacimiento:
                                  </h3>
                                </div>
                                <div
                                  class="tw-col-span-6 sm:tw-col-span-6 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Dnac"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Departamento</label
                                  >
                                  <input
                                    disabled
                                    :value="
                                      getValue(Dnac, departamentos, 'dpto') +
                                      ' (' +
                                      Dnac +
                                      ')'
                                    "
                                    type="text"
                                    name="Dnac"
                                    id="Dnac"
                                    autocomplete="Dnac"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                                <div
                                  class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Prnac"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Provincia</label
                                  >
                                  <input
                                    disabled
                                    :value="
                                      getValue(Prnac, provincias_nac, 'prov') +
                                      ' (' +
                                      Prnac +
                                      ')'
                                    "
                                    type="text"
                                    name="Prnac"
                                    id="Prnac"
                                    autocomplete="Prnac"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                                <div
                                  class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Dinac"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Distrito</label
                                  >
                                  <input
                                    disabled
                                    :value="
                                      getValue(Dinac, distritos_nac, 'dist') +
                                      ' (' +
                                      Dinac +
                                      ')'
                                    "
                                    type="text"
                                    name="Dinac"
                                    id="Dinac"
                                    autocomplete="Dinac"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                              </div>
                            </div>
                          </div>
                          <br />
                          <div
                            class="tw-grid tw-grid-cols-1 tw-gap-6 tw-shadow tw-overflow-hidden sm:tw-rounded-md tw-border-2 tw-border-red-900 tw-col-span-6"
                          >
                            <div class="tw-px-4 tw-py-5 tw-bg-white sm:tw-p-6">
                              <div class="tw-grid tw-grid-cols-1 tw-gap-2">
                                <h3
                                  class="tw-font-semibold tw-leading-tight tw-text-gray-900"
                                >
                                  Datos Académicos
                                </h3>
                                <hr />
                                <br />
                              </div>
                              <div class="grid grid-cols-6 gap-6">
                                <div class="col-span-6">
                                  <h3 class="font-semibold block text-base text-gray-700">
                                    Lugar donde culminó sus Estudios secundarios:
                                  </h3>
                                </div>
                                <div
                                  v-show="!Cextranjero"
                                  class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Dedu"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Departamento</label
                                  >
                                  <input
                                    disabled
                                    :value="getValue(Dedu, departamentos, 'dpto')"
                                    type="text"
                                    name="Dedu"
                                    id="Dedu"
                                    autocomplete="Dedu"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                                <div
                                  v-show="!Cextranjero"
                                  class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Predu"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Provincia</label
                                  >
                                  <input
                                    disabled
                                    :value="getValue(Predu, provincias_cole, 'prov')"
                                    type="text"
                                    name="Predu"
                                    id="Predu"
                                    autocomplete="Predu"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                                <div
                                  v-show="!Cextranjero"
                                  class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Diedu"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Distrito</label
                                  >
                                  <input
                                    disabled
                                    :value="getValue(Diedu, distritos_cole, 'dist')"
                                    type="text"
                                    name="Diedu"
                                    id="Diedu"
                                    autocomplete="Diedu"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                                <div
                                  v-show="!Cextranjero"
                                  class="tw-col-span-4 sm:tw-col-span-3 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Ceedu"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Centro Educativo</label
                                  >
                                  <input
                                    disabled
                                    :value="postulante.nombre"
                                    type="text"
                                    name="Ceedu"
                                    id="Ceedu"
                                    autocomplete="Ceedu"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                                <div
                                  class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                                >
                                  <label
                                    for="Fegreso"
                                    class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                    >Año de Egreso</label
                                  >
                                  <input
                                    disabled
                                    :value="postulante.ano_egre"
                                    type="text"
                                    name="Fegreso"
                                    id="Fegreso"
                                    autocomplete="Fegreso"
                                    class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  />
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div
                          class="tw-px-4 tw-py-3 tw-bg-gray-50 tw-text-right sm:tw-px-6"
                        >
                          <button
                            type="submit"
                            class="tw-inline-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-shadow-sm tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-red-900 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
                            :class="{
                              'tw-opacity-25': form.processing || invalid,
                            }"
                            :disabled="form.processing || invalid"
                          >
                            Confirmar
                          </button>
                        </div>
                      </div>
                    </form>
                  </ValidationObserver>
                </div>
              </div>
            </div>
            <!-- Fin Seccion 1 -->
          </div>
        </div>
      </body>
    </div>
  </app-layout-banner>
</template>

<script>
import AppLayoutBanner from "@/Layouts/AppLayoutBanner";
import JetValidationErrors from "@/Jetstream/ValidationErrors";

export default {
  components: {
    AppLayoutBanner,
    JetValidationErrors,
  },
  head() {
    return {
      title: "Confirmar Datos",
      meta: [
        {
          hid: "confirmardatos",
          name: "confirmardatos-sisadmision",
          content: "confirmar datos del postulante",
        },
      ],
      htmlAttrs: {
        lang: "es",
      },
    };
  },
  props: [
    "postulante",
    "ubigeo_nacimiento",
    "ubigeo_direccion",
    "ubigeo_colegio",
    "proceso_fase_id",
    "tipo_extraordinario_id",
  ],
  mounted() {
    this.buscarDocuTipo();
    this.loadDepartamentos();
    this.loadProvinciasDir();
    this.loadDistritosDir();
    this.loadProvinciasNac();
    this.loadDistritosNac();
    this.loadProvinciasEdu();
    this.loadDistritosEdu();
  },
  data() {
    return {
      docTipo: null,
      Ddir: this.ubigeo_direccion.dpto,
      departamentos: [],
      Prdir: this.ubigeo_direccion.prov,
      provincias_dir: [],
      Didir: this.ubigeo_direccion.dist,
      distritos_dir: [],
      Pnac: "",
      Enac: "",
      Dnac: this.ubigeo_nacimiento.dpto,
      Prnac: this.ubigeo_nacimiento.prov,
      provincias_nac: [],
      Dinac: this.ubigeo_nacimiento.dist,
      distritos_nac: [],
      Dedu: this.ubigeo_colegio.dpto,
      Predu: this.ubigeo_colegio.prov,
      provincias_cole: [],
      Diedu: this.ubigeo_colegio.dist,
      distritos_cole: [],
      Cextranjero: "",
      Ceedu: "",
      Fegreso: "",

      form: this.$inertia.form({
        postulante_id: this.postulante.id,
        email: this.$page.props.user.email,
        ubig_dire_id: "",
        direccion: this.postulante.direccion,
        telefono: this.postulante.telefono,
        telefono_emergencia: this.postulante.telefono_emergencia,
        proceso_fase_id: this.proceso_fase_id,
        tipo_extraordinario_id: this.tipo_extraordinario_id,
      }),
    };
  },
  watch: {
    Ddir() {
      this.Prdir = "01";
      this.Didir = "01";
      this.loadProvinciasDir();
      this.loadDistritosDir();
    },
    Prdir() {
      this.Didir = "01";
      this.loadDistritosDir();
    },
  },
  methods: {
    Confirmar() {
      this.getIDDistrito();
      this.$inertia.post(
        route("postulantes.update", { postulante: this.postulante.id }),
        this.form
      );
    },
    async buscarDocuTipo() {
      const response = await axios.get(
        `api/docu_tipos/${this.$page.props.user.docu_tipo_id}`
      );
      this.docTipo = response.data;
    },
    async loadDepartamentos() {
      const response = await axios.get(`api/ubigeos/departamentos`);
      this.departamentos = response.data;
    },
    async loadProvinciasDir() {
      const response = await axios.get(`api/ubigeos/${this.Ddir}/provincias`);
      this.provincias_dir = response.data;
    },
    async loadDistritosDir() {
      const response = await axios.get(
        `api/ubigeos/${this.Ddir}/${this.Prdir}/distritos`
      );
      this.distritos_dir = response.data;
    },
    async loadProvinciasNac() {
      const response = await axios.get(
        `api/ubigeos/${this.ubigeo_nacimiento.dpto}/provincias`
      );
      this.provincias_nac = response.data;
    },
    async loadDistritosNac() {
      const response = await axios.get(
        `api/ubigeos/${this.ubigeo_nacimiento.dpto}/${this.ubigeo_nacimiento.prov}/distritos`
      );
      this.distritos_nac = response.data;
    },
    async loadProvinciasEdu() {
      const response = await axios.get(
        `api/ubigeos/${this.ubigeo_colegio.dpto}/provincias`
      );
      this.provincias_cole = response.data;
    },
    async loadDistritosEdu() {
      const response = await axios.get(
        `api/ubigeos/${this.ubigeo_colegio.dpto}/${this.ubigeo_colegio.prov}/distritos`
      );
      this.distritos_cole = response.data;
    },
    getValue(value, array, category) {
      if (array.length) {
        for (var i in array) {
          switch (category) {
            case "dpto":
              if (array[i].dpto == value) return array[i].description;
              break;
            case "prov":
              if (array[i].prov == value) return array[i].description;
              break;
            case "dist":
              if (array[i].dist == value) return array[i].description;
              break;
            default:
              break;
          }
        }
      }
    },
    getIDDistrito() {
      let dist = this.Didir;
      for (var i in this.distritos_dir) {
        if (this.distritos_dir[i].dist == dist)
          this.form.ubig_dire_id = this.distritos_dir[i].id;
      }
    },
  },
};
</script>

<style lang="css">
input:disabled {
  --tw-bg-opacity: 1;
  background-color: rgba(229, 231, 235, var(--tw-bg-opacity));
}
</style>