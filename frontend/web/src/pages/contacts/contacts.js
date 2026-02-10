import PageTitle from '~/components/page-title/page-title.vue'
import modal from '~/components/modals/modal.vue'
import http from "../../services/http"


export default {
  name: "contacts-index",
  components:{
    PageTitle,
    modal,
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.$t('FOOTER_LINK_CONTACS'),
      meta: [
        {
          hid: 'description', 
          name: 'description', 
          content: 'Адреса офисов и логистических центров ГК ЕТС, крупнейшего дистрибьютора и поставщика химического сырья в России и СНГ. ',
        },
        ...i18nSeo.meta,
      ],
      link: [...i18nSeo.link],
    }
  },
  asyncData({ store, app }) {
    store.dispatch('meta/setMeta', {
      title: app.i18n.t('META_CONTACTS_TITLE'),
      description: app.i18n.t('META_CONTACTS_DESCRIPTION'),
    })
  },
  data() {
    return {
      modalFlag:false,
      mapData:{},
      images:[],
      index:null,
    }
  },
  methods: {
    openMap(data){
      this.$nuxt.$emit('OPEN-MODAL',{type:'map',data})
    },
    openDrivingDirections(image){
      this.images.push(image)
      this.index = 0
    },
    closeDrivingDirections(){
      this.images=[]
      this.index = null
    },
    mouseover: function(){
      event.target.style.color = '#000'
      //console.log(event.attributes)
      
    },    
    mouseleave: function(){
      event.target.style.color = '#005da3'
    },
    telephone() {
      if (this.$metrika) this.$metrika.reachGoal('telephone')
      return true
    },
  },
  async fetch({store}) {
    await store.dispatch('contacts/getContacts')
  },
  computed: {
    contacts(){//$nuxt.$store.state.contacts.contacts
      return this.$store.state.contacts.contacts
    },
    
  },
  created() {
    //console.log(this.$attrs) // {"boo": "Html", "coo": "CSS", "doo": "Vue", "title": "Мастер интерфейса"}
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('content/getContacts')
    },
  },
}
