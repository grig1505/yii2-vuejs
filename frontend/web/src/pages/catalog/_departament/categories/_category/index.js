import CategoryContent from '~/components/category-content/category-content.vue'
export default {
  name: "index_category",
  scrollToTop: true,
  components:{
    CategoryContent,
  },
  head() {
    return {
      title: this.$store.state.catalog.currentCategory.title,
      meta: [
        {hid: 'description', name: 'description', content: this.$store.state.catalog.currentCategory.meta_description },
      ],
    }
  },
  // created() {
  //   this.$store.dispatch('catalog/getCategoryById',{id:this.$route.params.category,type:'categories'})
  // },
  async fetch({store, params, app, redirect}) {
    await store.dispatch('catalog/getCategoryById',{id:params.category,type:'categories'})
    // console.log(store.state.catalog.currentCategory)
    let prefix = '/'
    if(app.i18n.locale!=='ru')prefix+=app.i18n.locale+'/'
    prefix+='catalog/'
    redirect(301, prefix+app.$urlRusLat(store.state.catalog.currentCategory.url) + "-" + params.category)
  },
  watch: {
    '$route.params.category'() {
      if(this.$route.params.category) this.$store.dispatch('catalog/getCategoryById',{id:this.$route.params.category,type:'categories'})
      // обрабатываем изменение параметров маршрута...
    },
  },
}
