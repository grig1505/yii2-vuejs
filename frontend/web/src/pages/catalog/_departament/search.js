import PageTitle from '~/components/page-title/page-title.vue'
import http from "../../../services/http"
import {cookiesService} from "../../../services/cookies-service"
export default {
  name: "search",
  scrollToTop: true,
  components:{
    PageTitle,
  },
  head() {
    return {
      title: this.$t('SEARCH_RESULT_TITLE'),
    }
  },
  data(){
    return {
      searchQuery:'',
      searchResult:{items:[]},
      currentPagination: 3,
      currentOffset: 1,
      pagination:0,
      lang:'',
    }
  },
  methods:{
    titleStr(){
      return  this.$t('SEARCH_RESULT_TITLE') + ' "'+this.searchQuery+'"  ' + '<span class="count" style="opacity: 0.42">'+ this.searchResult.items.length+'</span>'

    },
    search(){
      var params = {'query':this.searchQuery, limit:8}
      this.$axios.$get('/search/department/' + this.$route.params.departament,{params}).then((data)=>{
        this.searchResult=data
        this.pagination = Math.ceil(data.total/ 8)
        this.currentPagination = 3
        this.currentOffset = 1
      })
    },
    goPagination(offset) {
      if (offset > 0 && offset <= this.pagination) {
        this.currentOffset = offset
        this.currentPagination = offset + 1
        if (offset === 1) {
          this.currentPagination = 3
        }
        var params = {'query':this.searchQuery, limit:8, offset: (offset - 1) * 8}
        this.$axios.$post('/search/department/' + this.$route.params.departament,{params}).then((data)=>{
          this.searchResult = data
        })
      }

    },
  },
  created(){
    this.searchQuery = decodeURI(this.$route.query.query)
    this.lang = cookiesService.gelLanguage()
    this.search()
  },
  watch: {
    '$route.query'(){
      this.searchQuery = decodeURI(this.$route.query.query)
      this.search()
    },
  },
}
