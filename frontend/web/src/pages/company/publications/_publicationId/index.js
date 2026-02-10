import HtmlContent from '~/components/html-content/html-content.vue'
import CompanyMenu from '~/components/company-menu/company-menu.vue'
import PageTitle from '~/components/page-title/page-title.vue'

export default {
  name: "publication-page",
  components:{
    HtmlContent,
    CompanyMenu,
    PageTitle,
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.publication.title,
      link: [
        ...i18nSeo.link,
      ],
      meta: [
        ...i18nSeo.meta,
      ],
    }
  },

  async fetch({store, params}) {
    await store.dispatch('publications/getPublicationsById', params.publicationId)
  },
  computed:{
    publication(){
      return this.$store.state.publications.currentPublications
    },
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('publications/getPublicationsById',this.$route.params.publicationId)
    },
  },
}
