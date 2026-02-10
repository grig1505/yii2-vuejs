import http from "../../../services/http"
import {cookiesService} from "../../../services/cookies-service"
import _ from "lodash" 
export default {
  name: "allmenu",
  data(){
    return {
      locale:'',
      isActive: false,
    }
  },
  methods: {
  	toggle: function(e){
      return this.isActive = (this.isActive != e.target) ? e.target : false
    },
    getLink(id) {
      return this.$store.state.content.menuLinks.find((item)=>item.id === id)
    },
    sortArrays(departaments) {
      return _.orderBy(departaments, 'title', 'asc')
    },
  },
  mounted() {
    this.locale = cookiesService.gelLanguage()
  },
  computed:{
    departaments() {
      return this.$store.state.content.index.categories
    },
    linkList(){
      var array=[]
      //debugger
      //if(this.getLink('about-us')){ array.push(this.getLink('about-us'))} 
      array.push({id: "about-us", title: this.$t('FTAU')}) //О НАС
      array.push({id: "history", title: this.$t('COMPANY_MENU_HISTORY')}) //История компании
      array.push({id: "collaboration", title: this.$t('FOOTER_LINK_PARTNERS2')}) //Сотрудничество
      array.push({id: "career", title: this.$t('FTCAREER')})
      array.push({id: "partners", title: this.$t('COMPANY_MENU_PARTNERS')})
      array.push({id: "publications", title: this.$t('COMPANY_MENU_PUBLICATIONS')})
      array.push({id: "exhibition-calendar", title: this.$t('FTCALVST')})
      array.push({id: "technical-center", title: this.$t('FTEXCNTR')})
      array.push({id: "tenders", title: this.$t('HOME_TENDER_TITLE_2')})
      array.push({id: "expert-system", title: this.$t('FTEXSIS')})
      array.push({id: "sustainability", title: this.$t('FTSUS')})
      array.push({id: "responsible-care", title: this.$t('FTRES')})
      //if(this.getLink('career')){ array.push(this.getLink('career'))} //Карьера и вакансии
      //array.push({id: "partners", title: this.$t('COMPANY_MENU_PARTNERS')}) //партнеры
      //array.push({id: "publications", title: this.$t('COMPANY_MENU_PUBLICATIONS')}) //публикации
      //if(this.getLink('exhibition-calendar')){ array.push(this.getLink('exhibition-calendar'))} //календарь выстовок
      //if(this.getLink('technical-center')){ array.push(this.getLink('technical-center'))} //научно-технический центр
      //if(this.getLink('tenders')){ array.push(this.getLink('tenders'))} //тендеры на закупки
      //if(this.getLink('expert-system')){ array.push(this.getLink('expert-system'))} //Эспертная система
      //if(this.getLink('sustainability')){ array.push(this.getLink('sustainability'))} //Устойчивое развитие
      //if(this.getLink('responsible-care')){ array.push(this.getLink('responsible-care'))} //Ответственная забота        
      return array
    },
  },

}
 