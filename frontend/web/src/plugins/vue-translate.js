// /* Плагин для мультиязычности
// * Для пополения слов следует эмитить глобально событие this.$nuxt.$emit('SET-DICTIONARY',dictionary),
// * где dictionary объект с ключами и переводом, обработка происходит в layouts/default */
// import Vue from 'vue'
// import VueI18n from 'vue-i18n'
// import {rusWord} from "./i18n/ru"
// import {engWord} from "./i18n/en"
// import {zhWord} from "./i18n/cn"
//
// Vue.use(VueI18n)
// // Определение языка браузера
// var currentLanguage
// if (process.browser) {
//   if (localStorage.currentLanguage) {
//     currentLanguage = localStorage.currentLanguage
//   } else {
//
//     var lang = window.navigator.language || navigator.userLanguage
//     if (lang.indexOf('ru') !== -1) lang = 'ru'
//     if (lang.indexOf('en') !== -1) lang = 'en'
//     if (lang.indexOf('zh') !== -1) lang = 'cn'
//     currentLanguage = lang
//   }
// }
//
// export const i18n = new VueI18n({
//   //Параметр установки текущего языка
//   locale: currentLanguage ? currentLanguage : 'ru',
//   fallbackLocale: 'ru',
//   //Объект  язык-ключ-слово
//   //Использование в шаблоне  {{ $t('HEADER_LINK_COMPANY') }}
//   messages: {
//     en: engWord,
//     ru: rusWord,
//     cn: zhWord,
//   },
// })
