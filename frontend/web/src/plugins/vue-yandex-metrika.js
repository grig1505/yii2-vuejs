import Vue from 'vue'
//import VueRouter from 'vue-router'
import VueYandexMetrika from 'vue-yandex-metrika'                               

//const router = new VueRouter({footer}) // your routes
 
Vue.use(VueYandexMetrika, {
    id: 46484517,
    env: "production",  //"development",  //production  process.env.NODE_ENV
    //router: router,
    debug: false,
})