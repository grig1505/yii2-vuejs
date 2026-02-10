import axios from 'axios'
import {cookiesService} from './cookies-service'
import {url} from '../../config-url'
var lang = 'ru'
if (process.browser){
  var body =  document.getElementsByTagName('body')[0].classList
}
const http = axios.create({
  baseURL: process.browser ? '/v1/' : url+ '/v1/',
  withCredentials: false,
  proxy:process.browser,
  pool:{maxSockets: 20},
  headers: {
    'Accept': 'application/json',
  },
})
http.interceptors.response.use(r => {
  if(body){
    body.remove('loading')
  }
  return r.data.data
},e => {
  if(body){
    body.remove('loading')
  }
  return new Promise((resolve, reject) => {
    if(e.response) {
      reject(e.response.data)
    } else {
      reject(e)
    }
  })
})
http.interceptors.request.use(r => {
  if(body){
    body.add('loading')
  }
  if(cookiesService.getCookie()){
    r.headers['Auth-Token'] = cookiesService.getCookie()

  }
  r.headers['Accept-Language'] = cookiesService.gelLanguage()
  return r
})

export default http
