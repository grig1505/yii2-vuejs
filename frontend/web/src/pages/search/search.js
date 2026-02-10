import http from "../../services/http"

export default {
  name: "search-page",
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.$t('SEARCH_RESULT_TITLE'),
      meta: [...i18nSeo.meta],
      link: [...i18nSeo.link],
    }
  },
  data(){
    return {
      searchQuery:'',
      tab:'product',
      searchResult:{categories:[],products:[],spheres:[]},
    }
  },
  methods:{
    selectTab(tab){
      this.tab = tab
    },
    search(){
      var params = {'query':this.searchQuery}
      this.$axios.$get('/search',{params}).then((data)=>{
        this.searchResult=data
      })
    },
  },

  created(){
    this.searchQuery = decodeURI(this.$route.query.query)
    this.search()

  },
  watch: {
    '$route.query'(){
      this.searchQuery = decodeURI(this.$route.query.query)
      this.search()
    },
  },
}
