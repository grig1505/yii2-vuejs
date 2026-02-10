import CompanyMenu from '~/components/company-menu/company-menu.vue'
import PageTitle from '~/components/page-title/page-title.vue'

export default {
  name: "publications-list",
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
  components:{
    CompanyMenu,
    PageTitle,
  },
  data() {
    return {
      currentPagination: 3,
      currentOffset: 1,
    }
  },
  async fetch({store, app}) {
    store.dispatch('meta/setMeta', {
      title: app.i18n.t('META_COMPANY_PUBLICATIONS_TITLE'),
      description: app.i18n.t('META_COMPANY_PUBLICATIONS_DESCRIPTION'),
    })
    await store.dispatch('publications/getPublicationsList', {offset: 0, limit: 10})
  },
  methods: {
    goPagination(offset) {
      if (offset > 0 && offset <= this.pagination) {
        this.currentOffset = offset
        this.currentPagination = offset + 1
        if (offset === 1) {
          this.currentPagination = 3
        }
        this.$store.dispatch('publications/getPublicationsList', {offset: (offset - 1) * 10, limit: 10})
      }

    },
  },
  computed: {
    publicationsList() {
      return this.$store.state.publications.list
    },
    pagination() {
      return Math.ceil(this.$store.state.publications.totalPublications / 10)
    },
  },
  watch: {
    '$i18n.locale'() {
      this.currentPagination = 3
      this.currentOffset = 1
      this.$store.dispatch('publications/getPublicationsList', {offset: 0, limit: 10})
    },
  },
}
