import Cookies from 'js-cookie'
import Cookie from 'cookie'
import { EventBus } from '../services/eventBust'

export const cookiesService = {
  setCookie(token) {
    Cookies.set('cookiesToken', token, { expires: 365 })
    EventBus.$nuxt.$axios.setHeader('Auth-Token', token)
    EventBus.$nuxt.$emit('CHANGE-COOKIES')
  },
  deleteCookie() {
    Cookies.remove('cookiesToken')
    EventBus.$nuxt.$axios.setHeader('Auth-Token', '')
    EventBus.$nuxt.$emit('CHANGE-COOKIES')
  },
  created() {
    this.$cookie.set("i18n_redirected", this.gelLanguage(), "expiring time")
  },
  gelLanguage() { 
    if(process.browser){
        let lang = EventBus.$nuxt.$i18n.locale
        return lang
    }else{
      return 'ru'
    }
  },
  setLanguage(lang) {
    Cookies.set('i18n_redirected', lang)
  },
  getCookie() {
    let cookiesToken = ''
    if (process.browser) {
      cookiesToken = Cookies.get('cookiesToken')
    } else {
      try {
        cookiesToken = Cookies.get('cookiesToken')
      } catch (e) {
        console.log(e)
      }
    }
    if (cookiesToken) {
      return cookiesToken
    } else {
      return false
    }
  },
  setKey(key, value) {
    Cookies.set(key, value, { expires: 365 })
    if (process.browser) {
    EventBus.$nuxt.$emit('CHANGE-COOKIES')
    }
  },
  getkey(key) {
    if (process.browser) {
      let p = Cookies.get(key)
      console.log('Cookies.get(key) from getkey'+ p)
      return p 
    } else {
      const cookieStr = EventBus.$nuxt.$options.store.app.context.req.headers.cookie
      console.log('cookieStr from getkey'+ cookieStr)  
      const cookies = Cookie.parse(cookieStr || '') || {}
      if (typeof cookies[key] !== 'undefined') {
        return cookies[key]
      }
    }
    return null
  },
}
