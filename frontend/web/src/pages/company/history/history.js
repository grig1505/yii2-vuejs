import CompanyMenu from '~/components/company-menu/company-menu.vue'
import PageTitle from '~/components/page-title/page-title.vue'

export default {
  name: "company-history",
  components: {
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
        i18nSeo.meta,
      ],
    }
  },
  async asyncData({store, app}){
    store.dispatch('meta/setMeta', {
      title: app.i18n.t('META_COMPANY_HISTORY_TITLE'),
      description: app.i18n.t('META_COMPANY_HISTORY_DESCRIPTION'),
    })
  },
  data() {
    return {
      images: [],
      index: null,
    }
  },
  mounted() {
    if (process.browser) {
      var collection = document.getElementsByClassName(' image-gallery')
      for (var key in collection) {
        if (collection[key].src) {
          collection[key].setAttribute('data-gallery-index', key)
          collection[key].addEventListener('click', (event) => {
            this.index = parseInt(event.currentTarget.dataset.galleryIndex)
          })
          this.images.push(collection[key].src)
        }
      }
    }
  },
}
