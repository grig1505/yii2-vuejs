import PageTitle from '~/components/page-title/page-title.vue'
export default {
  name: "news-list",
  components:{
    PageTitle,
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      meta: [
        ...i18nSeo.meta,
      ],
      link: [...i18nSeo.link],
    }
  },
  asyncData({ store, app }) {
    store.dispatch('meta/setMeta', {
      title: app.i18n.t('META_NEWS_TITLE'),
      description: app.i18n.t('META_NEWS_DESCRIPTION'),
    })
  },
  data() {
    return {
      currentPagination: 3,
      currentOffset: 1,
    }
  },

  methods: {
    goPagination(offset) {
      if (offset > 0 && offset <= this.pagination) {
        this.currentOffset = offset
        this.currentPagination = offset + 1
        if (offset === 1) {
          this.currentPagination = 3
        }
        this.$store.dispatch('news/getNewsList', {offset: (offset - 1) * 10, limit: 10})
      }

    },
  },
  async fetch({store}) {
    await store.dispatch('news/getNewsList', {offset: 0, limit: 10})
  },
  computed: {
    newsList() {
      return this.$store.state.news.list
    },
    pagination() {
      return Math.ceil(this.$store.state.news.totalNews / 10)
    },
  },
  watch: {
    '$i18n.locale'() {
      this.currentPagination = 3
      this.currentOffset = 1
      this.$store.dispatch('news/getNewsList', {offset: 0, limit: 10})
    },
  },
}
