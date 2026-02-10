// import {dictionary} from './dictionary'

export default {
  name: "company-menu",
  props: { isFooterLinks: { type: Boolean, default: false }},
  methods:{
    openModal(type,data,scrollable){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,data:data,scrollable:scrollable})
    },
    toogleMenu(event){
      event.currentTarget.classList.toggle('open')
      this.$refs.mobileMenu.classList.toggle('open')
    },
    getLink(id) {
      return this.$store.state.content.menuLinks.find((item)=>item.id === id)
    },
  },
  computed:{
    linkList(){
      var array=[]
      if(this.getLink('about-us')){ array.push(this.getLink('about-us'))}
      array.push( {id: "history", title: this.$t('COMPANY_MENU_HISTORY')})
      if(this.getLink('collaboration')){ array.push(this.getLink('collaboration'))}
      if(this.getLink('career')){ array.push(this.getLink('career'))}
      array.push({id: "partners", title: this.$t('COMPANY_MENU_PARTNERS')})
      array.push({id: "publications", title: this.$t('COMPANY_MENU_PUBLICATIONS')})
      if(this.getLink('exhibition-calendar')){ array.push(this.getLink('exhibition-calendar'))}
      if(this.getLink('technical-center')){ array.push(this.getLink('technical-center'))}
      if(this.getLink('tenders')){ array.push(this.getLink('tenders'))}
      if(this.getLink('expert-system')){ array.push(this.getLink('expert-system'))}
      if(this.getLink('sustainability')){ array.push(this.getLink('sustainability'))}
      if(this.getLink('responsible-care')){ array.push(this.getLink('responsible-care'))}      
      return array
    },
    currentLink(){
      return this.linkList.filter((link)=>{
        return this.$route.path.indexOf(link.id)!== -1
      })
    },
  },

  async fetch(){
    await this.$store.dispatch('content/getMenuLinks')
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('content/getMenuLinks')
    },
  },
}
