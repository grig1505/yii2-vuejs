import HtmlContent from '~/components/html-content/html-content.vue'
import PageTitle from '~/components/page-title/page-title.vue'

export default {
  name: "news-page",
  components:{
    HtmlContent,
    PageTitle,
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.news.title,
      meta: [
        {
          hid: 'description',
          name: 'description',
          content: this.news.meta ? this.news.meta : this.news.title,
        },
        ...i18nSeo.meta,
      ],
      link:[...i18nSeo.link],
    }
  },
  async fetch({store, params, redirect, app}) {
    await store.dispatch('news/getNewsById', params.newsId).catch(()=>{
      if (process.server){
        redirect(301, app.localePath('news'))
      } else {
        router.push(app.localePath('news'))
      }
    })
  },
  computed:{
    news(){
      return this.$store.state.news.currentNews
    },
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('news/getNewsById',this.$route.params.newsId)
    },
  },
}
