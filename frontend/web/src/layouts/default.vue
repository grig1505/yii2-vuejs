<template>
  <div class="wrapper">
    <modal/>
    <v-header/>
    <div v-if="isVisibleCatalogMenu" class="catalog-departament-page index-content">
      <catalog-menu/>
      <nuxt/>
    </div>
    <nuxt v-else class="index-content"/>
    <v-footer/>
    <meta-data/>
    <conf-modal/>
  </div>
</template>

<style lang="scss">
  body {
    width: 100vw;
    overflow-x: hidden;
  }
  .wrapper{
    .index-content{
      padding-top: 75px;
      min-height: calc(100vh - 80px);
      box-sizing: border-box;
      @media screen and (max-width:1250px) {
        padding-top: 60px;
        min-height: calc(100vh - 144px );
      }
    }
  }
  .catalog-departament-page{
    display: flex;
    width: 100%;
  }
</style>

<script>
import VHeader from '~/components/header/header.vue'
import confModal from '~/components/conf-modal/conf-modal.vue'
import VFooter from '~/components/footer/footer.vue'
import Modal from '~/components/modals/modal.vue'
import MetaData from '~/components/meta/index.vue'
import CatalogMenu from '~/components/catalog-menu/catalog-menu.vue'
import {cookiesService} from "../services/cookies-service"
import {EventBus} from '../services/eventBust'


export default {
  components: {
    Modal,
    VHeader,
    VFooter,
    CatalogMenu,
    MetaData,
    confModal,
  },
  created() {

    if(this.$route.path.split('/')[1]){
      if(this.$route.path.split('/')[1]=='en' || this.$route.path.split('/')[1]=='cn' || this.$route.path.split('/')[1]=='tr'){
        cookiesService.setLanguage(this.$route.path.split('/')[1])
      }else{
        cookiesService.setLanguage('ru')
      }
    }else{
      cookiesService.setLanguage('ru')
    }
    EventBus.$on('ERROR',(errorMessage)=>{
      if (typeof errorMessage !== 'undefined' && typeof errorMessage.errorCode !== 'undefined') {
        this.$nuxt.error({statusCode:errorMessage.errorCode,message:''})
      } else {
        this.$nuxt.error({statusCode:404,message:''})
      }
    })
    setTimeout(() => EventBus.$off('ERROR'), 5000)
  },
  watch: {
    $route(to, from) {
      if (from && from.name && from.name.includes('catalog___') && to && to.name && to.name.includes('catalog-categoryName___')) {
        this.$nextTick(window.scrollTo.bind(null, 0, 0))
      }
    },
  },
  computed: {
    isVisibleCatalogMenu() {
      const avalableRoutes = [
        `catalog-categoryName___${this.$i18n.locale}`,
        `productName___${this.$i18n.locale}`,
      ]
      return avalableRoutes.includes(this.$route.name)
    },
  },
  mounted() {
    window.dataLayer = window.dataLayer || []
    function gtag(){dataLayer.push(arguments)}
    gtag('js', new Date())
    gtag('config', 'UA-114300-7')
    
    const basketFromStorage = localStorage.getItem('basket')
    //console.log(basketFromStorage)
    if (basketFromStorage) {
      this.$store.commit('basket/setBasket', JSON.parse(basketFromStorage))
    }
    
  },
}
</script>
