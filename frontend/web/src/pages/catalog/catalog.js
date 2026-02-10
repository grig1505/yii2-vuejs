import departament from '~/components/departament/departament.vue'
import PageTitle from '~/components/page-title/page-title.vue'
import _ from "lodash"
export default {
  name: "catalog",
  components: {
    departament,
    PageTitle,
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.$t('HEADER_LINK_CATALOG'),
      meta: [
        {
          hid: 'description', 
          name: 'description', 
          content: 'Каталог химического сырья ГК ЕТС. Общая и специальная химия, продукция для фармацевтики, строительства, промышленности, нефтедобычи. Запросите прайс!',
        },
        ...i18nSeo.meta,
      ],
      link: [...i18nSeo.link],
    }
  },
  methods: {
    sortArrays(departaments) {
      return _.orderBy(departaments, 'order', 'asc')
    },
  },
  data() {
    return {
    }
  },
  created() {
    // this.$store.dispatch('catalog/getDepartaments')
  },
  async fetch({store, app}){
    store.dispatch('meta/setMeta', {
      title: app.i18n.t('META_CATALOG_TITLE'),
      description: app.i18n.t('META_CATALOG_DESCRIPTION'),
    })
    
    await store.dispatch('catalog/getDepartaments')
  },
  destroyed(){
  },
  computed:{
    departaments(){
      return this.$store.state.catalog.departaments
    },
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('catalog/getDepartaments')
    },
  },
}
