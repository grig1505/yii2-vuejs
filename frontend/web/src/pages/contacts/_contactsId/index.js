import HtmlContent from '~/components/html-content/html-content.vue'
import PageTitle from '~/components/page-title/page-title.vue'
import Breadcrumb from '~/components/breadcrumb/breadcrumb.vue'
export default {
  name: "contacts-page",
  components:{
    Breadcrumb,
    HtmlContent,
    PageTitle,
  },
  props:{
    pieces:{},  
  },
  data(){
    return {
      index: null,
      loader: true,
    }
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.contacts.name +', ЕТС '+ this.contacts.city,
      meta: [
        {
          hid: 'description',
          name: 'description',
          content: 'Адрес на карте: ЕТС '+ this.contacts.city +', '+ this.contacts.address,
        },
        ...i18nSeo.meta,
      ],
      link:[...i18nSeo.link],
    }
  },
  async fetch({store, params, redirect, app}) {
    await store.dispatch('contacts/getContactsById', params.contactsId).catch(()=>{
      if (process.server){
        redirect(301, app.localePath('contacts'))
      } else {
        router.push(app.localePath('contacts'))
      }
    })
  },
  computed:{
    contacts(){
      return this.$store.state.contacts.currentContacts
    },
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('contacts/getContactsById',this.$route.params.contactsId)
    },
  },
  methods:{
    hideLoader(){
      this.loader = false
    },
    mouseover: function(){
      event.target.style.color = '#000'
      
    },    
    mouseleave: function(){
      event.target.style.color = '#005da3'
    },

  },

}
