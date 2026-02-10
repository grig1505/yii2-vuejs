import {cookiesService} from '../../services/cookies-service'
import { url } from 'vuelidate/lib/validators'

export default {
  name: "LanguageDropdown",
  data() {
    return {
      dropdownLanguage:false,
    }
  },
  computed:{
    isProduct(){
      return this.$route.name === 'productName___ru'
    },
    url(){
      if (!this.isProduct || !this.$store.state.catalog.currentProduct.categories) return ''
      const categories = this.$store.state.catalog.currentProduct.categories
      const parentCategory = categories[1] ?  categories[1].category : categories[0].category
      const path = `/catalog/${this.$urlRusLat(parentCategory.titleEn)}-${parentCategory.id}`
      return path
    },
  },
  watch:{
    '$i18n.locale'(val){
      console.log('DAOSJDPOSAJDAPOSJDPASJDPAJDSPJASPDJ')
    },
  },
  created() {
    if(process.browser){
      document.addEventListener('click',  (event) => {
        if(this.dropdownLanguage && !event.target.classList.contains('languageFlag')){
          this.dropdownLanguage=false
        }
        
      })
    }
  },
  methods:{
    changeLanguage(lang){
      cookiesService.setLanguage(lang)
      this.dropdownLanguage = false
    },
  },
}
