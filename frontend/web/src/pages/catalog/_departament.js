import CatalogMenu from '~/components/catalog-menu/catalog-menu.vue'

export default {
  name: "index",
  components:{
    CatalogMenu,
  },
  head(){
    return this.$nuxtI18nSeo()
  },
  computed: {
    isVisibleCatalogMenu() {
      return this.$route.name !== ('catalog-departament-spheres-category___' + this.$i18n.locale)
    },
  },
  async created(){
    if (typeof this.$route.params.category !== 'undefined' && this.$route.params.category) {
      if (!this.$route.path.includes('sphere')){
        await this.$store.dispatch('catalog/getCategoryById', { id: this.$route.params.category, type: 'categories' })
        this.$router.replace(this.localePath({
          name: 'catalog-categoryName', params: {
            categoryName: this.$urlRusLat(this.$store.state.catalog.currentCategory.url) + '-' + this.$route.params.category}}))
      }
    } else if (typeof this.$route.params.departament !== 'undefined' && this.$route.params.departament) {
      await this.$store.dispatch('catalog/getDepartamentById', this.$route.params.departament)
    }
  },
}