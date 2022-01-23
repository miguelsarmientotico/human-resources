<template>
  <app-layout>
    <div class="tw-py-12">
      <div class="tw-max-w-7xl tw-mx-auto sm:tw-px-6 lg:tw-px-8">
        <div class="tw-bg-white tw-overflow-hidden tw-shadow-xl sm:tw-rounded-lg">
          <!-- This is an example component -->
                <div class="tw-grid tw-grid-cols-3 tw-min-w-full tw-border tw-rounded" style="min-height: 80vh;">
                        <div class="tw-col-span-1 tw-bg-white tw-border-r tw-border-gray-300">
                            <div class="tw-my-3 tw-mx-3 ">
                                <div class="tw-relative tw-text-gray-600 focus-within:tw-text-gray-400">
                                    <span class="tw-absolute tw-inset-y-0 tw-left-0 tw-flex tw-items-center tw-pl-2">
                                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" class="tw-w-6 tw-h-6 tw-text-gray-500"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    </span>
                                    <input aria-placeholder="Busca tus amigos o contacta nuevos" placeholder="Busca tus amigos"
                                    class="tw-py-2 tw-pl-10 tw-block tw-w-full tw-rounded tw-bg-gray-100 tw-outline-none focus:tw-text-gray-700" type="search" name="search" required autocomplete="search" />
                                </div>
                            </div>

                            <ul class="tw-overflow-auto" style="height: 500px;">
                                <h2 class="tw-ml-2 tw-mb-2 tw-text-gray-600 tw-text-lg tw-my-2">Observaciones</h2>
                                <li>
                                    <a class="hover:tw-bg-gray-100 tw-border-b tw-border-gray-300 tw-px-3 tw-py-2 tw-cursor-pointer tw-flex tw-items-center tw-text-sm focus:tw-outline-none focus:tw-border-gray-300 tw-transition tw-duration-150 tw-ease-in-out">
                                        <img class="tw-h-10 tw-w-10 tw-rounded-full tw-object-cover"
                                        src="https://images.pexels.com/photos/837358/pexels-photo-837358.jpeg?auto=compress&cs=tinysrgb&h=750&w=1260"
                                        alt="username" />
                                        <div class="tw-w-full tw-pb-2">
                                            <div class="tw-flex tw-justify-between">
                                                <span class="tw-block tw-ml-2 tw-font-semibold tw-text-base tw-text-gray-600 ">Operador 1</span>
                                                <span class="tw-block tw-ml-2 tw-text-sm tw-text-gray-600">10/11/2020 - 05:00 pm</span>
                                            </div>
                                            <span class="tw-block tw-ml-2 tw-text-sm tw-text-gray-600">Corregir Declaración Jurado</span>
                                        </div>
                                    </a>
                                    <a class="tw-bg-gray-100 tw-border-b tw-border-gray-300 tw-px-3 tw-py-2 tw-cursor-pointer tw-flex tw-items-center tw-text-sm focus:tw-outline-none focus:tw-border-gray-300 tw-transition tw-duration-150 tw-ease-in-out">
                                        <img class="tw-h-10 tw-w-10 tw-rounded-full tw-object-cover"
                                        src="https://images.pexels.com/photos/3777931/pexels-photo-3777931.jpeg?auto=compress&cs=tinysrgb&h=750&w=1260"
                                        alt="username" />
                                        <div class="tw-w-full tw-pb-2">
                                            <div class="tw-flex tw-justify-between">
                                                <span class="tw-block tw-ml-2 tw-font-semibold tw-text-base tw-text-gray-600 ">Operador 2</span>
                                                <span class="tw-block tw-ml-2 tw-text-sm tw-text-gray-600">09/09/2020 - 10:00 am</span>
                                            </div>
                                            <span class="tw-block tw-ml-2 tw-text-sm tw-text-gray-600">Corregir Requisitos Técnicos</span>
                                        </div>
                                    </a>
                                    <a class="hover:tw-bg-gray-100 tw-border-b tw-border-gray-300 tw-px-3 tw-py-2 tw-cursor-pointer tw-flex tw-items-center tw-text-sm focus:tw-outline-none focus:tw-border-gray-300 tw-transition tw-duration-150 tw-ease-in-out">
                                        <img class="tw-h-10 tw-w-10 tw-rounded-full tw-object-cover"
                                        src="https://images.pexels.com/photos/6238133/pexels-photo-6238133.jpeg?auto=compress&cs=tinysrgb&h=750&w=1260"
                                        alt="username" />
                                        <div class="tw-w-full tw-pb-2">
                                            <div class="tw-flex tw-justify-between">
                                                <span class="tw-block tw-ml-2 tw-font-semibold tw-text-base tw-text-gray-600 ">Operador 3</span>
                                                <span class="tw-block tw-ml-2 tw-text-sm tw-text-gray-600">01/05/2020 - 02:00 pm</span>
                                            </div>
                                            <span class="tw-block tw-ml-2 tw-text-sm tw-text-gray-600">Corregir datos académicos</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tw-col-span-2 tw-bg-white">
                            <div class="tw-w-full">
                                <div class="tw-flex tw-items-center tw-border-b tw-border-gray-300 tw-pl-3 tw-py-3">
                                    <img class="tw-h-10 tw-w-10 tw-rounded-full tw-object-cover"
                                    src="https://images.pexels.com/photos/3777931/pexels-photo-3777931.jpeg?auto=compress&cs=tinysrgb&h=750&w=1260"
                                    alt="username" />
                                    <span class="tw-block tw-ml-2 tw-font-bold tw-text-base tw-text-gray-600">operador 2</span>
                                    <span class="connected tw-text-green-500 tw-ml-2" >
                                        <svg width="6" height="6">
                                            <circle cx="3" cy="3" r="3" fill="currentColor"></circle>
                                        </svg>
                                    </span>
                                </div>
                                <div id="chat" class="tw-w-full tw-overflow-y-auto tw-p-10 tw-relative" style="height: 700px;" ref="toolbarChat">
                                    <ul>
                                        <li class="tw-clearfix2">
                                            <div class="tw-w-full tw-flex tw-justify-start">
                                                <div class="tw-bg-gray-100 tw-rounded tw-px-5 tw-py-2 tw-my-2 tw-text-gray-700 tw-relative" style="max-width: 300px;">
                                                    <span class="tw-block">Buenas tardes, usted tiene un error en su declaración de requisitos técnicos</span>
                                                    <span class="tw-block tw-text-xs tw-text-right">10/10/2020 - 10:30pm</span>
                                                </div>
                                            </div>
                                            <div class="tw-w-full tw-flex tw-justify-end" >
                                                <div class="tw-bg-gray-100 tw-rounded tw-px-5 tw-py-2 tw-my-2 tw-text-gray-700 tw-relative" style="max-width: 300px;">
                                                    <span class="tw-block">Buenas tardes, cual es el inconveniente</span>
                                                    <span class="tw-block tw-text-xs tw-text-left">10/10/2020 - 10:33pm</span>
                                                </div>
                                            </div>
                                            <div class="tw-w-full tw-flex tw-justify-end" >
                                                <div class="tw-bg-gray-100 tw-rounded tw-px-5 tw-py-2 tw-my-2 tw-text-gray-700 tw-relative" style="max-width: 300px;">
                                                    <span class="tw-block">para corregirlo</span>
                                                    <span class="tw-block tw-text-xs tw-text-left">10/10/2020 - 10:35pm</span>
                                                </div>
                                            </div>
                                            <div class="tw-w-full tw-flex tw-justify-start">
                                                <div class="tw-bg-gray-100 tw-rounded tw-px-5 tw-py-2 tw-my-2 tw-text-gray-700 tw-relative" style="max-width: 300px;">
                                                    <span class="tw-block">Usted no ha firmado su declaración</span>
                                                    <span class="tw-block tw-text-xs tw-text-right">10:42pm</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="tw-w-full tw-py-3 tw-px-3 tw-flex tw-items-center tw-justify-between tw-border-t tw-border-gray-300">
                                    <button class="tw-outline-none focus:tw-outline-none">
                                        <svg class="tw-text-gray-400 tw-h-6 tw-w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                    <button class="tw-outline-none focus:tw-outline-none tw-ml-1">
                                        <svg class="tw-text-gray-400 tw-h-6 tw-w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                        </svg>
                                    </button>

                                    <input aria-placeholder="Escribe un mensaje aquí" placeholder="Escribe un mensaje aquí"
                                        class="tw-py-2 tw-mx-3 tw-pl-5 tw-block tw-w-full tw-rounded-full tw-bg-gray-100 tw-outline-none focus:tw-text-gray-700" type="text" name="message" required/>

                                    <button class="tw-outline-none focus:tw-outline-none" type="submit">
                                        <svg class="tw-text-gray-400 tw-h-7 tw-w-7 tw-origin-center tw-transform tw-rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
        </div>
      </div>

  </app-layout>
</template>

<script>
import AppLayout from "@/Layouts/AppLayout";


export default {
  components: {
    AppLayout,

  },
};
</script>
