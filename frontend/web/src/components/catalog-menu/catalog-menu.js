import CategoriesList from '~/components/catalog-menu/categories-list/categories-list.vue'
import {EventBus} from '../../services/eventBust'
export default {
  name: "catalog-menu",
  components: {
    CategoriesList,
  },
  data() {
    return {
      searchQuery: '',
      openMenuFlag: false,
      openMenuMobileFlag: false,
    }
    
  },
  methods: {
    search(query) {
      if (query && typeof this.$route.params.departament !== 'undefined' && typeof this.localePath !== 'undefined') {
        var path = this.localePath({
          name: 'catalog-departament-search',
          params: {departament: this.$route.params.departament},
        })
        this.$router.push({path: path, query: {query: encodeURI(query)}})
        this.openMenuFlag = false
        this.openMenuMobileFlag = false
      }
    },
    userchange(){
      console.log('userchange2 '+this.openMenuMobileFlag)
      return this.openMenuMobileFlag = !this.openMenuMobileFlag
    },
    async setDepartamentAndCategory() {
      const departamentIdCookie = parseInt(this.$store.state.catalog.currentDepartament.id)
      // const departamentIdCookie = parseInt(cookiesService.getkey('currentDepartament'))
      // const categoryIdCookie = parseInt(cookiesService.getkey('currentCategory'))
      const categoryIdCookie = parseInt(this.$store.state.catalog.currentCategory.id)
      const departamentStore = this.currentDepartament
      // console.log('depart store', departamentStore)
      if (typeof departamentStore === 'object' && typeof departamentStore.id !== 'undefined' && parseInt(departamentStore.id) > 0) {
        await this.$store.dispatch('catalog/getDepartamentById', departamentStore.id)
      } else if (departamentIdCookie > 0) {
        await this.$store.dispatch('catalog/getDepartamentById', departamentIdCookie)
      }
      await this.$store.dispatch('catalog/getDepartaments')
    },
  },
  computed: {
    departaments() {
      return this.$store.state.catalog.departaments
    },
    currentDepartament() {
      return this.$store.state.catalog.currentDepartament
    },
  },
  async fetch() {
    await this.setDepartamentAndCategory()

  },
  watch: {
    '$route.path'() {
      this.setDepartamentAndCategory()
    },
    '$route.params.productName'() {
      if (this.$route.params.productName) {
        this.openMenuFlag = false
        this.openMenuMobileFlag = false
        this.setDepartamentAndCategory()
      }
    },
    '$route.params.categoryName'() {
      if (this.$route.params.categoryName) {
        this.openMenuFlag = false
        //  this.openMenuMobileFlag = false
        this.$store.commit('catalog/setCurrentProduct', null)
        this.setDepartamentAndCategory()
      }
    },
  },
  created(){
    EventBus.$on("userchange", (name)=>{
      console.log('До '+this.openMenuMobileFlag)  
      this.openMenuMobileFlag = name
      console.log('Прилетело2: ' + name)
      return name
    })
  },

}
