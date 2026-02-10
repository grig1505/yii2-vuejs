// import Vue from 'vue'
// import Vuex from 'vuex'
// import news from './news'
// import catalog from './catalog'
// import publications from './publications'
// import content from './content'
// import account from './account'
// import registrationData from './registration-data'
//
function getCookie(cookieName, stringCookie) {
  let strCookie
  try {
    strCookie = new RegExp('' + cookieName + '[^;]+').exec(stringCookie)[0]
  } catch (e) {
  }
  return unescape(strCookie ? strCookie.toString().replace(/^[^=]+./, '') : '')
}
export const state = () => ({})
// Vue.use(Vuex)
//
// const store = () => new Vuex.Store({
//   state:{},
//   modules: {
//     news,
//     catalog,
//     publications,
//     content,
//     account,
//     registrationData,
//   },
// })
//
export const actions = {
  async nuxtServerInit({  }, { $axios, req, store }) {
    if(req.headers.cookie) {
      $axios.setHeader('Auth-Token',  getCookie('cookiesToken', req.headers.cookie))
    }
    await store.dispatch('content/getIndex')
  },
}
// export default store
