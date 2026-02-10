import cache from './cacheAxios'
import {cookiesService} from '../services/cookies-service'
import {cacheAdapterEnhancer} from "axios-extensions"

var lang = 'ru'
export default function({$axios, app}) {
  $axios.setHeader('Accept-Language', app.i18n.locale)
  if(cookiesService.getCookie()){
    $axios.setHeader('Auth-Token', cookiesService.getCookie())
  }
  $axios.defaults.adapter = cacheAdapterEnhancer($axios.defaults.adapter, {
    defaultCache: cache,
    enabledByDefault: process.server ? false : true,
    cacheFlag: 'useCache',
  })

  $axios.onResponse((response) => {
    return response.data
  })
  $axios.onError(e => {
    return new Promise((resolve, reject) => {
      if(e.response) {
        reject(e.response.data)
      } else {
        reject(e)
        console.log('Error in http',e)
      }
    })

  })
  // $axios.interceptors.request.use(r => {
  //   if(cookiesService.getCookie()){
  //     r.headers['Auth-Token'] = cookiesService.getCookie()
  //   }
  //   r.headers['Accept-Language'] = cookiesService.gelLanguage()
  //   return r
  // })
}
