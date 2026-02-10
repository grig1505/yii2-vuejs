import modal from '~/components/modals/modal.vue'
import {cookiesService} from "../../services/cookies-service"
import CompanyMenu from '~/components/company-menu/company-menu.vue'
import _ from "lodash"
// import {dictionary} from './dictionary'
export default {
  name: "VFooter",
  components:{
    modal,
    CompanyMenu,
  },
  data(){
    return{
      modalFlag:false,
      lang:'ru',
      phone: '+7 (812) 389 55 55',
    }
  },
  methods:{
    openModal(type,data){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,data:data})
    },
    getYear() {
      return new Date().getFullYear()
    },
    sortCat(categories) {
      return _.orderBy(categories, 'title', 'asc')
    },
    telephone() {
      if (this.$metrika) this.$metrika.reachGoal('telephone')
      return true
    },
  },
  computed:{
    registrationPage(){
      if( this.$route.name == 'registration'){
        return true
      }
      return false
    },
    mainPage(){
      if( this.$route.name == 'index___ru'){
        return true
      }
      return false
    },
    categories() {
      return this.$store.getters['content/getCategories']
    },
    menuft_1(){
      var array=[]
      array.push( {id: "about-us", name: 'company-page', title: this.$t('FTAU')})
      array.push( {id: "history", name: 'company-page', title: this.$t('COMPANY_MENU_HISTORY')})

      array.push( {id: "sustainability", name: 'company-page', title: this.$t('FTSUS')})
      array.push( {id: "responsible-care", name: 'company-page', title: this.$t('FTRES')})
    
      array.push( {id: "contacts", name: 'contacts', title: this.$t('FOOTER_LINK_CONTACS')})
      return array
    },
    menuft_2(){
      var array=[]
      array.push( {id: "technical-center", title: this.$t('FTEXCNTR')})
      array.push( {id: "expert-system", title: this.$t('FTEXSIS')})
      array.push( {id: "tenders", title: this.$t('HOME_TENDER_TITLE_2')})
      array.push( {id: "collaboration", title: this.$t('FOOTER_LINK_PARTNERS2')})
      array.push( {id: "partners", title: this.$t('COMPANY_MENU_PARTNERS')})
      return array
    }, 
    menuft_3(){
      var array=[]
      array.push( {id: "news", name: 'news', title: this.$t('FOOTER_LINK_NS')})
      array.push( {id: "exhibition-calendar", name:'company-page', title: this.$t('FTCALVST')})
      array.push( {id: "publications", name:'company-page', title: this.$t('COMPANY_MENU_PUBLICATIONS')})
      return array
    }, 
    menuft_4(){
      var array=[]
      array.push( {id: "career", title: this.$t('FTOURCEN')})
      array.push( {id: "career", title: this.$t('FTCAREER')})
      return array
    }, 
  },
  created() {
    this.lang = cookiesService.gelLanguage()

  },
  watch: {
    '$route'(to, from) {
      // обрабатываем изменение параметров маршрута...
      this.lang = cookiesService.gelLanguage()
    },
  },
}

