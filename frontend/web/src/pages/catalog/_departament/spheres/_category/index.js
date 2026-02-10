import { mapState } from 'vuex'
export default {
  head() {
    return {
      title: 'Продукты для '+this.currentCategory.title,
      meta: [
        { 
          hid: 'description', 
          name: 'description', 
          content: 'Полный перечень продуктов для применения в: '+`${this.currentCategory.title}. ${this.$t('SPHERE_CATEGORY_META_DESCRIPTION')}` },
      ],
    }
  },
  scrollToTop: true,

  async fetch({ store, params }) {
    // await store.dispatch('catalog/getDepartamentById', params.departament)
    await store.dispatch('catalog/getCategoryById', { id: params.category, type: 'spheres' })
  },
  watch: {
    '$route.params.category'() {
      if (this.$route.params.category) this.$store.dispatch('catalog/getCategoryById', { id: this.$route.params.category, type: 'spheres' })
      // обрабатываем изменение параметров маршрута...
    },
  },
  computed: {
    ...mapState('catalog', ['currentCategory', 'productsList']),
    allProducts() {
      return this.productsList[this.$route.params.category] || []
    },
  },
}
