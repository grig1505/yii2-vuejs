import PageTitle from '~/components/page-title/page-title.vue'
import modal from '~/components/modals/modal.vue'
import {cookiesService} from '../../services/cookies-service'
import http from "../../services/http"
import managerName from '@/services/managerName'

// import {dictionary} from './dictionary'


export default {
  name: "account",
  head() {
    return {
      title: this.$t('ACCOUNT_PAGE_TITLE'),
    }
  },
  components:{
    PageTitle,
    modal,
  },
  data(){
    return {
      modalFlag:false,
      modalType:'',
      modalData:{},
      activeTab : 'managers',
      disabledFlag:true,
    }
  },
  methods:{
    translit(text){
      return managerName(text)
    },
    selectTab(tab){
      this.activeTab = tab
    },
    logOut(){
      cookiesService.deleteCookie()
      this.$router.replace('/')
    },

    openModal(type,data){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,data:data})
    },
    edit(){
      if(this.disabledFlag){
        this.disabledFlag = false

      }else{
        var formData = new FormData
        formData.append('company',this.personal.company)
        formData.append('city',this.personal.city)
        this.$axios.$post('/user',formData)
        this.disabledFlag = true
      }
    },
  },
  computed:{
    managers(){
      return this.$store.state.account.managers
    },
    personal(){
      return this.$store.state.account.personal
    },
  },
  created(){
    this.$store.dispatch('account/getUserData')
  },
}
