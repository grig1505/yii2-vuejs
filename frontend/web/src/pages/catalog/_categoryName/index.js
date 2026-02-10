import CategoryContent from '~/components/category-content/category-content.vue'
import CatalogMenu from '~/components/catalog-menu/catalog-menu.vue'

export default {
  name: "index_category",
  scrollToTop: true,
  components:{
    CategoryContent,
    CatalogMenu,
  },
  head() {
    const canonical = `${this.myHostNameDomain}${this.$route.path
      .toLowerCase()
      .replace(/\/$/, '')}`
    const i18nSeo = this.$nuxtI18nSeo()
    
    return {
      title: this.$store.state.catalog.currentCategory.title,
      meta: [
        {
          hid: 'description',
          name: 'description',
          content: this.$store.state.catalog.currentCategory.meta_description || this.$t('META_CATALOG_CATEGORY_DEFAULT_DESCRIPTION', { categoryName: this.$store.state.catalog.currentCategory.title }),
        },
        ...i18nSeo.meta,
      ],
      link: [
        {
          rel: 'canonical',
          href: canonical,
        },
        ...i18nSeo.link,
      ],
    }
  },
  // created() {
  //   this.$store.dispatch('catalog/getCategoryById',{id:this.$route.params.category,type:'categories'})
  // },
  async fetch({store, params, app, error}) {
    // console.log('params fetch', params.categoryName)
    // console.log('params fetch departaments', store.state.catalog.departaments)

    const $urlRusLat = app.$urlRusLat
    let categoryId = null
    if (typeof params !== 'undefined' && typeof params.categoryName !== 'undefined') {
      let arrCategoryName = params.categoryName.split('-')
      categoryId = arrCategoryName[arrCategoryName.length - 1]
    }
    categoryId = parseInt(categoryId)
    await store.dispatch('catalog/getCategoryById',{id:categoryId,type:'categories'})

    const reqLocale = app.i18n.locale === 'ru' ? 'en' : 'ru' //противоположная текущей локаль
    const category = store.state.catalog.currentCategory

    const currentSlug = app.i18n.locale !== 'ru' ? $urlRusLat(category.urlEn) : $urlRusLat(category.url)
    if(params.categoryName.substr(0, params.categoryName.lastIndexOf('-') )!= currentSlug) {
      return error({
        statusCode: 404,
        message: 'Страница не найдена!',
      })
    }
    if (reqLocale === 'ru'){
      // 3 выделенных уровня на русском и я уже не знаю Id английского
      await store.dispatch('i18n/setRouteParams', {
        ru: { categoryName: `${$urlRusLat(category.urlRu)}-${categoryId}` },
      })
    } else {
      await store.dispatch('i18n/setRouteParams', {
        en: { categoryName: `${$urlRusLat(category.urlEn)}-${categoryId}` },
        cn: { categoryName: `${$urlRusLat(category.urlEn)}-${categoryId}` },
      })
    }

  },
  computed: {
    myHostNameDomain() {
      return this.$config.myHostNameDomain;
    }
  },
  watch: {
    '$route.params.category'() {
      if(this.$route.params.category) this.$store.dispatch('catalog/getCategoryById',{id:this.$route.params.category,type:'categories'})
      // обрабатываем изменение параметров маршрута...
    },
  },
}
