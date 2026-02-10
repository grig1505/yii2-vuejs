import http from '../services/http'
import MainBlock from '~/components/index-page/main-block/main-block.vue'
import EasyBlock from '~/components/index-page/easy-block/easy-block.vue'
import FormMainFeedback from '~/components/form-main-feedback/form-main-feedback.vue'
import MainCategory from '~/components/index-page/main-category/main-category.vue'
import NewsBlock from '~/components/index-page/news-block/news-block.vue'
import InfoBlock from '~/components/index-page/info-block/info-block.vue'
import MapBlock from '~/components/index-page/map-block/map-block.vue'
//import NewProducts from '~/components/index-page/new-products/new-products.vue'
//import ProgressBlock from '~/components/index-page/progress-block/progress-block.vue'


//import AOS from 'aos'
//import 'aos/dist/aos.css'

export default {
/*   layout: 'second', */
  http,
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      meta: [
        ...i18nSeo.meta,
      ],
      link: [...i18nSeo.link],
    }
  },
  data(){
    return{
      loadComplete : false,
    }
  },
  components: {
    MainBlock,
    EasyBlock,
    MainCategory,
    NewsBlock,
    MapBlock,
    InfoBlock,
    //ProgressBlock,
    FormMainFeedback,
  },
  methods:{
    content2: function(id) {
      return this.$store.state.content.index.individual.find(item => item.block_id === id)
    },
  },
  mounted(){
    if(process.env.NODE_ENV === 'production'){
      console.log('Режим работы: '+ process.env.NODE_ENV)
    }
    if(process.env.NODE_ENV === 'development'){
      console.log('Режим_работы: '+ process.env.NODE_ENV)
      //console.log('"_" ')
    }
    //AOS.init()
  },
  async asyncData({ store, app }) {
    store.dispatch('meta/setMeta', {
      title: app.i18n.t('META_HOME_TITLE'),
      description: app.i18n.t('META_HOME_DESCRIPTION'),
    })
  },
  async fetch() {
    await this.$store.dispatch('content/getIndex')
  },
  computed:{
    content(){
      return this.$store.state.content.index
    },
  },
  watch: {
    '$i18n.locale'(){
      this.$store.dispatch('content/getIndex')
    },
  },
  created() {
    /* const array = [];
    while (true) {
      // увеличение массива на каждой итерации
      array.push(new Array(10000000))
      const memory = process.memoryUsage()
      console.log((memory.heapUsed / 1024 / 1024 / 1024).toFixed(4), 'GB')
    } */
    //console.log('Memory usage:', process.memoryUsage())
  },
}
