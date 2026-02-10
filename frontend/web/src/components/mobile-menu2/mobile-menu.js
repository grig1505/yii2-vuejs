import DropDown from '~/components/dropdown/dropdown.vue'
import allmenu from '~/components/catalog-menu/allmenu/allmenu.vue'
import _ from "lodash"
import {cookiesService} from "../../services/cookies-service"
export default {
  name: "mobile-menu",
  props:['open'],
  components:{
    DropDown,
    allmenu,
  },
  data(){
    return{
      focusSearchFlag:false,
      registrationPageFlag:false,
      loginFlag:false,
      tempPreview:[],
      searchInput:'',
    }
  },
  methods:{
    getType(type){
      if(type==='product') return 'Товар'
      if(type==='category') return 'Категория'
      if(type==='sphere') return 'Сфера применения'
    },
    logOut(){
      cookiesService.deleteCookie()
      this.$router.replace('/')
    },
    focusSearch(){
      this.focusSearchFlag=true
    },
    blurSearch(){
      this.focusSearchFlag=false
    },
    selectSearch(query){
      // this.$router.push({path:'/search',query:{query : encodeURI(query) }})
      this.$router.push({path:this.localePath('search'),query:{query : encodeURI(query) }})
    },
    debounceInput:
      _.debounce( function(){
        if(this.searchInput.length>2){
          var params = {'query':this.searchInput}
          this.$axios.$get('/search/preview',{params}).then((data)=>{
            this.tempPreview = []
            for (var key in data){
              this.tempPreview.push({query:data[key].title , type:this.getType(data[key].type)})
            }
          })
        }else {
          this.tempPreview = []
        }
      }, 500),
    routeGo(){
      this.$emit('routeGo')
    },
  },
  computed: {
    registrationPage() {
      if (this.$route.name == 'registration') {
        return true
      }
      return false
    },
  },
  created() {
    if(cookiesService.getCookie()){
      this.loginFlag = true
    }
    this.$nuxt.$on('CHANGE-COOKIES', () => {
      if(cookiesService.getCookie()){
        this.loginFlag = true
      }else{
        this.loginFlag = false
      }
    })

  },
}
