import Cookies from 'js-cookie'
import Cookie from 'cookie'
import {EventBus} from './eventBust'


export const cookiesService={
  setCookie(token)  {
    Cookies.set('cookiesToken', token, {expires: 365})
    EventBus.$nuxt.$axios.setHeader('Auth-Token', token)
    EventBus.$nuxt.$emit('CHANGE-COOKIES')
  },
  deleteCookie() {
    Cookies.remove('cookiesToken')
    EventBus.$nuxt.$axios.setHeader('Auth-Token', '')
    EventBus.$nuxt.$emit('CHANGE-COOKIES')
  },
  gelLanguage(){
  /*
   * var i18n_redirected ='ru'
   *  if(process.browser){
    *   i18n_redirected = Cookies.get('i18n_redirected')
    * }else{
    *   const cookieStr = EventBus.$nuxt.$options.store.app.context.req.headers.cookie
     *  const cookies = Cookie.parse(cookieStr || '') || {}
     *  if(!cookies['i18n_redirected']){
      *   const lang = EventBus.$nuxt.$options.store.app.context.req.originalUrl.split('/')[1]
       *  if( lang=='cn' || lang=='en'){
       *    i18n_redirected = lang
       *  } else {
        *   i18n_redirected ='ru'
       *  }
      * }else {
      *   i18n_redirected = cookies['i18n_redirected']
      * }
    * }
    * return i18n_redirected
   */
    return EventBus.$nuxt.$i18n.locale
  },
  setLanguage(lang){
    Cookies.set('i18n_redirected',lang)
  },
  getCookie(){
    var cookiesToken =''
    if(process.browser){
      cookiesToken = Cookies.get('cookiesToken')
    }else {
      try {
        cookiesToken = Cookies.get('cookiesToken')
      } catch (e) {
        console.log(e)
      }
    }
    if(cookiesToken){
      return  cookiesToken
    } else{
      return false
    }
  },
  setKey(key, value)  {
    Cookies.set(key, value, {expires: 365})
    EventBus.$nuxt.$emit('CHANGE-COOKIES')
  },
  getkey(key){
    if(process.browser){
      return Cookies.get(key)
    }else{
      const cookieStr = EventBus.$nuxt.$options.store.app.context.req.headers.cookie
      const cookies = Cookie.parse(cookieStr || '') || {}
      if (typeof cookies[key] !== 'undefined') {
        return cookies[key]
      }
    }
    return null
  },
}
