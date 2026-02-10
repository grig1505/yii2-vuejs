import CompanyMenu from '~/components/company-menu/company-menu.vue'
import PageTitle from '~/components/page-title/page-title.vue'
// import {dictionary} from './dictionary'

export default {
  name: "index",
  components:{
    CompanyMenu,
    PageTitle,
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      link: [
        ...i18nSeo.link,
      ],
      meta: [
        ...i18nSeo.meta,
      ],
    }
  },
  async asyncData({store, app}){
    store.dispatch('meta/setMeta', {
      title: app.i18n.t('META_COMPANY_PARTNERS_TITLE'),
      description: app.i18n.t('META_COMPANY_PARTNERS_DESCRIPTION'),
    })
  },
}
