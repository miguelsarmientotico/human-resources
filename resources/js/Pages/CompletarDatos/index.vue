<template>
  <app-layout-banner>
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <meta http-equiv="X-UA-Compatible" content="ie=edge" />
      <meta name="description" content="" />
      <meta name="keywords" content="" />
      <meta name="author" content="" />
      <link rel="stylesheet" href="https://unpkg.com/tailwindcss/dist/tailwind.min.css" />
      <link
        href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css"
        rel="stylesheet"
      />
    </head>
    <body class="tw-antialiased tw-font-sans">
      <div
        class="tw-bg-gray-100 tw-max-w-4xl tw-flex tw-overflow-hidden tw-items-center tw-h-auto tw-flex-wrap tw-mx-auto tw-my-32 lg:tw-my-0"
      >
        <div class="tw-max-w-7xl tw-mx-auto tw-py-6 sm:tw-px-6 lg:tw-px-8">
          <ValidationObserver v-slot="{ invalid }">
            <form @submit.prevent="Guardar" enctype="multipart/form-data">
              <!-- Seccion 1 -->
              <div
                class="tw-flex tw-justify-center tw-mt-10 sm:tw-mt-1 tw-bg-red-900 sm:tw-rounded-md"
              >
                <div class="tw-hidden sm:tw-block" aria-hidden="true">
                  <div class="tw-py-2"></div>
                </div>
                <div
                  class="tw-items-center md:tw-grid md:tw-grid-cols-3 md:tw-gap-2 tw-m-3"
                >
                  <div class="md:tw-col-span-1">
                    <div
                      class="tw-relative tw-bg-yellow-100 tw-py-6 tw-px-6 tw-rounded-3xl tw-w-64 tw-my-4 sm:tw-px-3 tw-shadow-xl"
                    >
                      <div class="tw-m-auto">
                        <h3 class="tw-text-xl tw-font-semibold tw-my-2 tw-text-gray-900">
                          Información Personal
                        </h3>
                        <div class="tw-flex tw-space-x-2 tw-text-gray-900 tw-text-base">
                          <p class="tw-mt-1 tw-text-sm tw-text-justify">
                            Procura indicar un correo electrónico personal y de uso
                            frecuente, ya que por ese medio nos mantendremos en
                            comunicación. Todos tus datos serán considerados correctos,
                            completos, verdaderos y con caracter de
                            <b>Declaración Jurada</b>.
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tw-mt-5 md:tw-mt-0 md:tw-col-span-2">
                    <div
                      class="tw-shadow tw-overflow-hidden sm:tw-rounded-md tw-border-2 tw-border-red-900"
                    >
                      <div class="tw-px-4 tw-py-5 tw-bg-white sm:tw-p-6">
                        <div class="tw-grid tw-grid-cols-6 tw-gap-2">
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="doc"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Documento de Identidad: {{ docTipo }}</label
                            >
                            <input
                              disabled
                              :value="user.ndoc"
                              type="text"
                              name="ndoc"
                              id="ndoc"
                              autocomplete="ndoc"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            />
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="apPaterno"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Apellido Paterno</label
                            >
                            <input
                              disabled
                              :value="user.fathername"
                              type="text"
                              name="apPaterno"
                              id="apPaterno"
                              autocomplete="apPaterno"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            />
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="apMaterno"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Apellido Materno</label
                            >
                            <input
                              disabled
                              :value="user.mothername"
                              type="text"
                              name="apMaterno"
                              id="apMaterno"
                              autocomplete="apMaterno"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            />
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="nombres"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Nombres</label
                            >
                            <input
                              disabled
                              :value="user.firstname"
                              type="text"
                              name="nombres"
                              id="nombres"
                              autocomplete="nombres"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            />
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="email"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Correo Electrónico</label
                            >
                            <input
                              disabled
                              :value="user.email"
                              type="text"
                              name="email"
                              id="email"
                              autocomplete="email"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            />
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="telefono"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Teléfono/Celular</label
                            >
                            <ValidationProvider
                              name="Teléfono"
                              :rules="{ required: true, max: 15, numeric: true }"
                              v-slot="{ errors }"
                            >
                              <input
                                v-model="form.telefono"
                                type="number"
                                pattern="[0-9]"
                                name="telefono"
                                id="telefono"
                                autocomplete="telefono"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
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
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                            {{ this.$page.props.errors.telefono }}
                          </div>-->
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="telefono_emergencia"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Teléfono/Celular de Emergencia</label
                            >
                            <ValidationProvider
                              name="Teléfono de emergencia"
                              :rules="{ required: true, max: 15, numeric: true }"
                              v-slot="{ errors }"
                            >
                              <input
                                v-model="form.telefono_emergencia"
                                type="number"
                                name="telefono_emergencia"
                                id="telefono_emergencia"
                                pattern="[0-9]"
                                autocomplete="telefono_emergencia"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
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
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                            {{ this.$page.props.errors.telefono_emergencia }}
                          </div>-->
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="city"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Sexo</label
                            >
                            <div class="tw-mt-2">
                              <label class="tw-inline-flex tw-items-center">
                                <input
                                  v-model="form.sexo"
                                  type="radio"
                                  class="tw-form-radio"
                                  name="Smas"
                                  value="M"
                                  :disabled="datos_siac && datos_siac.sex"
                                />
                                <span
                                  class="tw-block tw-w-full tw-shadow-sm tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  >Masculino</span
                                >
                              </label>
                              <label class="tw-inline-flex tw-items-center tw-ml-6">
                                <input
                                  v-model="form.sexo"
                                  type="radio"
                                  class="tw-form-radio"
                                  name="Sfem"
                                  value="F"
                                  :disabled="datos_siac && datos_siac.sex"
                                />
                                <span
                                  class="tw-block tw-w-full tw-shadow-sm tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  >Femenino</span
                                >
                              </label>
                            </div>
                            <div
                              v-if="errors.sexo"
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
                                Debe seleccionar un género obligatoriamente
                              </div>
                            </div>
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.sexo }}
                            </div>-->
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tw-hidden sm:tw-block" aria-hidden="true">
                    <div class="tw-py-2"></div>
                  </div>
                </div>
              </div>
              <!-- Fin Seccion 1 -->
              <div class="tw-hidden sm:tw-block tw-bg-gray-100" aria-hidden="true">
                <div class="tw-py-5">
                  <div class="tw-border-t tw-border-red-900"></div>
                </div>
              </div>
              <!-- Seccion 2 -->
              <div
                class="tw-flex tw-justify-center tw-mt-10 sm:tw-mt-1 tw-bg-red-900 sm:tw-rounded-md"
              >
                <div class="tw-hidden sm:tw-block" aria-hidden="true">
                  <div class="tw-py-2"></div>
                </div>
                <div
                  class="tw-items-center md:tw-grid md:tw-grid-cols-3 md:tw-gap-2 tw-m-3"
                >
                  <div class="md:tw-col-span-1">
                    <div
                      class="tw-relative tw-bg-yellow-100 tw-py-6 tw-px-6 tw-rounded-3xl tw-w-64 tw-my-4 sm:tw-px-3 tw-shadow-xl"
                    >
                      <div class="tw-m-auto">
                        <h3 class="tw-text-xl tw-font-semibold tw-my-2 tw-text-gray-900">
                          Datos de Dirección Actual
                        </h3>
                        <div class="tw-flex tw-space-x-2 tw-text-gray-900 tw-text-base">
                          <p class="tw-mt-1 tw-text-sm tw-text-justify">
                            Considere los datos reales y exactos de su
                            <b>Residencia Actual</b>.
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tw-mt-5 md:tw-mt-0 md:tw-col-span-2">
                    <div
                      class="tw-shadow tw-overflow-hidden sm:tw-rounded-md tw-border-2 tw-border-red-900"
                    >
                      <div class="tw-px-4 tw-py-5 tw-bg-white sm:tw-p-6">
                        <div class="tw-grid tw-grid-cols-6 tw-gap-6">
                          <div class="tw-col-span-6 sm:tw-col-span-6 lg:tw-col-span-2">
                            <label
                              for="Ddir"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Departamento</label
                            >
                            <select
                              v-model="Ddir"
                              id="Ddir"
                              name="Ddir"
                              autocomplete="Ddir"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            >
                              <option disabled value="" selected>
                                Seleccione Departamento
                              </option>
                              <option
                                v-for="dpto in departamentos"
                                :key="dpto.id"
                                :value="dpto.dpto"
                              >
                                {{ dpto.description }}
                              </option>
                            </select>
                            <div
                              v-if="errors.Ddir"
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
                                Debe seleccionar un departamento obligatoriamente
                              </div>
                            </div>
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.ubig_dire_id }}
                            </div>-->
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2">
                            <label
                              for="Prdir"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Provincia</label
                            >
                            <select
                              v-model="Prdir"
                              id="Prdir"
                              name="Prdir"
                              autocomplete="Prdir"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            >
                              <option disabled value="" selected>
                                Seleccione Provincia
                              </option>
                              <option
                                v-for="prov in provincias_dir"
                                :key="prov.id"
                                :value="prov.prov"
                              >
                                {{ prov.description }}
                              </option>
                            </select>
                            <div
                              v-if="errors.Prdir"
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
                                Debe seleccionar una provincia obligatoriamente
                              </div>
                            </div>
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.ubig_dire_id }}
                            </div>-->
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2">
                            <label
                              for="ubig_dire_id"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Distrito</label
                            >
                            <select
                              v-model="form.ubig_dire_id"
                              id="ubig_dire_id"
                              name="ubig_dire_id"
                              autocomplete="ubig_dire_id"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            >
                              <option disabled value="" selected>
                                Seleccione Distrito
                              </option>
                              <option
                                v-for="dist in distritos_dir"
                                :key="dist.id"
                                :value="dist.id"
                              >
                                {{ dist.description }}
                              </option>
                            </select>
                            <div
                              v-if="errors.Didir"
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
                                Debe seleccionar un distrito obligatoriamente
                              </div>
                            </div>
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.ubig_dire_id }}
                            </div>-->
                          </div>
                          <div class="tw-col-span-12 sm:tw-col-span-6">
                            <label
                              for="direccion"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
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
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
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
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.direccion }}
                            </div>-->
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tw-hidden sm:tw-block" aria-hidden="true">
                    <div class="tw-py-2"></div>
                  </div>
                </div>
              </div>
              <!-- Fin Seccion 2 -->
              <div class="tw-hidden sm:tw-block tw-bg-gray-100" aria-hidden="true">
                <div class="tw-py-5">
                  <div class="tw-border-t tw-border-red-900"></div>
                </div>
              </div>
              <!-- Seccion 3 -->
              <div
                class="tw-flex tw-justify-center tw-mt-10 sm:tw-mt-1 tw-bg-red-900 sm:tw-rounded-md"
              >
                <div class="tw-hidden sm:tw-block" aria-hidden="true">
                  <div class="tw-py-2"></div>
                </div>
                <div
                  class="tw-items-center md:tw-grid md:tw-grid-cols-3 md:tw-gap-2 tw-m-3"
                >
                  <div class="md:tw-col-span-1">
                    <div
                      class="tw-relative tw-bg-yellow-100 tw-py-6 tw-px-6 tw-rounded-3xl tw-w-64 tw-my-4 sm:tw-px-3 tw-shadow-xl"
                    >
                      <div class="tw-m-auto">
                        <h3 class="tw-text-xl tw-font-semibold tw-my-2 tw-text-gray-900">
                          Datos de Nacimiento
                        </h3>
                        <div class="tw-flex tw-space-x-2 tw-text-gray-900 tw-text-base">
                          <p class="tw-mt-1 tw-text-sm tw-text-justify">
                            Considere los datos reales y exactos de su
                            <b>Residencia al Nacer</b> y que figuran como su UBIGEO del
                            DNI.
                            <br />
                            <b>Departamento</b> son los primeros dos dígitos. <br />
                            <b>Provincia</b> son los siguientes dos dígitos. <br />
                            <b>Distrito</b> son los últimos dos dígitos.
                            <a
                              href="#"
                              class="tw-text-blue-600"
                              v-bind:class="openModal"
                              @click="openModal"
                            >
                              Donde está mi número de Ubigeo?
                            </a>
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tw-mt-5 md:tw-mt-0 md:tw-col-span-2">
                    <div
                      class="tw-shadow tw-overflow-hidden sm:tw-rounded-md tw-border-2 tw-border-red-900"
                    >
                      <div class="tw-px-4 tw-py-5 tw-bg-white sm:tw-p-6">
                        <div class="tw-grid tw-grid-cols-6 tw-gap-6">
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="Pnac"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >País Nacimiento</label
                            >
                            <select
                              v-model="Pnac"
                              id="Pnac"
                              name="Pnac"
                              autocomplete="Pnac"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              :disabled="datos_siac && datos_siac.ubig_naci_id"
                            >
                              <option
                                v-for="pais in paises"
                                :key="pais.id"
                                :value="pais.id"
                              >
                                {{ pais.description }}
                              </option>
                            </select>
                          </div>
                          <div v-if="Pnac != 1" class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="Enac"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Estado Nacimiento</label
                            >
                            <select
                              v-model="Enac"
                              id="Enac"
                              name="Enac"
                              autocomplete="Enac"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                            >
                              <option disabled value="" selected>
                                Seleccione Estado
                              </option>
                              <option
                                v-for="pais in paises"
                                :key="pais.id"
                                :value="pais.id"
                              >
                                {{ pais.description }}
                              </option>
                            </select>
                          </div>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="fnac"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Fecha de Nacimiento</label
                            >
                            <input
                              v-model="form.fnac"
                              type="date"
                              name="fnac"
                              id="fnac"
                              autocomplete="fnac"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              :disabled="datos_siac && datos_siac.fen"
                            />
                            <div
                              v-if="errors.Fnac"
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
                                Debe seleccionar una fecha de nacimiento válida
                              </div>
                            </div>
                            <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.fnac }}
                            </div>-->
                          </div>
                          <template v-if="!datos_siac">
                            <div
                              v-if="Pnac == 1"
                              class="tw-col-span-6 sm:tw-col-span-6 lg:tw-col-span-2"
                            >
                              <label
                                for="Dnac"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Departamento</label
                              >
                              <select
                                v-model="Dnac"
                                id="Dnac"
                                name="Dnac"
                                autocomplete="Dnac"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              >
                                <option disabled value="" selected>
                                  Seleccione Departamento
                                </option>
                                <option
                                  v-for="dpto in departamentos"
                                  :key="dpto.id"
                                  :value="dpto.dpto"
                                >
                                  {{ dpto.description }} ({{ dpto.dpto }})
                                </option>
                              </select>
                              <div
                                v-if="errors.Dnac"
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
                                  Debe seleccionar un departamento obligatoriamente
                                </div>
                              </div>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.ubig_naci_id }}
                            </div>-->
                            </div>
                            <div
                              v-if="Pnac == 1"
                              class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                            >
                              <label
                                for="Prnac"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Provincia</label
                              >
                              <select
                                v-model="Prnac"
                                id="Prnac"
                                name="Prnac"
                                autocomplete="Prnac"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              >
                                <option disabled value="" selected>
                                  Seleccione Provincia
                                </option>
                                <option
                                  v-for="prov in provincias_nac"
                                  :key="prov.id"
                                  :value="prov.prov"
                                >
                                  {{ prov.description }} ({{ prov.prov }})
                                </option>
                              </select>
                              <div
                                v-if="errors.Prnac"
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
                                  Debe seleccionar una provincia obligatoriamente
                                </div>
                              </div>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.ubig_naci_id }}
                            </div>-->
                            </div>
                            <div
                              v-if="Pnac == 1"
                              class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                            >
                              <label
                                for="ubig_naci_id"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Distrito</label
                              >
                              <select
                                v-model="form.ubig_naci_id"
                                id="ubig_naci_id"
                                name="ubig_naci_id"
                                autocomplete="ubig_naci_id"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              >
                                <option disabled value="" selected>
                                  Seleccione Distrito
                                </option>
                                <option
                                  v-for="dist in distritos_nac"
                                  :key="dist.id"
                                  :value="dist.id"
                                >
                                  {{ dist.description }} ({{ dist.dist }})
                                </option>
                              </select>
                              <div
                                v-if="errors.Dinac"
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
                                  Debe seleccionar un distrito obligatoriamente
                                </div>
                              </div>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.ubig_naci_id }}
                            </div>-->
                            </div>
                          </template>
                          <template v-else>
                            <div class="tw-col-span-6 sm:tw-col-span-3">
                              <label
                                for="ubig_naci_id"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Ubigeo De Nacimiento:</label
                              >
                              <select
                                v-model="form.ubig_naci_id"
                                id="ubig_naci_id"
                                name="ubig_naci_id"
                                autocomplete="ubig_naci_id"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                disabled
                              >
                                <option :value="datos_siac.ubig_naci_id">
                                  {{ datos_siac.lun }}
                                </option>
                              </select>
                            </div>
                            <div class="tw-col-span-6 sm:tw-col-span-3">
                              <label
                                for="lugar_naci"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Lugar:</label
                              >
                              ({{ datos_siac.lugar_nacimiento }})
                            </div>
                          </template>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tw-hidden sm:tw-block" aria-hidden="true">
                    <div class="tw-py-2"></div>
                  </div>
                </div>
              </div>
              <!-- Fin Seccion 3 -->
              <div class="tw-hidden sm:tw-block tw-bg-gray-100" aria-hidden="true">
                <div class="tw-py-5">
                  <div class="tw-border-t tw-border-red-900"></div>
                </div>
              </div>
              <!-- Seccion 4 -->
              <div
                class="tw-flex tw-justify-center tw-mt-10 sm:tw-mt-1 tw-bg-red-900 sm:tw-rounded-md"
              >
                <div class="tw-hidden sm:tw-block" aria-hidden="true">
                  <div class="tw-py-2"></div>
                </div>
                <div
                  class="tw-items-center md:tw-grid md:tw-grid-cols-3 md:tw-gap-2 tw-m-3"
                >
                  <div class="md:tw-col-span-1">
                    <div
                      class="tw-relative tw-bg-yellow-100 tw-py-6 tw-px-6 tw-rounded-3xl tw-w-64 tw-my-4 sm:tw-px-3 tw-shadow-xl"
                    >
                      <div class="tw-m-auto">
                        <h3 class="tw-text-xl tw-font-semibold tw-my-2 tw-text-gray-900">
                          Datos Académicos
                        </h3>
                        <div class="tw-flex tw-space-x-2 tw-text-gray-900 tw-text-base">
                          <p class="tw-mt-1 tw-text-sm tw-text-justify">
                            Considere los datos reales y exactos de su
                            <b>Vida Académica en Secundaria</b>.
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tw-mt-5 md:tw-mt-0 md:tw-col-span-2">
                    <div
                      class="tw-shadow tw-overflow-hidden sm:tw-rounded-md tw-border-2 tw-border-red-900"
                    >
                      <div class="tw-px-4 tw-py-5 tw-bg-white sm:tw-p-6">
                        <div class="tw-grid tw-grid-cols-6 tw-gap-6">
                          <template v-if="!datos_siac || !datos_siac.ccol">
                            <div class="tw-col-span-6 sm:tw-col-span-3">
                              <label class="tw-flex tw-items-center">
                                <input
                                  v-model="Cextranjero"
                                  type="checkbox"
                                  class="tw-form-checkbox"
                                />
                                <span
                                  class="tw-block tw-w-full tw-shadow-sm tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                  >Colegio Extranjero</span
                                >
                              </label>
                            </div>
                            <div
                              v-show="Cextranjero"
                              class="tw-col-span-6 sm:tw-col-span-3"
                            >
                              <label
                                for="colegio_ext"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Centro educativo extranjero</label
                              >
                              <ValidationProvider
                                name="Colegio extranjero"
                                :rules="{ required: true, max: 255 }"
                                v-slot="{ errors }"
                              >
                                <input
                                  v-model="form.colegio_ext"
                                  type="text"
                                  name="colegio_ext"
                                  id="colegio_ext"
                                  autocomplete="colegio_ext"
                                  class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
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
                            <div
                              v-show="!Cextranjero"
                              class="tw-col-span-6 sm:tw-col-span-3"
                            ></div>
                            <!-- Para ordenar el dep, ciudad y distrito al mismo nivel-->
                            <div
                              v-show="!Cextranjero"
                              class="tw-col-span-6 sm:tw-col-span-6 lg:tw-col-span-2"
                            >
                              <label
                                for="Dedu"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Departamento</label
                              >
                              <select
                                v-model="Dedu"
                                id="Dedu"
                                name="Dedu"
                                autocomplete="Dedu"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              >
                                <option disabled value="" selected>
                                  Seleccione Departamento
                                </option>
                                <option
                                  v-for="dpto in departamentos"
                                  :key="dpto.id"
                                  :value="dpto.dpto"
                                >
                                  {{ dpto.description }}
                                </option>
                              </select>
                              <div
                                v-if="errors.Dedu"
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
                                  Debe seleccionar un departamento obligatoriamente
                                </div>
                              </div>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.colegio_id }}
                            </div>-->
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
                              <select
                                v-model="Predu"
                                id="Predu"
                                name="Predu"
                                autocomplete="Predu"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              >
                                <option disabled value="" selected>
                                  Seleccione Provincia
                                </option>
                                <option
                                  v-for="prov in provincias_cole"
                                  :key="prov.id"
                                  :value="prov.prov"
                                >
                                  {{ prov.description }}
                                </option>
                              </select>
                              <div
                                v-if="errors.Predu"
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
                                  Debe seleccionar una provincia obligatoriamente
                                </div>
                              </div>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.colegio_id }}
                            </div>-->
                            </div>
                            <div
                              v-show="!Cextranjero"
                              class="tw-col-span-6 sm:tw-col-span-3 lg:tw-col-span-2"
                            >
                              <label
                                for="ubig_colegio"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Distrito</label
                              >
                              <select
                                v-model="form.ubig_colegio"
                                id="ubig_colegio"
                                name="ubig_colegio"
                                autocomplete="ubig_colegio"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              >
                                <option disabled value="" selected>
                                  Seleccione Distrito
                                </option>
                                <option
                                  v-for="dist in distritos_cole"
                                  :key="dist.id"
                                  :value="dist.id"
                                >
                                  {{ dist.description }}
                                </option>
                              </select>
                              <div
                                v-if="errors.Diedu"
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
                                  Debe seleccionar un distrito obligatoriamente
                                </div>
                              </div>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.colegio_id }}
                            </div>-->
                            </div>
                            <div
                              v-show="!Cextranjero"
                              class="tw-col-span-6 sm:tw-col-span-3"
                            >
                              <label
                                for="colegio_id"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Centro Educativo</label
                              >
                              <select
                                v-model="form.colegio_id"
                                id="colegio_id"
                                name="colegio_id"
                                autocomplete="colegio_id"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              >
                                <option disabled value="" selected>
                                  Seleccione centro educativo
                                </option>
                                <option
                                  v-for="colegio in colegios"
                                  :key="colegio.id"
                                  :value="colegio.codigo"
                                >
                                  {{ colegio.nombre }}
                                </option>
                              </select>
                              <div
                                v-if="errors.colegio"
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
                                  Debe seleccionar un colegio obligatoriamente
                                </div>
                              </div>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.colegio_id }}
                            </div>-->
                            </div>
                          </template>
                          <template v-else>
                            <div
                              v-show="!Cextranjero"
                              class="tw-col-span-6 sm:tw-col-span-3"
                            >
                              <label
                                for="colegio_id"
                                class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                                >Centro Educativo</label
                              >
                              <select
                                v-model="form.colegio_id"
                                id="colegio_id"
                                name="colegio_id"
                                autocomplete="colegio_id"
                                class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                                disabled
                              >
                                <option :value="datos_siac.ccol" selected>
                                  {{ datos_siac.colegio }}
                                </option>
                              </select>
                              <!--<div v-if="this.$page.props.errors" class="tw-text-red-700">
                              {{ this.$page.props.errors.colegio_id }}
                            </div>-->
                            </div>
                          </template>
                          <div class="tw-col-span-6 sm:tw-col-span-3">
                            <label
                              for="ano_egre"
                              class="tw-block tw-text-sm tw-font-medium tw-text-gray-700"
                              >Año de Egreso</label
                            >
                            <select
                              v-model="form.ano_egre"
                              id="ano_egre"
                              name="ano_egre"
                              autocomplete="ano_egre"
                              class="tw-block tw-w-full tw-border tw-shadow-sm tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                              :disabled="datos_siac && datos_siac.egre"
                            >
                              <option disabled value="">Seleccione Año</option>
                              <option
                                v-for="(year, i) in getYears"
                                :key="i"
                                :value="year"
                              >
                                {{ year }}
                              </option>
                            </select>
                            <div
                              v-if="errors.ano_egre"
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
                                Debe seleccionar un año de egreso obligatoriamente
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tw-hidden sm:tw-block" aria-hidden="true">
                        <div class="tw-py-2"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tw-hidden sm:tw-block" aria-hidden="true">
                <div class="tw-py-5">
                  <div class="tw-border-t tw-border-red-900"></div>
                </div>
              </div>
              <div
                class="tw-px-4 tw-py-3 tw-bg-gray-100 tw-text-right sm:tw-px-6 sm:tw-rounded-b-lg"
              >
                <button
                  class="tw-inline-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-shadow-sm tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-red-900 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
                  :class="{
                    'tw-opacity-25': form.processing || invalid || error,
                  }"
                  :disabled="form.processing || invalid || error"
                >
                  Guardar
                </button>
              </div>
            </form>
          </ValidationObserver>
        </div>
      </div>
    </body>
  </app-layout-banner>
</template>

<script>
import AppLayoutBanner from "@/Layouts/AppLayoutBanner";

export default {
  components: {
    AppLayoutBanner,
  },
  head() {
    return {
      title: "Completar Datos",
      meta: [
        {
          hid: "completardatos",
          name: "completardatos-sisadmision",
          content: "Completar datos del postulante",
        },
      ],
      htmlAttrs: {
        lang: "es",
      },
    };
  },
  data() {
    return {
      //app_url: this.$root.app_url,
      docTipo: null,
      departamentos: [],
      Ddir: "",
      Prdir: "",
      provincias_dir: [],
      distritos_dir: [],
      paises: [],
      Pnac: "1",
      Enac: "",
      Dnac: "",
      Prnac: "",
      provincias_nac: [],
      distritos_nac: [],
      Cextranjero: "",
      Dedu: "",
      Predu: "",
      provincias_cole: [],
      distritos_cole: [],
      colegios: [],
      error: false,

      errors: {
        sexo: false,
        Ddir: false,
        Prdir: false,
        Didir: false,
        Dnac: false,
        Prnac: false,
        Dinac: false,
        Dedu: false,
        Predu: false,
        Diedu: false,
      },

      form: this.$inertia.form({
        user_id: this.$page.props.user.id,
        telefono: "",
        telefono_emergencia: "",
        sexo: "",
        ubig_dire_id: "",
        direccion: "",
        fnac: "",
        ubig_naci_id: "",
        colegio_ext: "",
        colegio_id: "",
        ubig_colegio: "",
        ano_egre: "",
      }),
    };
  },
  props: ["user", "datos_siac"],
  mounted() {
    this.buscarDocuTipo();
    this.loadDepartamentosDir();
    this.loadPaises();
    if (this.$page.props.successMessage) {
      alert(this.$page.props.successMessage);
    }
    if (this.datos_siac != null) {
      this.completeDataFromSiac(this.datos_siac);
    }
  },
  watch: {
    Ddir() {
      this.loadProvinciasDir();
      this.errors.Ddir = false;
      this.error = this.validacion_();
    },
    Prdir() {
      this.loadDistritosDir();
      this.errors.Prdir = false;
      this.error = this.validacion_();
    },
    Dnac() {
      this.loadProvinciasNac();
      this.errors.Dnac = false;
      this.error = this.validacion_();
    },
    Prnac() {
      this.loadDistritosNac();
      this.errors.Prnac = false;
      this.error = this.validacion_();
    },
    Dedu() {
      this.loadProvinciasEdu();
      this.errors.Dedu = false;
      this.error = this.validacion_();
    },
    Predu() {
      this.loadDistritosEdu();
      this.errors.Predu = false;
      this.error = this.validacion_();
    },
    Cextranjero(newValue) {
      if (newValue) {
        this.form.ubig_colegio = "";
        this.form.colegio_id = "";
      } else {
        this.colegio_ext = "";
      }
    },
    "form.ubig_colegio"() {
      this.loadColegios();
      this.errors.Diedu = false;
      this.error = this.validacion_();
    },
    "form.sexo"() {
      this.errors.sexo = false;
      this.error = this.validacion_();
    },
    "form.ubig_dire_id"() {
      this.errors.Didir = false;
      this.error = this.validacion_();
    },
    "form.fnac"() {
      this.errors.Fnac = false;
      this.error = this.validacion_();
    },
    "form.ubig_naci_id"() {
      this.errors.Dinac = false;
      this.error = this.validacion_();
    },
    "form.colegio_id"() {
      this.errors.colegio = false;
      this.error = this.validacion_();
    },
    "form.ano_egre"() {
      this.errors.ano_egre = false;
      this.error = this.validacion_();
    },
  },
  methods: {
    completeDataFromSiac(siac_data) {
      this.form.telefono = siac_data.tel;
      this.form.sexo = siac_data.sex;
      this.form.fnac = siac_data.fen;
      this.form.ubig_naci_id = siac_data.ubig_naci_id;
      this.form.direccion = siac_data.dir;
      this.form.ano_egre = siac_data.egre;
      this.form.colegio_id = siac_data.ccol;
    },
    Guardar() {
      this.verificarSelects();
      //console.log(this.form);
      //this.$inertia.post(this.route("postulantes.create"), this.form);
    },
    verificarSelects() {
      if (this.form.sexo == "") this.errors.sexo = true;
      if (this.Ddir == "") this.errors.Ddir = true;
      if (this.Prdir == "") this.errors.Prdir = true;
      if (this.form.ubig_dire_id == "") this.errors.Didir = true;
      if (this.form.fnac == "") this.errors.Fnac = true;
      if (!this.Cextranjero) {
        if (this.Dedu == "") this.errors.Dedu = true;
        if (this.Predu == "") this.errors.Predu = true;
        if (this.form.ubig_colegio == "") this.errors.Diedu = true;
        if (this.form.colegio_id == "") this.errors.colegio = true;
      }
      if (this.Pnac == 1) {
        if (this.Dnac == "") this.errors.Dnac = true;
        if (this.Prnac == "") this.errors.Prnac = true;
        if (this.form.ubig_naci_id == "") this.errors.Dinac = true;
      } else {
        if (this.form.colegio_ext == "") this.errors.colegio_ext = true;
      }
      if (this.form.ano_egre == "") this.errors.ano_egre = true;
      this.error = this.validacion_();
    },
    validacion_() {
      for (var value in this.errors) {
        if (this.errors[value]) return true;
        return false;
      }
    },
    async buscarDocuTipo() {
      const response = await axios.get(`api/docu_tipos/${this.user.docu_tipo_id}`);
      this.docTipo = response.data;
    },
    async loadDepartamentosDir() {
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
    async loadPaises() {
      const response = await axios.get(`api/ubigeos/paises`);
      this.paises = response.data;
    },
    async loadProvinciasNac() {
      const response = await axios.get(`api/ubigeos/${this.Dnac}/provincias`);
      this.provincias_nac = response.data;
    },
    async loadDistritosNac() {
      const response = await axios.get(
        `api/ubigeos/${this.Dnac}/${this.Prnac}/distritos`
      );
      this.distritos_nac = response.data;
    },
    async loadProvinciasEdu() {
      const response = await axios.get(`api/ubigeos/${this.Dedu}/provincias`);
      this.provincias_cole = response.data;
    },
    async loadDistritosEdu() {
      const response = await axios.get(
        `api/ubigeos/${this.Dedu}/${this.Predu}/distritos`
      );
      this.distritos_cole = response.data;
    },
    async loadColegios() {
      const response = await axios.get(`api/colegios/in/${this.form.ubig_colegio}`);
      this.colegios = response.data;
    },
    openModal() {
      const Swal = require("sweetalert2");
      Swal.fire({
        title: "Ubicación UBIGEO de nacimiento",
        showCloseButton: true,
        html: `
        <div style="flex flex-wrap content-center">
          <span class="underline">Para DNI convencional:</span>
          <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/preinscripcion/dni_azul_ubigeo.png" class="h-40 w-auto mx-auto">
          <br>
          <span class="underline">Para DNI electrónico (antiguo):</span>
          <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/preinscripcion/dni_electronico_ubigeo1.png" class="h-40 w-auto mx-auto">
          <br>
          <span class="underline">Para DNI electrónico (2020 nueva versión):</span>
          <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/preinscripcion/dni_electronico_ubigeo2.png" class="h-40 w-auto mx-auto">
        </div>
        `,
      });
    },
  },
  computed: {
    getYears() {
      let currentYear = new Date().getFullYear();
      let initRange = currentYear - 50;
      var years = [];
      for (let i = currentYear; i >= initRange; i--) {
        years.push(i);
      }
      return years;
    },
  },
};
</script>
