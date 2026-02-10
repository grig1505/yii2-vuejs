import RegistrationForm from '~/components/registration-form/registration-form.vue'
export default {
  name: "registration",
  data(){
    return {
      oldRout:'/',
    }
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.$t('REGISTRATION_FORM_TAB_REGISTRATION'),
      link: [...i18nSeo.link],
      meta: [...i18nSeo.meta],
    }
  },
  components:{
    RegistrationForm,
  },
  beforeRouteEnter(to, from, next){
    next((component)=>{
      if(from.fullPath.indexOf('account')===-1){
        component.oldRout = from.fullPath
      }
    })
  },
  methods:{
    back() {
      this.$router.replace(this.oldRout)
    },
  },
}
